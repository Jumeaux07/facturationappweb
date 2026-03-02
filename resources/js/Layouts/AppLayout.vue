<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Barre de navigation -->
    <nav class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between">
      <div class="flex items-center gap-4">
        <span class="text-lg font-bold text-green-700">FNE Facturation</span>
        <Link :href="route('factures.index')" class="text-sm text-gray-600 hover:text-green-700">
          Mes Factures
        </Link>
        <Link :href="route('factures.create')" class="text-sm text-gray-600 hover:text-green-700">
          Nouvelle Facture
        </Link>
      </div>
      <div v-if="$page.props.auth?.user" class="text-sm text-gray-500">
        {{ $page.props.auth.user.name }}
      </div>
    </nav>

    <!-- Flash messages -->
    <div v-if="flash.success" class="mx-6 mt-4 p-3 bg-green-100 text-green-800 rounded border border-green-300 text-sm">
      {{ flash.success }}
    </div>
    <div v-if="flash.error" class="mx-6 mt-4 p-3 bg-red-100 text-red-800 rounded border border-red-300 text-sm">
      {{ flash.error }}
    </div>

    <!-- Contenu principal -->
    <main class="px-6 py-6">
      <slot />
    </main>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const flash = computed(() => page.props.flash ?? {});
</script>
