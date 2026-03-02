<template>
  <div class="bg-white rounded-lg border border-gray-200 p-5">
    <h2 class="font-semibold text-gray-700 mb-4">Section 6 — Récapitulatif</h2>

    <div class="space-y-2 text-sm max-w-xs ml-auto">
      <div class="flex justify-between">
        <span class="text-gray-500">Total HT</span>
        <span class="font-medium">{{ fmt(totaux.total_ht) }} F</span>
      </div>
      <div v-if="totaux.montant_remise > 0" class="flex justify-between text-orange-600">
        <span>Remise globale</span>
        <span>- {{ fmt(totaux.montant_remise) }} F</span>
      </div>
      <div class="flex justify-between">
        <span class="text-gray-500">Total TVA</span>
        <span>{{ fmt(totaux.total_tva) }} F</span>
      </div>
      <div v-if="totaux.total_autres_taxes > 0" class="flex justify-between">
        <span class="text-gray-500">Autres taxes</span>
        <span>{{ fmt(totaux.total_autres_taxes) }} F</span>
      </div>
      <div class="flex justify-between border-t pt-2 font-semibold">
        <span>Total TTC</span>
        <span>{{ fmt(totaux.total_ttc) }} F</span>
      </div>
      <div class="flex justify-between bg-green-50 border border-green-200 rounded px-3 py-2 font-bold text-green-800">
        <span>Net à payer</span>
        <span>{{ fmt(totaux.net_a_payer) }} F</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { formatMontant } from '@/Composables/useFactureCalcul';

defineProps({
  totaux: { type: Object, required: true },
});

function fmt(val) {
  return formatMontant(val);
}
</script>
