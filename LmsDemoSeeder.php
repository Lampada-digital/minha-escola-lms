<?php
namespace Database\Seeders;
use App\Models\Course;
use Illuminate\Database\Seeder;
class LmsDemoSeeder extends Seeder { public function run():void { Course::firstOrCreate(['slug'=>'introducao-a-plataforma'],['title'=>'Bem-vindo à Minha Escola','summary'=>'Conheça a plataforma e aprenda a navegar pelos cursos.','description'=>'Curso demonstrativo para apresentar a estrutura da plataforma.','workload_hours'=>1,'is_free'=>true,'price_cents'=>0,'status'=>'published','published_at'=>now()]); } }
