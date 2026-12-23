<?php

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Assignment;
use App\Models\AssessmentAttempt;
use App\Models\AssignmentSubmission;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        // Kelas yang diikuti murid
        $classrooms = $student->enrolledClassrooms()
            ->where('class_members.status', 'active')
            ->with(['classTeachers.teacher.teacherProfile'])
            ->get();

        $classroomIds = $classrooms->pluck('id');

        // Total aktivitas dan yang sudah selesai
        $completedAssessmentsCount = AssessmentAttempt::where('student_id', $student->id)
            ->whereNotNull('submitted_at')
            ->count();
        $completedAssignmentsCount = AssignmentSubmission::where('student_id', $student->id)
            ->count();
        $totalCompleted = $completedAssessmentsCount + $completedAssignmentsCount;

        $totalAssessments = Assessment::whereIn('classroom_id', $classroomIds)->count();
        $totalAssignments = Assignment::whereIn('classroom_id', $classroomIds)->count();
        $totalActivities = $totalAssessments + $totalAssignments;

        $progressPercent = $totalActivities > 0 ? min(100, round(($totalCompleted / $totalActivities) * 100)) : 0;

        $averageScore = AssessmentAttempt::where('student_id', $student->id)
            ->whereNotNull('submitted_at')
            ->avg('score');

        // Daftar aktivitas mendatang
        $upcomingAssessments = Assessment::whereIn('classroom_id', $classroomIds)
            ->with('classroom')
            ->whereDoesntHave('attempts', function ($q) use ($student) {
                $q->where('student_id', $student->id)->whereNotNull('submitted_at');
            })
            ->latest('created_at')
            ->take(5)
            ->get()
            ->map(function ($a) {
                return [
                    'id'       => $a->id,
                    'title'    => $a->title,
                    'class'    => $a->classroom?->name ?? 'Kelas',
                    'class_id' => $a->classroom_id,
                    'type'     => ucfirst($a->activity_type ?? 'Latihan'),
                    'deadline' => $a->deadline ? date('d M Y', strtotime($a->deadline)) : 'Tidak ada tenggat',
                    'icon'     => $a->activity_type === 'quiz' ? 'kuis' : 'latihan',
                    'symbol'   => $a->activity_type === 'quiz' ? '?' : '✎',
                    'url'      => route('murid.kelas.latihanDetail', ['id' => $a->classroom_id, 'latihanId' => $a->id]),
                ];
            });

        $upcomingAssignments = Assignment::whereIn('classroom_id', $classroomIds)
            ->with('classroom')
            ->whereDoesntHave('submissions', function ($q) use ($student) {
                $q->where('student_id', $student->id);
            })
            ->latest('created_at')
            ->take(5)
            ->get()
            ->map(function ($t) {
                return [
                    'id'       => $t->id,
                    'title'    => $t->title,
                    'class'    => $t->classroom?->name ?? 'Kelas',
                    'class_id' => $t->classroom_id,
                    'type'     => 'Tugas',
                    'deadline' => $t->deadline ? date('d M Y', strtotime($t->deadline)) : 'Tidak ada tenggat',
                    'icon'     => 'tugas',
                    'symbol'   => '▤',
                    'url'      => route('murid.kelas.tugasDetail', ['id' => $t->classroom_id, 'tugasId' => $t->id]),
                ];
            });

        $upcomingActivities = $upcomingAssessments->concat($upcomingAssignments)->take(5);

        // Pengumuman kelas yang relevan
        $announcements = Notification::where(function ($q) use ($classroomIds, $student) {
                $q->where('user_id', $student->id);
                foreach ($classroomIds as $cid) {
                    $q->orWhere('title', 'like', "%[Kelas #{$cid}]%");
                }
            })
            ->where('title', 'like', '%[Kelas #%')
            ->latest()
            ->get()
            ->unique(fn($n) => $n->title . '|' . $n->message)
            ->map(function ($n) use ($classrooms) {
                preg_match('/\[Kelas #(\d+)\]\s*(.*)/', $n->title, $matches);
                $classId = $matches[1] ?? null;
                $cleanTitle = !empty($matches[2]) ? $matches[2] : $n->title;
                $classroom = $classrooms->firstWhere('id', $classId);

                return [
                    'id'         => $n->id,
                    'judul'      => $cleanTitle,
                    'isi'        => $n->message,
                    'tanggal'    => $n->created_at?->format('d F Y') ?? 'Baru saja',
                    'kelas_nama' => $classroom?->name ?? 'Pengumuman Kelas',
                ];
            })
            ->values()
            ->take(5);

        // Notifikasi terbaru
        $unreadNotifications = Notification::where('user_id', $student->id)
            ->latest()
            ->take(5)
            ->get();

        return view('murid.dashboard.index', [
            'student'            => $student,
            'totalClasses'       => $classrooms->count(),
            'totalCompleted'     => $totalCompleted,
            'totalActivities'    => $totalActivities,
            'progressPercent'    => $progressPercent,
            'averageScore'       => $averageScore ? round($averageScore) : null,
            'upcomingActivities' => $upcomingActivities,
            'announcements'      => $announcements,
            'unreadNotifications'=> $unreadNotifications,
            'classrooms'         => $classrooms->take(3),
        ]);
    }
}
