<template>
  <div class="bg-white rounded-lg border border-gray-200 p-5">
    <div class="flex items-center justify-between mb-4">
      <h2 class="font-semibold text-gray-700">Section 3 — Articles</h2>
      <button type="button" @click="ajouterArticle"
        class="bg-green-600 hover:bg-green-700 text-white text-xs px-3 py-1.5 rounded">
        + Ajouter un article
      </button>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-gray-50 text-xs text-gray-500 text-left">
            <th class="px-2 py-2">#</th>
            <th class="px-2 py-2">Réf.</th>
            <th class="px-2 py-2">Désignation</th>
            <th class="px-2 py-2">Unité</th>
            <th class="px-2 py-2 text-right">Qté</th>
            <th class="px-2 py-2 text-right">PU HT</th>
            <th class="px-2 py-2 text-right">Rem.%</th>
            <th class="px-2 py-2">TVA</th>
            <th class="px-2 py-2 text-right">Total HT</th>
            <th class="px-2 py-2 text-right">TVA</th>
            <th class="px-2 py-2"></th>
          </tr>
        </thead>
        <tbody>
          <ArticleLigne
            v-for="(art, i) in articles"
            :key="art._key"
            :article="art"
            @supprimer="supprimerArticle(i)"
            @change="$emit('change')"
          />
        </tbody>
      </table>
    </div>

    <p v-if="articles.length === 0" class="text-center text-sm text-gray-400 py-6">
      Aucun article. Cliquez sur "Ajouter un article".
    </p>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import ArticleLigne from './ArticleLigne.vue';

const props = defineProps({
  articles: { type: Array, required: true },
});

const emit = defineEmits(['change']);

let keyCounter = props.articles.length;

// Assurer que chaque article a une clé unique pour le rendu
props.articles.forEach((art, i) => {
  if (!art._key) art._key = i;
});

function articleVide() {
  return {
    _key:               keyCounter++,
    ordre:              props.articles.length + 1,
    reference:          '',
    designation:        '',
    unite:              '',
    quantite:           1,
    prix_unitaire_ht:   0,
    remise_article_pct: 0,
    taux_tva_type:      'tva_normale',
    taux_tva_valeur:    18,
    autres_taxes:       [],
    total_hors_tva:     0,
    montant_tva:        0,
    montant_autres_taxes: 0,
  };
}

function ajouterArticle() {
  props.articles.push(articleVide());
}

function supprimerArticle(index) {
  props.articles.splice(index, 1);
  // Renuméroter
  props.articles.forEach((art, i) => { art.ordre = i + 1; });
  emit('change');
}
</script>
