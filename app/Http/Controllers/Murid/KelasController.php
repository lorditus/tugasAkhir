<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\ClassMember;
use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\AssessmentAttempt;
use App\Models\AssignmentSubmission;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KelasController extends Controller
{
    /** Daftar semua kelas yang diikuti murid */
    public function index()
    {
        $student = Auth::user();

        $classrooms = $student->enrolledClassrooms()
            ->where('class_members.status', 'active')
            ->withCount(['materials', 'assessments', 'assignments'])
            ->with(['classTeachers.teacher.teacherProfile'])
            ->get();

        return view('murid.kelas.index', [
            'kelasList' => $classrooms,
        ]);
    }

    /** Gabung kelas menggunakan kode kelas (cth: GRM-A1-001 atau DEU-A1-XXXX) */
    public function join(Request $request)
    {
        $student = Auth::user();

        $validated = $request->validate([
            'class_code' => ['required', 'string'],
        ], [
            'class_code.required' => 'Masukkan kode kelas terlebih dahulu.',
        ]);

        $code = strtoupper(trim($validated['class_code']));
        $classroom = Classroom::where('class_code', $code)->first();

        if (!$classroom) {
            return back()->with('error', 'Kelas dengan kode "' . $code . '" tidak ditemukan. Pastikan kode yang dimasukkan sudah benar.');
        }

        // Cek apakah murid sudah bergabung di kelas ini
        $existing = ClassMember::where('classroom_id', $classroom->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existing) {
            if ($existing->status === 'active') {
                return redirect()->route('murid.kelas.kelasDetail', $classroom->id)
                    ->with('info', 'Kamu sudah terdaftar di kelas ' . $classroom->name);
            } else {
                // Aktifkan kembali jika status sebelumnya nonaktif
                $existing->status = 'active';
                $existing->save();
            }
        } else {
            ClassMember::create([
                'classroom_id' => $classroom->id,
                'student_id'   => $student->id,
                'status'       => 'active',
                'joined_at'    => now(),
            ]);
        }

        return redirect()->route('murid.kelas.kelasDetail', $classroom->id)
            ->with('success', 'Berhasil bergabung dengan kelas "' . $classroom->name . '"! Selamat belajar.');
    }

    /** Detail satu kelas (stream, materi, aktivitas, anggota) */
    public function show(int $id)
    {
        $student = Auth::user();

        $class = Classroom::with([
            'materials.category',
            'materials.mediaItems',
            'assessments' => fn($q) => $q->withCount('assessmentQuestions')->orderByDesc('created_at'),
            'assignments' => fn($q) => $q->withCount('submissions')->orderByDesc('created_at'),
            'classTeachers.teacher.teacherProfile',
            'students.studentProfile',
        ])->findOrFail($id);

        // Pastikan murid terdaftar di kelas ini
        $isMember = $class->classMembers()
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->exists();
        abort_unless($isMember, 403, 'Anda tidak terdaftar di kelas ini.');

        // Progress materi murid ini
        $materialProgress = MaterialProgress::where('student_id', $student->id)
            ->whereIn('material_id', $class->materials->pluck('id'))
            ->get()
            ->keyBy('material_id');

        // Status pengerjaan assessment (dikelompokkan per assessment untuk hitung jumlah percobaan)
        $attemptMap = AssessmentAttempt::where('student_id', $student->id)
            ->whereIn('assessment_id', $class->assessments->pluck('id'))
            ->whereNotNull('submitted_at')
            ->orderBy('id')
            ->get()
            ->groupBy('assessment_id');

        // Status pengumpulan tugas
        $submissionMap = AssignmentSubmission::where('student_id', $student->id)
            ->whereIn('assignment_id', $class->assignments->pluck('id'))
            ->get()
            ->keyBy('assignment_id');

        // Pengumuman dinamis: HANYA pengumuman yang memang diposting untuk kelas ini
        $teacherIds = $class->teachers->pluck('id')->push($class->created_by)->filter()->unique();
        $pengumuman = Notification::where(function ($q) use ($student, $teacherIds) {
                $q->where('user_id', $student->id)
                  ->orWhereIn('user_id', $teacherIds);
            })
            ->where('title', 'like', "%[Kelas #{$id}]%")
            ->where('title', 'not like', '%Latihan Baru:%')
            ->where('title', 'not like', '%Tugas Baru:%')
            ->latest()
            ->get()
            ->unique(fn($n) => $n->title . '|' . $n->message)
            ->map(fn($n) => [
                'id'             => $n->id,
                'judul'          => trim(preg_replace('/^\[Kelas #\d+\]\s*/', '', $n->title)),
                'isi'            => $n->message,
                'tanggal'        => $n->created_at?->format('d F Y') ?? 'Baru saja',
                'raw_created_at' => $n->created_at,
            ])
            ->values()
            ->toArray();

        // Materi dinamis dari database
        $materi = $class->materials->map(function ($m) use ($materialProgress) {
            $prog       = $materialProgress->get($m->id);
            $youtubeMedia = $m->mediaItems->first(fn($mi) => $mi->isYoutube());
            $fileMedia    = $m->mediaItems->first(fn($mi) => !empty($mi->file_path));
            $media        = $youtubeMedia ?? $fileMedia ?? $m->mediaItems->first();

            $youtubeEmbed = $youtubeMedia?->getYoutubeEmbedUrl();
            $filePath     = $fileMedia?->file_path;
            $fileExt      = $filePath ? strtoupper(pathinfo($filePath, PATHINFO_EXTENSION)) : '';

            return [
                'id'              => $m->id,
                'judul'           => $m->title,
                'deskripsi'       => $m->description ?? '',
                'kategori'        => $m->category->name ?? 'Grammatik',
                'file'            => $media?->title ?? ($filePath ? basename($filePath) : ''),
                'ukuran'          => '2.4 MB',
                'tanggal'         => $m->created_at?->format('d M Y') ?? 'Baru',
                'raw_created_at'  => $m->created_at,
                'progress'        => $prog?->progress_percent ?? 0,
                'youtube_embed'   => $youtubeEmbed,
                'file_path'       => $filePath ? asset('storage/' . $filePath) : null,
                'file_ext'        => $fileExt,
                'file_name'       => $filePath ? basename($filePath) : '',
                'has_youtube'     => !empty($youtubeEmbed),
                'has_file'        => !empty($filePath),
            ];
        })->toArray();

        // Latihan dinamis dari database (assessments)
        $latihan = $class->assessments->map(function ($a) use ($attemptMap) {
            $attemptsForEx = $attemptMap->get($a->id, collect());
            $completedCount = $attemptsForEx->count();
            $attempt = $attemptsForEx->last();
            $maxAttempts = (int) ($a->max_attempts ?? 0);
            $isExpired = $a->deadline && now()->isAfter($a->deadline);
            $canRetry = !$isExpired && ($maxAttempts === 0 || $completedCount < $maxAttempts);

            $typeLabel = match ($a->activity_type) {
                'quiz'       => 'Quiz',
                'assessment' => 'Assessment',
                default      => 'Exercise',
            };
            return [
                'id'                 => $a->id,
                'title'              => $a->title,
                'description'        => $a->description ?? 'Latihan dan pengujian materi bahasa Jerman.',
                'type'               => $typeLabel,
                'questions'          => $a->assessment_questions_count ?? $a->assessmentQuestions->count(),
                'total_points'       => round($a->total_points),
                'duration'           => $a->duration_minutes ? $a->duration_minutes . ' menit' : 'Bebas',
                'attempts'           => $maxAttempts ? $maxAttempts . ' kali' : 'Tidak terbatas',
                'status'             => $attempt ? 'Selesai (Nilai: ' . round($attempt->score) . ')' : ($maxAttempts === 1 ? '1 kesempatan' : 'Bisa diulang'),
                'date'               => $a->created_at?->format('d F Y') ?? 'Baru',
                'raw_created_at'     => $a->created_at,
                'deadline'           => $a->deadline,
                'is_expired'         => (bool) $isExpired,
                'is_completed'       => $completedCount > 0,
                'can_retry'          => $canRetry,
                'completed_attempts' => $completedCount,
                'score'              => $attempt?->score,
            ];
        })->toArray();

        // Tugas dinamis dari database (assignments)
        $tasks = $class->assignments->map(function ($t) use ($submissionMap) {
            $sub = $submissionMap->get($t->id);
            return [
                'id'             => $t->id,
                'title'          => $t->title,
                'description'    => $t->description ?? 'Tugas pengumpulan berkas.',
                'deadline'       => $t->deadline ? date('d F Y, H:i', strtotime($t->deadline)) : 'Tidak ada tenggat',
                'max_points'     => round($t->max_points),
                'allowed_types'  => $t->allowed_file_types ?? 'PDF, DOCX',
                'max_size'       => ($t->max_file_size_mb ?? 10) . ' MB',
                'raw_created_at' => $t->created_at,
                'is_submitted'   => (bool) $sub,
                'status'         => $sub && $sub->submitted_at && $t->deadline && $sub->submitted_at->gt($t->deadline)
                    ? 'Dikumpulkan Terlambat'
                    : ($sub ? ($sub->isGraded() ? 'Dinilai: ' . round($sub->score) . '/' . round($t->max_points) : 'Menunggu Penilaian') : 'Belum Dikumpulkan'),
            ];
        })->toArray();

        // Gabungkan semua aktivitas menjadi satu feed berurutan dari paling baru
        $activities = collect();
        foreach ($pengumuman as $post) {
            $activities->push((object)[
                'type'       => 'announcement',
                'created_at' => $post['raw_created_at'] ?? now(),
                'data'       => $post,
            ]);
        }
        foreach ($materi as $item) {
            $activities->push((object)[
                'type'       => 'material',
                'created_at' => $item['raw_created_at'] ?? now(),
                'data'       => $item,
            ]);
        }
        foreach ($latihan as $ex) {
            $activities->push((object)[
                'type'       => 'exercise',
                'created_at' => $ex['raw_created_at'] ?? now(),
                'data'       => $ex,
            ]);
        }
        foreach ($tasks as $task) {
            $activities->push((object)[
                'type'       => 'assignment',
                'created_at' => $task['raw_created_at'] ?? now(),
                'data'       => $task,
            ]);
        }
        $activities = $activities->sortByDesc('created_at')->values();

        return view('murid.kelas.kelasDetail', [
            'kelas'           => $class,
            'pengumuman'      => $pengumuman,
            'materi'          => $materi,
            'latihan'         => $latihan,
            'tasks'           => $tasks,
            'activities'      => $activities,
            'materialProgress' => $materialProgress,
            'attemptMap'       => $attemptMap,
            'submissionMap'    => $submissionMap,
        ]);
    }
}
