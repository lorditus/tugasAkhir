<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Assignment;
use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = Auth::user();

        // Kelas yang diajar oleh guru
        $classrooms = $teacher->taughtClassrooms()
            ->with('classMembers')
            ->get();

        $classroomIds = $classrooms->pluck('id');

        // Murid aktif dan unik
        $studentIds = $classrooms
            ->flatMap(fn($class) => $class->classMembers
                ->where('status', 'active')
                ->pluck('student_id'))
            ->unique()
            ->values();

        // Statistik materi
        $totalMaterials = Material::whereIn(
            'classroom_id',
            $classroomIds
        )->count();

        // Statistik aktivitas
        $totalAssessments = Assessment::whereIn(
            'classroom_id',
            $classroomIds
        )->count();

        $totalAssignments = Assignment::whereIn(
            'classroom_id',
            $classroomIds
        )->count();

        // Rata-rata progress murid
        $averageProgress = MaterialProgress::whereIn(
            'student_id',
            $studentIds
        )
            ->whereHas('material', function ($query) use ($classroomIds) {
                $query->whereIn('classroom_id', $classroomIds);
            })
            ->avg('progress_percent');

        // Aktivitas terbaru
        $recentAssessments = Assessment::whereIn(
            'classroom_id',
            $classroomIds
        )
            ->with('classroom')
            ->latest()
            ->take(6)
            ->get();

        $recentAssignments = Assignment::whereIn(
            'classroom_id',
            $classroomIds
        )
            ->with('classroom')
            ->latest()
            ->take(6)
            ->get();

        $recentActivities = $recentAssessments
            ->concat($recentAssignments)
            ->sortByDesc('created_at')
            ->take(6)
            ->values();

        // Materi terbaru
        $recentMaterials = Material::whereIn(
            'classroom_id',
            $classroomIds
        )
            ->with(['category', 'classroom'])
            ->latest()
            ->take(3)
            ->get();

        // Notifikasi terbaru
        $unreadNotifications = Notification::where('user_id', $teacher->id)
            ->count();

        return view('guru.dashboard.index', [
            'teacher' => $teacher,
            'totalClasses' => $classrooms->count(),
            'totalStudents' => $studentIds->count(),
            'totalMaterials' => $totalMaterials,
            'totalActivities' => $totalAssessments + $totalAssignments,
            'averageProgress' => round($averageProgress ?? 0),
            'recentActivities' => $recentActivities,
            'recentMaterials' => $recentMaterials,
            'unreadNotifications' => $unreadNotifications,
            'classrooms' => $classrooms,
        ]);
    }
}
