<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3'
const page = usePage<any>()
const logout = () => router.post('/logout')
</script>
<template>
  <div class="min-h-screen bg-slate-50 text-slate-900">
    <header class="border-b border-slate-200 bg-white">
      <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
        <Link href="/" class="font-black tracking-tight text-indigo-700">Minha Escola <span class="text-slate-400">LMS</span></Link>
        <nav class="flex items-center gap-4 text-sm font-semibold">
          <Link href="/dashboard" class="text-slate-600 hover:text-indigo-700">Painel</Link>
          <span class="hidden text-slate-500 sm:inline">{{ page.props.auth?.user?.name }}</span>
          <button @click="logout" class="rounded-lg border border-slate-200 px-3 py-2 hover:bg-slate-50">Sair</button>
        </nav>
      </div>
    </header>
    <main class="mx-auto max-w-7xl"><slot /></main>
  </div>
</template>
