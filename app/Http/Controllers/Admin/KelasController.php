<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\ClassTeacher;
use App\Models\ClassMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    /** Daftar seluruh kelas untuk manajemen admin */
    public function index(Request $request)
    {
        $query = Classroom::with([
            'teachers.teacherProfile',
            'students',
        ])
        ->withCount(['students', 'teachers', 'materials']);

        if ($search = trim($request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('class_code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($level = $request->input('level')) {
            if (in_array($level, ['A1', 'A2', 'B1', 'B2'])) {
                $query->where('level', $level);
            }
        }

        if ($status = $request->input('status')) {
            if (in_array($status, ['active', 'archived'])) {
                $query->where('status', $status);
            }
        }

        $classes = $query->orderByDesc('id')->paginate(12)->withQueryString();

        // Daftar semua guru aktif untuk dropdown pembuatan kelas baru
        $allTeachers = User::where('role', 'teacher')
            ->where('status', 'active')
            ->with('teacherProfile')
            ->get();

        return view('admin.kelas.index', [
            'classes'       => $classes,
            'allTeachers'   => $allTeachers,
            'currentSearch' => $request->input('search', ''),
            'currentLevel'  => $request->input('level', ''),
            'currentStatus' => $request->input('status', ''),
            'totalClasses'  => Classroom::count(),
            'activeClasses' => Classroom::where('status', 'active')->count(),
        ]);
    }

    /** Simpan kelas baru */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'class_code'  => ['nullable', 'string', 'max:20', 'unique:classrooms,class_code'],
            'description' => ['nullable', 'string'],
            'level'       => ['required', 'in:A1,A2,B1,B2'],
            'status'      => ['required', 'in:active,archived'],
            'teacher_id'  => ['nullable', 'exists:users,id'],
        ]);

        $code = !empty($validated['class_code'])
            ? strtoupper(trim($validated['class_code']))
            : 'GERM-' . strtoupper(Str::random(5));

        $classroom = Classroom::create([
            'name'        => $validated['name'],
            'class_code'  => $code,
            'description' => $validated['description'] ?? null,
            'level'       => $validated['level'],
            'status'      => $validated['status'],
            'created_by'  => Auth::id(),
        ]);

        // Jika guru pengajar awal dipilih, tambahkan sebagai koordinator
        if (!empty($validated['teacher_id'])) {
            ClassTeacher::firstOrCreate([
                'classroom_id'   => $classroom->id,
                'teacher_id'     => $validated['teacher_id'],
            ], [
                'is_coordinator' => 1,
                'joined_at'      => now(),
            ]);
        }

        return redirect()->route('admin.kelas.show', $classroom->id)
            ->with('success', "Kelas \"{$classroom->name}\" berhasil dibuat!");
    }

    /** Detail kelas & manajemen anggota (Guru & Murid) */
    public function show(int $id)
    {
        $classroom = Classroom::with([
            'teachers.teacherProfile',
            'students.studentProfile',
            'classTeachers.teacher.teacherProfile',
            'classMembers.student.studentProfile',
            'materials',
            'assessments',
            'assignments',
        ])->findOrFail($id);

        $assignedTeacherIds = $classroom->teachers->pluck('id')->toArray();
        $assignedStudentIds = $classroom->students->pluck('id')->toArray();

        // Ambil guru yang BELUM terdaftar di kelas ini
        $availableTeachers = User::where('role', 'teacher')
            ->where('status', 'active')
            ->whereNotIn('id', $assignedTeacherIds)
            ->with('teacherProfile')
            ->orderBy('username')
            ->get();

        // Ambil murid yang BELUM terdaftar di kelas ini
        $availableStudents = User::where('role', 'student')
            ->where('status', 'active')
            ->whereNotIn('id', $assignedStudentIds)
            ->with('studentProfile')
            ->orderBy('username')
            ->get();

        return view('admin.kelas.detail', [
            'classroom'         => $classroom,
            'availableTeachers' => $availableTeachers,
            'availableStudents' => $availableStudents,
        ]);
    }

    /** Perbarui informasi kelas */
    public function update(Request $request, int $id)
    {
        $classroom = Classroom::findOrFail($id);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'class_code'  => ['required', 'string', 'max:20', Rule::unique('classrooms', 'class_code')->ignore($classroom->id)],
            'description' => ['nullable', 'string'],
            'level'       => ['required', 'in:A1,A2,B1,B2'],
            'status'      => ['required', 'in:active,archived'],
        ]);

        $classroom->update([
            'name'        => $validated['name'],
            'class_code'  => strtoupper(trim($validated['class_code'])),
            'description' => $validated['description'] ?? null,
            'level'       => $validated['level'],
            'status'      => $validated['status'],
        ]);

        return redirect()->route('admin.kelas.show', $classroom->id)
            ->with('success', "Informasi kelas \"{$classroom->name}\" berhasil diperbarui!");
    }

    /** Hapus kelas beserta relasi */
    public function destroy(int $id)
    {
        $classroom = Classroom::findOrFail($id);
        $name = $classroom->name;

        $classroom->teachers()->detach();
        $classroom->students()->detach();
        $classroom->delete();

        return redirect()->route('admin.kelas.index')
            ->with('success', "Kelas \"{$name}\" berhasil dihapus.");
    }

    // ==========================================
    // MANAJEMEN GURU DALAM KELAS
    // ==========================================

    /** Tambahkan guru ke kelas */
    public function addTeacher(Request $request, int $id)
    {
        $classroom = Classroom::findOrFail($id);

        $validated = $request->validate([
            'teacher_id'     => ['required', 'exists:users,id'],
            'is_coordinator' => ['nullable', 'boolean'],
        ]);

        $teacher = User::where('id', $validated['teacher_id'])
            ->where('role', 'teacher')
            ->firstOrFail();

        // Cek jika sudah ada
        $exists = ClassTeacher::where('classroom_id', $classroom->id)
            ->where('teacher_id', $teacher->id)
            ->exists();

        if ($exists) {
            return back()->with('error', "Guru {$teacher->username} sudah terdaftar di kelas ini.");
        }

        $isCoordinator = $request->boolean('is_coordinator', false);

        ClassTeacher::create([
            'classroom_id'   => $classroom->id,
            'teacher_id'     => $teacher->id,
            'is_coordinator' => $isCoordinator,
            'joined_at'      => now(),
        ]);

        $teacherName = $teacher->teacherProfile?->full_name ?? $teacher->username;

        return redirect()->route('admin.kelas.show', $classroom->id)
            ->with('success', "Guru {$teacherName} berhasil ditambahkan ke kelas {$classroom->name}!");
    }

    /** Hapus guru dari kelas */
    public function removeTeacher(int $id, int $teacherId)
    {
        $classroom = Classroom::findOrFail($id);
        $teacher = User::findOrFail($teacherId);

        ClassTeacher::where('classroom_id', $classroom->id)
            ->where('teacher_id', $teacherId)
            ->delete();

        $teacherName = $teacher->teacherProfile?->full_name ?? $teacher->username;

        return redirect()->route('admin.kelas.show', $classroom->id)
            ->with('success', "Guru {$teacherName} berhasil dikeluarkan dari kelas.");
    }

    /** Ubah status koordinator guru */
    public function toggleCoordinator(int $id, int $teacherId)
    {
        $record = ClassTeacher::where('classroom_id', $id)
            ->where('teacher_id', $teacherId)
            ->firstOrFail();

        $record->is_coordinator = !$record->is_coordinator;
        $record->save();

        $statusText = $record->is_coordinator ? 'Koordinator Utama' : 'Pengajar Reguler';

        return back()->with('success', "Peran guru berhasil diubah menjadi {$statusText}.");
    }

    // ==========================================
    // MANAJEMEN MURID DALAM KELAS
    // ==========================================

    /** Tambahkan murid ke kelas */
    public function addStudent(Request $request, int $id)
    {
        $classroom = Classroom::findOrFail($id);

        $validated = $request->validate([
            'student_id'   => ['nullable', 'exists:users,id'],
            'student_ids'  => ['nullable', 'array'],
            'student_ids.*'=> ['exists:users,id'],
            'status'       => ['nullable', 'in:active,inactive'],
        ]);

        // Mendukung penambahan satu murid atau banyak murid sekaligus
        $studentIds = [];
        if (!empty($validated['student_id'])) {
            $studentIds[] = $validated['student_id'];
        }
        if (!empty($validated['student_ids'])) {
            $studentIds = array_merge($studentIds, $validated['student_ids']);
        }

        $studentIds = array_unique($studentIds);

        if (empty($studentIds)) {
            return back()->with('error', 'Silakan pilih minimal satu murid untuk ditambahkan.');
        }

        $addedCount = 0;
        foreach ($studentIds as $stuId) {
            $student = User::where('id', $stuId)->where('role', 'student')->first();
            if ($student) {
                $created = ClassMember::firstOrCreate([
                    'classroom_id' => $classroom->id,
                    'student_id'   => $student->id,
                ], [
                    'status'       => $validated['status'] ?? 'active',
                    'joined_at'    => now(),
                ]);

                if ($created->wasRecentlyCreated) {
                    $addedCount++;
                }
            }
        }

        return redirect()->route('admin.kelas.show', $classroom->id)
            ->with('success', "{$addedCount} murid berhasil didaftarkan ke kelas {$classroom->name}!");
    }

    /** Hapus murid dari kelas */
    public function removeStudent(int $id, int $studentId)
    {
        $classroom = Classroom::findOrFail($id);
        $student = User::findOrFail($studentId);

        ClassMember::where('classroom_id', $classroom->id)
            ->where('student_id', $studentId)
            ->delete();

        $studentName = $student->studentProfile?->full_name ?? $student->username;

        return redirect()->route('admin.kelas.show', $classroom->id)
            ->with('success', "Murid {$studentName} berhasil dikeluarkan dari kelas.");
    }

    /** Ubah status keaktifan murid di kelas (active / inactive) */
    public function updateStudentStatus(int $id, int $studentId)
    {
        $member = ClassMember::where('classroom_id', $id)
            ->where('student_id', $studentId)
            ->firstOrFail();

        $member->status = $member->status === 'active' ? 'inactive' : 'active';
        $member->save();

        $statusText = $member->status === 'active' ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Status keanggotaan murid berhasil {$statusText}.");
    }
}
