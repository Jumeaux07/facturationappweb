<template>
  <AppLayout :title="`Modifier Facture${facture.numero_facture ? ' ' + facture.numero_facture : ''}`">
    <div class="max-w-5xl mx-auto">
      <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
          Modifier la facture
          <span v-if="facture.numero_facture" class="font-mono text-green-700 text-lg">
            {{ facture.numero_facture }}
          </span>
          <span v-else class="text-gray-400 text-base">(brouillon)</span>
        </h1>
        <Link :href="route('factures.index')" class="text-sm text-gray-500 hover:text-gray-700">
          ← Retour
        </Link>
      </div>

      <!-- Avoir : avertissement -->
      <div v-if="facture.type_facture === 'avoir' && facture.facture_originale_id"
        class="mb-4 p-3 bg-orange-50 border border-orange-200 rounded text-sm text-orange-700">
        Ceci est un avoir. Vous pouvez uniquement modifier les quantités (≤ quantités originales).
      </div>

      <form @submit.prevent>
        <div class="space-y-5">
          <SectionGenerateur :form="form" :apercu-numero="apercuNumero"
            :readonly="facture.type_facture === 'avoir'" />
          <SectionClient :form="form" />
          <SectionArticles :articles="form.articles" :avoir="facture.type_facture === 'avoir'"
            @change="recalculer" />
          <SectionRemiseGlobale :form="form" @change="recalculer" />
          <SectionTaxesTtc :form="form" @change="recalculer" />
          <SectionResume :totaux="totaux" />

          <!-- Erreurs -->
          <div v-if="Object.keys(form.errors).length > 0"
            class="bg-red-50 border border-red-200 rounded p-4 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
              <li v-for="(err, key) in form.errors" :key="key">{{ err }}</li>
            </ul>
          </div>

          <FactureActions
            :loading="form.processing || generating"
            :facture-id="facture.id"
            @sauvegarder="sauvegarder"
            @generer="generer"
          />
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import { computed, ref } from 'vue';
import { useForm, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import SectionGenerateur from '@/Components/Facture/SectionGenerateur.vue';
import SectionClient from '@/Components/Facture/SectionClient.vue';
import SectionArticles from '@/Components/Facture/SectionArticles.vue';
import SectionRemiseGlobale from '@/Components/Facture/SectionRemiseGlobale.vue';
import SectionTaxesTtc from '@/Components/Facture/SectionTaxesTtc.vue';
import SectionResume from '@/Components/Facture/SectionResume.vue';
import FactureActions from '@/Components/Facture/FactureActions.vue';
import { calculerTotaux, calculerLigne, tauxTvaParType } from '@/Composables/useFactureCalcul';

const props = defineProps({
  facture:      { type: Object, required: true },
  apercuNumero: { type: String, default: null },
});

const generating = ref(false);

const form = useForm({
  client_id:          props.facture.client_id,
  type_facture:       props.facture.type_facture,
  mode_paiement:      props.facture.mode_paiement,
  type_facturation:   props.facture.type_facturation,
  depuis_recu:        props.facture.depuis_recu,
  numero_recu:        props.facture.numero_recu ?? '',
  client_nom:         props.facture.client_nom ?? '',
  client_telephone:   props.facture.client_telephone ?? '',
  client_email:       props.facture.client_email ?? '',
  client_ncc:         props.facture.client_ncc ?? '',
  message_commercial: props.facture.message_commercial ?? '',
  pied_de_page:       props.facture.pied_de_page ?? '',
  remise_globale_pct: parseFloat(props.facture.remise_globale_pct) || 0,
  taxes_sur_ttc:      props.facture.taxes_sur_ttc ?? [],
  articles:           (props.facture.articles ?? []).map((art, i) => ({
    ...art,
    _key: i,
    ordre: art.ordre ?? i + 1,
    remise_article_pct: parseFloat(art.remise_article_pct) || 0,
    taux_tva_valeur:    parseFloat(art.taux_tva_valeur) || 0,
    autres_taxes:       art.autres_taxes ?? [],
  })),
});

const totaux = computed(() => {
  const arts = form.articles.map(art => {
    const tva = parseFloat(art.taux_tva_valeur) || tauxTvaParType(art.taux_tva_type);
    return { ...art, taux_tva_valeur: tva, ...calculerLigne({ ...art, taux_tva_valeur: tva }) };
  });
  return calculerTotaux(arts, form.remise_globale_pct, form.taxes_sur_ttc ?? []);
});

function recalculer() {}

function buildPayload() {
  return {
    ...form.data(),
    ...totaux.value,
    articles: form.articles.map((art, i) => {
      const tva = parseFloat(art.taux_tva_valeur) || tauxTvaParType(art.taux_tva_type);
      return { ...art, taux_tva_valeur: tva, ordre: i + 1, ...calculerLigne({ ...art, taux_tva_valeur: tva }) };
    }),
  };
}

function sauvegarder() {
  form.transform(() => buildPayload()).put(route('factures.update', props.facture.id));
}

function generer() {
  generating.value = true;
  form.transform(() => buildPayload()).put(route('factures.update', props.facture.id), {
    onSuccess: () => {
      router.post(route('factures.generer', props.facture.id), {}, {
        onFinish: () => { generating.value = false; },
      });
    },
    onError: () => { generating.value = false; },
  });
}
</script>
