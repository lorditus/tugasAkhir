<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Mail\NewClassActivityMail;
use App\Models\Classroom;
use App\Models\Notification;
use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\MaterialMedia;
use App\Models\ClassTeacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class KelasController extends Controller
{
    /** Daftar semua kelas yang diajar guru */
    public function index()
    {
        $teacher = Auth::user();

        $classrooms = $teacher->taughtClassrooms()
            ->withCount(['classMembers', 'materials', 'assessments', 'assignments'])
            ->get();

        return view('guru.kelas.index', [
            'classes' => $classrooms,
        ]);
    }

    /** Buat kelas baru */
    public function store(Request $request)
    {
        $teacher = Auth::user();

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'level'       => ['nullable', 'string', 'max:10'],
        ]);

        // Generate kode kelas unik (cth: DEU-A1-8K4P)
        $level = strtoupper($validated['level'] ?? 'A1');
        do {
            $code = 'DEU-' . $level . '-' . strtoupper(Str::random(4));
        } while (Classroom::where('class_code', $code)->exists());

        $classroom = Classroom::create([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'class_code'  => $code,
            'level'       => $level,
            'status'      => 'active',
            'created_by'  => $teacher->id,
        ]);

        // Hubungkan guru pembuat sebagai koordinator kelas
        ClassTeacher::create([
            'classroom_id'   => $classroom->id,
            'teacher_id'     => $teacher->id,
            'is_coordinator' => true,
            'joined_at'      => now(),
        ]);

        return redirect()->route('guru.kelas.detail', $classroom->id)
            ->with('success', 'Kelas "' . $classroom->name . '" berhasil dibuat! Kode kelas: ' . $code);
    }

    /** Gabung kelas menggunakan kode kelas */
    public function join(Request $request)
    {
        $teacher = Auth::user();

        $validated = $request->validate([
            'class_code' => ['required', 'string'],
        ]);

        $code = strtoupper(trim($validated['class_code']));
        $classroom = Classroom::where('class_code', $code)->first();

        if (!$classroom) {
            return back()->with('error', 'Kelas dengan kode "' . $code . '" tidak ditemukan.');
        }

        $alreadyJoined = ClassTeacher::where('classroom_id', $classroom->id)
            ->where('teacher_id', $teacher->id)
            ->exists();

        if ($alreadyJoined) {
            return redirect()->route('guru.kelas.detail', $classroom->id)
                ->with('info', 'Anda sudah terdaftar di kelas ini.');
        }

        ClassTeacher::create([
            'classroom_id'   => $classroom->id,
            'teacher_id'     => $teacher->id,
            'is_coordinator' => false,
            'joined_at'      => now(),
        ]);

        return redirect()->route('guru.kelas.detail', $classroom->id)
            ->with('success', 'Berhasil bergabung dengan kelas "' . $classroom->name . '"!');
    }

    /** Detail satu kelas (tabs: forum, materi, anggota) */
    public function show(int $id)
    {
        $teacher = Auth::user();

        $class = Classroom::with([
            'materials.category',
            'materials.mediaItems',
            'assessments' => fn($q) => $q->withCount('assessmentQuestions')->orderByDesc('created_at'),
            'assignments' => fn($q) => $q->withCount('submissions')->orderByDesc('created_at'),
            'students.studentProfile.cefrLevel',
            'teachers.teacherProfile',
        ])->findOrFail($id);

        $isTeacher = $class->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTeacher, 403, 'Anda tidak mengajar di kelas ini.');

        // Pengumuman kelas: hanya notifikasi yang memang terkait dengan kelas ini
        // Kita ambil notifikasi dengan prefix [Pengumuman: ClassID] atau yang dibuat untuk murid kelas ini
        // Jika belum ada pengumuman yang dibuat untuk kelas ini, $announcements adalah koleksi KOSONG!
        $announcements = Notification::where('user_id', $teacher->id)
            ->where('title', 'like', "%[Kelas #{$id}]%")
            ->where('title', 'not like', '%Latihan Baru:%')
            ->where('title', 'not like', '%Tugas Baru:%')
            ->latest()
            ->take(20)
            ->get()
            ->map(function ($ann) {
                $ann->title = trim(preg_replace('/^\[Kelas #\d+\]\s*/', '', $ann->title));
                return $ann;
            });

        // Gabungkan semua kegiatan kelas menjadi satu linimasa/stream yang terurut dari yang paling baru
        $activities = collect();

        foreach ($announcements as $ann) {
            $activities->push((object)[
                'type'       => 'announcement',
                'created_at' => $ann->created_at,
                'data'       => $ann,
            ]);
        }

        foreach ($class->materials as $mat) {
            $activities->push((object)[
                'type'       => 'material',
                'created_at' => $mat->created_at,
                'data'       => $mat,
            ]);
        }

        foreach ($class->assessments as $ex) {
            $activities->push((object)[
                'type'       => 'exercise',
                'created_at' => $ex->created_at,
                'data'       => $ex,
            ]);
        }

        foreach ($class->assignments as $task) {
            $activities->push((object)[
                'type'       => 'assignment',
                'created_at' => $task->created_at,
                'data'       => $task,
            ]);
        }

        $activities = $activities->sortByDesc('created_at')->values();

        // Map joined_at per murid dari class_members
        $memberMap = \App\Models\ClassMember::where('classroom_id', $id)
            ->pluck('joined_at', 'student_id');

        return view('guru.kelas.detailKelas', [
            'class'         => $class,
            'announcements' => $announcements,
            'activities'    => $activities,
            'memberMap'     => $memberMap,
        ]);
    }

    /** Simpan materi baru ke kelas */
    public function storeMaterial(Request $request, int $id)
    {
        $teacher = Auth::user();

        $class = Classroom::findOrFail($id);
        $isTeacher = $class->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTeacher, 403);

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable'],
            'category'    => ['nullable', 'string'],
            'content'     => ['nullable', 'string'],
            'media_type'  => ['nullable', 'string'],
            'media_url'   => ['nullable'],
            'media_file'  => [
                'nullable', 'file', 'max:51200',
                'extensions:pdf,doc,docx,ppt,pptx',
                'mimes:pdf,doc,docx,ppt,pptx',
            ], // maks 50 MB; hanya format materi yang ditampilkan di form
        ], [
            'media_file.extensions' => 'Format file materi tidak diizinkan. Gunakan PDF, DOC, DOCX, PPT, atau PPTX.',
            'media_file.mimes'      => 'Isi file tidak sesuai dengan formatnya. Gunakan PDF, DOC, DOCX, PPT, atau PPTX.',
            'media_file.max'        => 'Ukuran file materi maksimal 50 MB.',
        ]);

        $catId = $validated['category_id'] ?? null;
        if (is_numeric($catId) && MaterialCategory::where('id', $catId)->exists()) {
            $catId = (int) $catId;
        } else {
            $categoryName = trim($validated['category'] ?? ($validated['category_id'] ?? 'Grammatik'));
            if (empty($categoryName) || is_numeric($categoryName)) {
                $categoryName = 'Grammatik';
            }
            $cat = MaterialCategory::firstOrCreate(
                ['name' => $categoryName],
                ['description' => 'Kategori materi ' . $categoryName]
            );
            $catId = $cat->id;
        }

        $material = Material::create([
            'classroom_id' => $id,
            'category_id'  => $catId,
            'created_by'   => $teacher->id,
            'title'        => $validated['title'],
            'description'  => $validated['description'] ?? null,
            'content'      => $validated['content'] ?? null,
            'published_at' => now(),
        ]);

        if ($request->hasFile('media_file')) {
            $path = $request->file('media_file')->store('materials', 'public');
            MaterialMedia::create([
                'material_id' => $material->id,
                'media_type'  => 'file',
                'title'       => $validated['title'],
                'file_path'   => $path,
            ]);
        }

        $mediaUrl = trim($request->input('media_url') ?? '');
        if (!empty($mediaUrl)) {
            MaterialMedia::create([
                'material_id' => $material->id,
                'media_type'  => 'youtube',
                'title'       => $validated['title'],
                'url'         => $mediaUrl,
            ]);
        }

        return redirect()->route('guru.kelas.detail', $id)
            ->with('success', 'Materi "' . $material->title . '" berhasil ditambahkan ke kelas!');
    }

    /** Perbarui materi yang sudah ada di kelas */
    public function updateMaterial(Request $request, int $id, int $materiId)
    {
        $teacher = Auth::user();

        $class = Classroom::findOrFail($id);
        $isTeacher = $class->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTeacher, 403);

        $material = Material::with('mediaItems')->where('classroom_id', $id)->findOrFail($materiId);

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category'    => ['nullable', 'string'],
            'content'     => ['nullable', 'string'],
            'media_url'   => ['nullable'],
            'media_file'  => [
                'nullable', 'file', 'max:51200',
                'extensions:pdf,doc,docx,ppt,pptx',
                'mimes:pdf,doc,docx,ppt,pptx',
            ],
        ], [
            'media_file.extensions' => 'Format file materi tidak diizinkan. Gunakan PDF, DOC, DOCX, PPT, atau PPTX.',
            'media_file.mimes'      => 'Isi file tidak sesuai dengan formatnya. Gunakan PDF, DOC, DOCX, PPT, atau PPTX.',
            'media_file.max'        => 'Ukuran file materi maksimal 50 MB.',
        ]);

        $catId = $material->category_id;
        $categoryName = trim((string) ($validated['category'] ?? ''));
        if ($categoryName !== '') {
            $cat = MaterialCategory::firstOrCreate(
                ['name' => $categoryName],
                ['description' => 'Kategori materi ' . $categoryName]
            );
            $catId = $cat->id;
        }

        $material->update([
            'category_id' => $catId,
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'content'     => $validated['content'] ?? $material->content,
        ]);

        if ($request->hasFile('media_file')) {
            $oldFileMedia = $material->mediaItems->first(fn($m) => !$m->isYoutube() && !empty($m->file_path));
            $newPath = $request->file('media_file')->store('materials', 'public');
            if ($oldFileMedia) {
                if (\Illuminate\Support\Facades\Storage::disk('public')->exists($oldFileMedia->file_path)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($oldFileMedia->file_path);
                }
                $oldFileMedia->update(['title' => $validated['title'], 'file_path' => $newPath]);
            } else {
                MaterialMedia::create([
                    'material_id' => $material->id,
                    'media_type'  => 'file',
                    'title'       => $validated['title'],
                    'file_path'   => $newPath,
                ]);
            }
        }

        if ($request->has('media_url')) {
            $mediaUrl = trim((string) ($request->input('media_url') ?? ''));
            $ytMedia = $material->mediaItems->first(fn($m) => $m->isYoutube());
            if ($mediaUrl !== '') {
                if ($ytMedia) {
                    $ytMedia->update(['title' => $validated['title'], 'url' => $mediaUrl]);
                } else {
                    MaterialMedia::create([
                        'material_id' => $material->id,
                        'media_type'  => 'youtube',
                        'title'       => $validated['title'],
                        'url'         => $mediaUrl,
                    ]);
                }
            } elseif ($ytMedia) {
                $ytMedia->delete();
            }
        }

        return redirect()->route('guru.kelas.detail', $id)
            ->with('success', 'Materi "' . $material->title . '" berhasil diperbarui!');
    }

    /** Kirim pengumuman ke seluruh murid kelas */
    public function storeAnnouncement(Request $request, int $id)
    {
        $teacher = Auth::user();
        $class = Classroom::with('students.studentProfile')->findOrFail($id);

        $isTeacher = $class->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTeacher, 403);

        $title = $request->input('title', $request->input('judul'));
        $content = $request->input('content', $request->input('konten'));

        if (empty($title) || empty($content)) {
            return back()->withErrors(['error' => 'Judul dan isi pengumuman wajib diisi.']);
        }

        // 1. Simpan copy notifikasi untuk guru sendiri agar terdata di forum kelas
        Notification::create([
            'user_id' => $teacher->id,
            'title'   => "[Kelas #{$id}] {$title}",
            'message' => $content,
        ]);

        // 2. Kirim notifikasi aplikasi dan email ke setiap murid di kelas
        $publishedAt = now();
        foreach ($class->students as $student) {
            Notification::create([
                'user_id' => $student->id,
                'title'   => "[Kelas #{$id}] {$title}",
                'message' => $content,
            ]);

            if (empty($student->email)) {
                continue;
            }

            try {
                Mail::to($student->email)->send(new NewClassActivityMail(
                    studentName: $student->studentProfile?->full_name ?? $student->username,
                    className: $class->name,
                    itemType: 'Pengumuman',
                    itemTitle: $title,
                    description: $content,
                    actionUrl: route('murid.kelas.kelasDetail', $id),
                    publishedAt: $publishedAt,
                ));
            } catch (\Throwable $e) {
                Log::warning("Gagal mengirim email pengumuman ke {$student->email}: " . $e->getMessage());
            }
        }

        return redirect()->route('guru.kelas.detail', $id)
            ->with('success', 'Pengumuman berhasil diposting dan dikirim ke seluruh murid!');
    }

    /** Hapus postingan di stream kelas (pengumuman, materi, latihan, atau tugas) */
    public function destroyStreamItem(int $id, string $type, int $itemId)
    {
        $teacher = Auth::user();
        $class = Classroom::with('students')->findOrFail($id);

        $isTeacher = $class->classTeachers()->where('teacher_id', $teacher->id)->exists();
        abort_unless($isTeacher, 403, 'Anda tidak mengajar di kelas ini.');

        \Illuminate\Support\Facades\DB::transaction(function () use ($id, $type, $itemId, $teacher, $class) {
            if ($type === 'announcement') {
                $ann = Notification::where('id', $itemId)
                    ->where('user_id', $teacher->id)
                    ->firstOrFail();

                $studentIds = $class->students->pluck('id')->push($teacher->id)->all();
                Notification::whereIn('user_id', $studentIds)
                    ->where('title', $ann->title)
                    ->where('message', $ann->message)
                    ->delete();
            } elseif ($type === 'material') {
                $material = Material::with('mediaItems')
                    ->where('classroom_id', $id)
                    ->findOrFail($itemId);

                foreach ($material->mediaItems as $media) {
                    if (!empty($media->file_path)) {
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($media->file_path);
                    }
                    $media->delete();
                }

                \App\Models\MaterialProgress::where('material_id', $material->id)->delete();
                \App\Models\Vocabulary::where('material_id', $material->id)->delete();
                \App\Models\Assessment::where('material_id', $material->id)->update(['material_id' => null]);
                $material->delete();
            } elseif ($type === 'exercise') {
                $assessment = \App\Models\Assessment::where('classroom_id', $id)
                    ->findOrFail($itemId);

                $attemptIds = \App\Models\AssessmentAttempt::where('assessment_id', $assessment->id)->pluck('id');
                if ($attemptIds->isNotEmpty()) {
                    \App\Models\AssessmentAnswer::whereIn('attempt_id', $attemptIds)->delete();
                }
                \App\Models\AssessmentAttempt::where('assessment_id', $assessment->id)->delete();
                \App\Models\AssessmentQuestion::where('assessment_id', $assessment->id)->delete();
                $assessment->delete();
            } elseif ($type === 'assignment') {
                $assignment = \App\Models\Assignment::with('submissions')
                    ->where('classroom_id', $id)
                    ->findOrFail($itemId);

                foreach ($assignment->submissions as $sub) {
                    if (!empty($sub->file_path)) {
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($sub->file_path);
                    }
                    $sub->delete();
                }
                $assignment->delete();
            } else {
                abort(404);
            }
        });

        return redirect()->route('guru.kelas.detail', $id)
            ->with('success', 'Postingan berhasil dihapus dari kelas!');
    }
}
