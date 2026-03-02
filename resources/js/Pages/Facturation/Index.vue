<template>
  <AppLayout title="Mes Factures">
    <div class="max-w-6xl mx-auto">
      <!-- En-tête -->
      <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Mes Factures</h1>
        <Link :href="route('factures.create')"
          class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm font-medium">
          + Nouvelle Facture
        </Link>
      </div>

      <!-- Tableau -->
      <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
          <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
            <tr>
              <th class="px-4 py-3 text-left">Numéro</th>
              <th class="px-4 py-3 text-left">Type</th>
              <th class="px-4 py-3 text-left">Client</th>
              <th class="px-4 py-3 text-right">Net à payer</th>
              <th class="px-4 py-3 text-center">Statut</th>
              <th class="px-4 py-3 text-left">Date</th>
              <th class="px-4 py-3"></th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="facture in factures.data" :key="facture.id"
              class="border-t border-gray-100 hover:bg-gray-50">
              <td class="px-4 py-3 font-mono text-xs">
                {{ facture.numero_facture ?? '(brouillon)' }}
              </td>
              <td class="px-4 py-3">
                <span class="capitalize">{{ facture.type_facture }}</span>
              </td>
              <td class="px-4 py-3">{{ facture.client_nom ?? '—' }}</td>
              <td class="px-4 py-3 text-right font-medium">
                {{ formatMontant(facture.net_a_payer) }} F
              </td>
              <td class="px-4 py-3 text-center">
                <span :class="badgeClass(facture.statut)" class="text-xs px-2 py-0.5 rounded-full font-medium">
                  {{ facture.statut }}
                </span>
              </td>
              <td class="px-4 py-3 text-gray-500 text-xs">
                {{ formatDate(facture.created_at) }}
              </td>
              <td class="px-4 py-3 flex gap-2 justify-end">
                <Link :href="route('factures.show', facture.id)"
                  class="text-blue-600 hover:underline text-xs">Voir</Link>
                <Link v-if="facture.statut === 'brouillon'" :href="route('factures.edit', facture.id)"
                  class="text-green-600 hover:underline text-xs">Modifier</Link>
              </td>
            </tr>
          </tbody>
        </table>

        <p v-if="factures.data.length === 0"
          class="text-center text-gray-400 py-10">
          Aucune facture. Créez votre première facture.
        </p>
      </div>

      <!-- Pagination -->
      <div v-if="factures.last_page > 1" class="mt-4 flex gap-2 justify-center text-sm">
        <Link v-for="page in factures.links" :key="page.label"
          :href="page.url ?? '#'"
          class="px-3 py-1 rounded border"
          :class="page.active ? 'bg-green-600 text-white border-green-600' : 'border-gray-300 text-gray-600 hover:bg-gray-50'"
          v-html="page.label"
        />
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { formatMontant } from '@/Composables/useFactureCalcul';

defineProps({
  factures: { type: Object, required: true },
});

function badgeClass(statut) {
  return {
    brouillon: 'bg-yellow-100 text-yellow-700',
    genere:    'bg-green-100 text-green-700',
    annule:    'bg-red-100 text-red-600',
  }[statut] ?? 'bg-gray-100 text-gray-600';
}

function formatDate(dateStr) {
  if (!dateStr) return '';
  return new Date(dateStr).toLocaleDateString('fr-FR');
}
</script>
