<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CourseController extends Controller
{
    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()?->isAdmin(), 403, 'Acesso restrito à administração.');
    }

    public function index(Request $request): Response
    {
        $this->ensureAdmin($request);
        return Inertia::render('admin/courses/Index', [
            'courses' => Course::with('teacher:id,name')->latest()->paginate(12),
        ]);
    }

    public function create(Request $request): Response
    {
        $this->ensureAdmin($request);
        return Inertia::render('admin/courses/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin($request);
        $data = $request->validate([
            'title' => ['required','string','max:180'],
            'summary' => ['nullable','string','max:500'],
            'description' => ['nullable','string'],
            'workload_hours' => ['required','integer','min:0','max:1000'],
            'is_free' => ['required','boolean'],
            'price_cents' => ['required','integer','min:0'],
            'status' => ['required','in:draft,published'],
        ]);
        if ($data['is_free']) { $data['price_cents'] = 0; }
        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        $data['teacher_id'] = null;
        $data['published_at'] = $data['status'] === 'published' ? now() : null;
        Course::create($data);
        return to_route('admin.courses.index')->with('success', 'Curso cadastrado.');
    }
}
