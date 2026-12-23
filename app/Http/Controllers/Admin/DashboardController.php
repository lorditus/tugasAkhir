<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Classroom;
use App\Models\Material;
use App\Models\Assessment;
use App\Models\Assignment;
use App\Models\ClassMember;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalStudents = User::where('role', 'student')->count();
        $totalAdmins = User::where('role', 'admin')->count();

        $totalClasses = Classroom::count();
        $activeClasses = Classroom::where('status', 'active')->count();

        $totalMaterials = Material::count();
        $totalActivities = Assessment::count() + Assignment::count();
        $totalEnrollments = ClassMember::where('status', 'active')->count();

        $recentUsers = User::with(['teacherProfile', 'studentProfile'])
            ->latest()
            ->take(6)
            ->get();

        $recentClasses = Classroom::with([
            'teachers.teacherProfile',
            'students',
        ])
            ->withCount(['students', 'materials'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'totalUsers'       => $totalUsers,
            'totalTeachers'    => $totalTeachers,
            'totalStudents'    => $totalStudents,
            'totalAdmins'      => $totalAdmins,
            'totalClasses'     => $totalClasses,
            'activeClasses'    => $activeClasses,
            'totalMaterials'   => $totalMaterials,
            'totalActivities'  => $totalActivities,
            'totalEnrollments' => $totalEnrollments,
            'recentUsers'      => $recentUsers,
            'recentClasses'    => $recentClasses,
        ]);
    }
}
