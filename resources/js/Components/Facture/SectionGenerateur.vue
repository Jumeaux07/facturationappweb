<template>
  <div class="bg-white rounded-lg border border-gray-200 p-5">
    <h2 class="font-semibold text-gray-700 mb-4">Section 1 — Type de facture</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <!-- Type de facture -->
      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">Type de facture</label>
        <select v-model="form.type_facture" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
          <option value="vente">Facture de vente</option>
          <option value="proforma">Facture proforma</option>
          <option value="bordereau">Bordereau d'achat</option>
          <option value="avoir">Facture d'avoir</option>
        </select>
      </div>

      <!-- Mode de paiement -->
      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">Mode de paiement</label>
        <select v-model="form.mode_paiement" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
          <option value="especes">Espèces</option>
          <option value="carte_bancaire">Carte bancaire</option>
          <option value="cheque">Chèque</option>
          <option value="mobile_money">Mobile Money</option>
          <option value="virement">Virement</option>
          <option value="a_terme">À terme</option>
        </select>
      </div>

      <!-- Type de facturation -->
      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">Type de facturation</label>
        <select v-model="form.type_facturation" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
          <option value="B2C">B2C — Particulier</option>
          <option value="B2B">B2B — Entreprise (NCC)</option>
          <option value="B2F">B2F — Fonctionnaire</option>
          <option value="B2G">B2G — Gouvernement</option>
        </select>
      </div>
    </div>

    <!-- Depuis reçu -->
    <div class="mt-4 flex items-center gap-3">
      <input type="checkbox" id="depuis_recu" v-model="form.depuis_recu" class="rounded text-green-600" />
      <label for="depuis_recu" class="text-sm text-gray-600">Généré depuis un reçu</label>
      <input
        v-if="form.depuis_recu"
        v-model="form.numero_recu"
        type="text"
        placeholder="Numéro du reçu"
        class="border border-gray-300 rounded px-3 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 w-48"
      />
    </div>

    <!-- Aperçu numéro -->
    <div v-if="apercuNumero" class="mt-4 text-xs text-gray-500">
      Prochain numéro : <span class="font-mono font-semibold text-green-700">{{ apercuNumeroFormate }}</span>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  form:          { type: Object, required: true },
  apercuNumero:  { type: String, default: null },
});

const apercuNumeroFormate = computed(() => {
  if (!props.apercuNumero || !props.form.type_facture) return props.apercuNumero;
  const base = props.apercuNumero.replace(/^[PAB]/, '');
  switch (props.form.type_facture) {
    case 'proforma':  return 'P' + base;
    case 'avoir':     return 'A' + base;
    case 'bordereau': return 'B' + base;
    default:          return base;
  }
});
</script>
