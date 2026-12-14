<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();
        $stats = [
            'courses' => $user->isAdmin() ? Course::count() : $user->enrollments()->count(),
            'publishedCourses' => Course::where('status', 'published')->count(),
        ];

        $enrollments = $user->isStudent()
            ? $user->enrollments()->with('course:id,title,slug,summary,cover_image')->latest()->take(8)->get()
            : collect();

        $recentCourses = $user->isAdmin()
            ? Course::with('teacher:id,name')->latest()->take(8)->get()
            : collect();

        return Inertia::render('dashboard', [
            'stats' => $stats,
            'enrollments' => $enrollments,
            'recentCourses' => $recentCourses,
            'role' => $user->role,
        ]);
    }
}
