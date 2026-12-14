<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LmsDemoSeeder extends Seeder
{
    public function run(): void
    {
        Course::firstOrCreate(['slug' => 'introducao-a-educacao-digital'], [
            'title' => 'Introdução à Educação Digital',
            'summary' => 'Conheça os fundamentos da aprendizagem em ambientes digitais.',
            'description' => 'Curso demonstrativo para validar a estrutura inicial da plataforma.',
            'workload_hours' => 10,
            'price_cents' => 0,
            'is_free' => true,
            'status' => 'published',
            'published_at' => now(),
        ]);
    }
}
