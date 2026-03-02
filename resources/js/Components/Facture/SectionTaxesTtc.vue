<template>
  <div class="bg-white rounded-lg border border-gray-200 p-5">
    <div class="flex items-center justify-between mb-4">
      <h2 class="font-semibold text-gray-700">Section 5 — Taxes sur TTC</h2>
      <button type="button" @click="ajouterTaxe"
        class="text-green-600 hover:text-green-700 text-xs border border-green-600 rounded px-2 py-1">
        + Taxe
      </button>
    </div>

    <div v-if="form.taxes_sur_ttc && form.taxes_sur_ttc.length > 0" class="space-y-2">
      <div v-for="(taxe, i) in form.taxes_sur_ttc" :key="i" class="flex gap-3 items-center">
        <input v-model="taxe.nom" type="text" placeholder="Nom de la taxe"
          class="flex-1 border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-green-500"
          @input="$emit('change')" />
        <input v-model.number="taxe.taux" type="number" min="0" step="0.01" placeholder="Taux %"
          class="w-24 border border-gray-300 rounded px-3 py-1.5 text-sm text-right focus:outline-none focus:ring-1 focus:ring-green-500"
          @input="$emit('change')" />
        <span class="text-sm text-gray-400">%</span>
        <button type="button" @click="supprimerTaxe(i)"
          class="text-red-400 hover:text-red-600 text-xs">✕</button>
      </div>
    </div>
    <p v-else class="text-sm text-gray-400">Aucune taxe additionnelle.</p>
  </div>
</template>

<script setup>
const props = defineProps({ form: { type: Object, required: true } });
const emit = defineEmits(['change']);

function ajouterTaxe() {
  if (!props.form.taxes_sur_ttc) props.form.taxes_sur_ttc = [];
  props.form.taxes_sur_ttc.push({ nom: '', taux: 0 });
}

function supprimerTaxe(i) {
  props.form.taxes_sur_ttc.splice(i, 1);
  emit('change');
}
</script>
