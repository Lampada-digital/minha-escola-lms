<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'

type Course = { id:number; title:string; slug:string; summary:string|null; cover_image:string|null; workload_hours:number; is_free:boolean; price_cents:number }
defineProps<{ courses: Course[] }>()
const money = (cents:number) => new Intl.NumberFormat('pt-BR',{style:'currency',currency:'BRL'}).format(cents/100)
</script>

<template>
  <Head title="Início | Minha Escola LMS" />
  <div class="min-h-screen bg-slate-50 text-slate-900">
    <header class="border-b border-slate-200 bg-white">
      <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
        <Link href="/" class="text-xl font-black tracking-tight text-indigo-700">Minha Escola<span class="text-slate-500"> LMS</span></Link>
        <nav class="flex items-center gap-3 text-sm font-semibold">
          <a href="#cursos" class="hidden text-slate-600 hover:text-indigo-700 sm:block">Cursos</a>
          <Link href="/login" class="rounded-xl px-4 py-2 text-slate-700 hover:bg-slate-100">Entrar</Link>
          <Link href="/register" class="rounded-xl bg-indigo-600 px-4 py-2 text-white shadow-sm hover:bg-indigo-700">Criar conta</Link>
        </nav>
      </div>
    </header>
    <main>
      <section class="bg-gradient-to-br from-slate-950 via-indigo-950 to-indigo-800 text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-6 py-20 md:grid-cols-2 md:items-center md:py-28">
          <div>
            <p class="mb-4 text-sm font-bold uppercase tracking-[.22em] text-indigo-200">Aprenda no seu ritmo</p>
            <h1 class="max-w-2xl text-4xl font-black leading-tight sm:text-5xl">Conhecimento que abre novos caminhos.</h1>
            <p class="mt-6 max-w-xl text-lg leading-8 text-indigo-100">Cursos online, conteúdos organizados e uma experiência de aprendizagem feita para você.</p>
            <a href="#cursos" class="mt-8 inline-flex rounded-xl bg-white px-6 py-3 font-bold text-indigo-800 shadow-lg hover:bg-indigo-50">Explorar cursos</a>
          </div>
          <div class="rounded-3xl border border-white/15 bg-white/10 p-8 shadow-2xl backdrop-blur">
            <div class="grid grid-cols-2 gap-4">
              <div class="rounded-2xl bg-white/10 p-5"><div class="text-3xl">🎓</div><p class="mt-3 font-bold">Aprendizagem</p><p class="mt-1 text-sm text-indigo-100">Conteúdo organizado</p></div>
              <div class="rounded-2xl bg-white/10 p-5"><div class="text-3xl">📚</div><p class="mt-3 font-bold">Flexibilidade</p><p class="mt-1 text-sm text-indigo-100">Estude quando puder</p></div>
              <div class="col-span-2 rounded-2xl bg-white/10 p-5"><p class="text-sm text-indigo-100">Sua jornada começa aqui</p><p class="mt-1 text-2xl font-black">Aprenda. Pratique. Conquiste.</p></div>
            </div>
          </div>
        </div>
      </section>
      <section id="cursos" class="mx-auto max-w-7xl px-6 py-16">
        <div class="mb-8 flex items-end justify-between gap-4"><div><p class="text-sm font-bold uppercase tracking-widest text-indigo-600">Catálogo</p><h2 class="mt-2 text-3xl font-black">Cursos em destaque</h2></div><span class="text-sm text-slate-500">Aprendizagem para todos</span></div>
        <div v-if="courses.length" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          <article v-for="course in courses" :key="course.id" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
            <img v-if="course.cover_image" :src="course.cover_image" :alt="course.title" class="h-44 w-full object-cover" />
            <div v-else class="flex h-44 items-center justify-center bg-gradient-to-br from-indigo-100 to-sky-100 text-5xl">📘</div>
            <div class="p-6"><div class="flex items-center justify-between gap-3"><span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">{{ course.workload_hours }} horas</span><span class="text-sm font-bold text-emerald-700">{{ course.is_free ? 'Gratuito' : money(course.price_cents) }}</span></div><h3 class="mt-4 text-xl font-bold">{{ course.title }}</h3><p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">{{ course.summary }}</p><Link href="/register" class="mt-5 inline-flex font-bold text-indigo-700 hover:text-indigo-900">Inscrever-se →</Link></div>
          </article>
        </div>
        <div v-else class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center"><p class="text-lg font-bold">Estamos preparando nossos cursos.</p><p class="mt-2 text-slate-500">Em breve haverá novidades por aqui.</p></div>
      </section>
    </main>
    <footer class="border-t border-slate-200 bg-white"><div class="mx-auto max-w-7xl px-6 py-8 text-sm text-slate-500">© {{ new Date().getFullYear() }} Minha Escola LMS. Todos os direitos reservados.</div></footer>
  </div>
</template>
