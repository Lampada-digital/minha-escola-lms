<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Inertia\Inertia;
use Inertia\Response;

class PortalController extends Controller
{
    public function home(): Response
    {
        return Inertia::render('portal/Home', [
            'courses' => Course::query()->where('status', 'published')->latest('published_at')->take(6)->get(['id','title','slug','summary','cover_image','workload_hours','is_free','price_cents']),
        ]);
    }
}
