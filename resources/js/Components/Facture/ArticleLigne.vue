<template>
  <tr class="border-b border-gray-100 hover:bg-gray-50">
    <!-- Ordre -->
    <td class="px-2 py-2 text-center text-xs text-gray-400">{{ article.ordre }}</td>

    <!-- Référence -->
    <td class="px-2 py-2">
      <input v-model="article.reference" type="text" placeholder="Réf."
        class="w-full text-xs border border-gray-200 rounded px-2 py-1 focus:outline-none focus:ring-1 focus:ring-green-500" />
    </td>

    <!-- Désignation -->
    <td class="px-2 py-2">
      <input v-model="article.designation" type="text" placeholder="Désignation *"
        class="w-full text-xs border border-gray-200 rounded px-2 py-1 focus:outline-none focus:ring-1 focus:ring-green-500" />
    </td>

    <!-- Unité -->
    <td class="px-2 py-2">
      <input v-model="article.unite" type="text" placeholder="U"
        class="w-20 text-xs border border-gray-200 rounded px-2 py-1 focus:outline-none focus:ring-1 focus:ring-green-500" />
    </td>

    <!-- Quantité -->
    <td class="px-2 py-2">
      <input v-model.number="article.quantite" type="number" min="0" step="0.01"
        class="w-24 text-xs border border-gray-200 rounded px-2 py-1 text-right focus:outline-none focus:ring-1 focus:ring-green-500"
        @input="recalculer" />
    </td>

    <!-- PU HT -->
    <td class="px-2 py-2">
      <input v-model.number="article.prix_unitaire_ht" type="number" min="0" step="1"
        class="w-28 text-xs border border-gray-200 rounded px-2 py-1 text-right focus:outline-none focus:ring-1 focus:ring-green-500"
        @input="recalculer" />
    </td>

    <!-- Remise % -->
    <td class="px-2 py-2">
      <input v-model.number="article.remise_article_pct" type="number" min="0" max="100" step="0.01"
        class="w-16 text-xs border border-gray-200 rounded px-2 py-1 text-right focus:outline-none focus:ring-1 focus:ring-green-500"
        @input="recalculer" />
    </td>

    <!-- TVA -->
    <td class="px-2 py-2">
      <select v-model="article.taux_tva_type"
        class="w-full text-xs border border-gray-200 rounded px-2 py-1 focus:outline-none focus:ring-1 focus:ring-green-500"
        @change="onTvaChange">
        <option v-for="(info, key) in TVA_TYPES" :key="key" :value="key">{{ info.label }}</option>
      </select>
    </td>

    <!-- Total HT ligne -->
    <td class="px-2 py-2 text-right text-xs font-medium text-gray-700">
      {{ formatMontant(article.total_hors_tva) }}
    </td>

    <!-- TVA montant -->
    <td class="px-2 py-2 text-right text-xs text-gray-500">
      {{ formatMontant(article.montant_tva) }}
    </td>

    <!-- Supprimer -->
    <td class="px-2 py-2 text-center">
      <button type="button" @click="$emit('supprimer')"
        class="text-red-400 hover:text-red-600 text-xs px-1">✕</button>
    </td>
  </tr>
</template>

<script setup>
import { TVA_TYPES, tauxTvaParType, calculerLigne, formatMontant } from '@/Composables/useFactureCalcul';

const props = defineProps({
  article: { type: Object, required: true },
});

const emit = defineEmits(['update:article', 'supprimer', 'change']);

function onTvaChange() {
  props.article.taux_tva_valeur = tauxTvaParType(props.article.taux_tva_type);
  recalculer();
}

function recalculer() {
  const calc = calculerLigne(props.article);
  Object.assign(props.article, calc);
  emit('change');
}
</script>
