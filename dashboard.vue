<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3'
import LmsLayout from '@/layouts/LmsLayout.vue'

type Enrollment = { id:number; status:string; course:{id:number;title:string;slug:string;summary:string|null;cover_image:string|null} }
type Course = { id:number;title:string;status:string;teacher?:{name:string}|null }
const props = defineProps<{stats:{courses:number;publishedCourses:number};enrollments:Enrollment[];recentCourses:Course[];role:string}>()
const page = usePage<any>()
</script>

<template>
  <Head title="Painel" />
  <LmsLayout>
    <div class="space-y-8 p-6 lg:p-8">
      <div><p class="text-sm font-semibold text-indigo-600">Minha Escola LMS</p><h1 class="mt-1 text-3xl font-black text-slate-900">Olá, {{ page.props.auth.user.name }} 👋</h1><p class="mt-2 text-slate-500">Bem-vindo ao seu ambiente de aprendizagem.</p></div>
      <div class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><p class="text-sm text-slate-500">{{ role === 'admin' ? 'Cursos cadastrados' : 'Minhas matrículas' }}</p><p class="mt-2 text-3xl font-black text-slate-900">{{ stats.courses }}</p></div>
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><p class="text-sm text-slate-500">Cursos publicados</p><p class="mt-2 text-3xl font-black text-slate-900">{{ stats.publishedCourses }}</p></div>
      </div>
      <section v-if="role === 'admin'" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3"><div><h2 class="text-xl font-bold">Gestão de cursos</h2><p class="mt-1 text-sm text-slate-500">Cadastre e acompanhe o catálogo da instituição.</p></div><Link href="/admin/courses" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Administrar cursos</Link></div>
        <div class="mt-5 divide-y divide-slate-100"><div v-for="course in recentCourses" :key="course.id" class="flex items-center justify-between py-3"><div><p class="font-semibold">{{ course.title }}</p><p class="text-sm text-slate-500">{{ course.teacher?.name ?? 'Sem professor atribuído' }}</p></div><span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold">{{ course.status }}</span></div><p v-if="!recentCourses.length" class="py-5 text-sm text-slate-500">Nenhum curso cadastrado.</p></div>
      </section>
      <section v-else class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><h2 class="text-xl font-bold">Meus cursos</h2><div v-if="enrollments.length" class="mt-5 grid gap-4 md:grid-cols-2"><article v-for="item in enrollments" :key="item.id" class="rounded-xl border border-slate-200 p-4"><p class="font-bold">{{ item.course.title }}</p><p class="mt-2 text-sm text-slate-500">Matrícula: {{ item.status }}</p></article></div><p v-else class="mt-3 text-sm text-slate-500">Você ainda não possui matrículas. Explore o catálogo para conhecer os cursos.</p><Link href="/" class="mt-5 inline-flex font-bold text-indigo-700">Ver catálogo →</Link></section>
    </div>
  </LmsLayout>
</template>
