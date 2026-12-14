<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import LmsLayout from '@/layouts/LmsLayout.vue'
type Course = {id:number;title:string;slug:string;status:string;is_free:boolean;workload_hours:number;teacher?:{name:string}|null}
defineProps<{courses:{data:Course[];links:any[];current_page:number;last_page:number}}>()
</script>
<template>
  <Head title="Cursos | Administração"/><LmsLayout><div class="space-y-6 p-6 lg:p-8"><div class="flex flex-wrap items-center justify-between gap-3"><div><h1 class="text-3xl font-black">Cursos</h1><p class="mt-1 text-slate-500">Gerencie o catálogo da instituição.</p></div><Link href="/admin/courses/create" class="rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white">Novo curso</Link></div><div class="overflow-hidden rounded-2xl border border-slate-200 bg-white"><table class="w-full text-left text-sm"><thead class="bg-slate-50 text-slate-500"><tr><th class="px-5 py-4">Curso</th><th class="px-5 py-4">Carga horária</th><th class="px-5 py-4">Acesso</th><th class="px-5 py-4">Status</th></tr></thead><tbody class="divide-y divide-slate-100"><tr v-for="course in courses.data" :key="course.id"><td class="px-5 py-4 font-semibold">{{ course.title }}</td><td class="px-5 py-4">{{ course.workload_hours }} h</td><td class="px-5 py-4">{{ course.is_free ? 'Gratuito' : 'Pago' }}</td><td class="px-5 py-4">{{ course.status }}</td></tr><tr v-if="!courses.data.length"><td colspan="4" class="px-5 py-10 text-center text-slate-500">Nenhum curso cadastrado.</td></tr></tbody></table></div></div></LmsLayout>
</template>
