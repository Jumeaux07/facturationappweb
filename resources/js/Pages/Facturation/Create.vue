<template>
  <AppLayout title="Nouvelle Facture">
    <div class="max-w-5xl mx-auto">
      <h1 class="text-2xl font-bold text-gray-800 mb-6">Nouvelle Facture</h1>

      <form @submit.prevent>
        <div class="space-y-5">
          <SectionGenerateur :form="form" :apercu-numero="apercuNumero" />
          <SectionClient :form="form" />
          <SectionArticles :articles="form.articles" @change="recalculer" />
          <SectionRemiseGlobale :form="form" @change="recalculer" />
          <SectionTaxesTtc :form="form" @change="recalculer" />
          <SectionResume :totaux="totaux" />

          <!-- Erreurs de validation -->
          <div v-if="Object.keys(form.errors).length > 0"
            class="bg-red-50 border border-red-200 rounded p-4 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
              <li v-for="(err, key) in form.errors" :key="key">{{ err }}</li>
            </ul>
          </div>

          <FactureActions :loading="form.processing" @sauvegarder="sauvegarder" @generer="generer" />
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import { computed, reactive } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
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
  apercuNumero: { type: String, default: null },
});

const form = useForm({
  client_id:          null,
  type_facture:       'vente',
  mode_paiement:      'especes',
  type_facturation:   'B2C',
  depuis_recu:        false,
  numero_recu:        '',
  client_nom:         '',
  client_telephone:   '',
  client_email:       '',
  client_ncc:         '',
  message_commercial: '',
  pied_de_page:       '',
  remise_globale_pct: 0,
  taxes_sur_ttc:      [],
  articles:           [],
});

const totaux = computed(() => {
  const arts = form.articles.map(art => {
    const tva = tauxTvaParType(art.taux_tva_type);
    return { ...art, taux_tva_valeur: tva, ...calculerLigne({ ...art, taux_tva_valeur: tva }) };
  });
  return calculerTotaux(arts, form.remise_globale_pct, form.taxes_sur_ttc ?? []);
});

function recalculer() {
  // Les totaux sont réactifs via computed, rien à faire manuellement
}

function buildPayload() {
  return {
    ...form.data(),
    ...totaux.value,
    articles: form.articles.map((art, i) => {
      const tva = tauxTvaParType(art.taux_tva_type);
      return { ...art, taux_tva_valeur: tva, ordre: i + 1, ...calculerLigne({ ...art, taux_tva_valeur: tva }) };
    }),
  };
}

function sauvegarder() {
  form.transform(() => buildPayload()).post(route('factures.store'), {
    onSuccess: () => {},
  });
}

function generer() {
  // Sauvegarder d'abord, puis la génération se fait depuis Edit
  form.transform(() => buildPayload()).post(route('factures.store'), {
    onSuccess: (page) => {
      // Après sauvegarde, déclencher la génération
      const newId = page.props?.facture?.id;
      if (newId) {
        router.post(route('factures.generer', newId), {}, {
          onSuccess: () => {},
        });
      }
    },
  });
}
</script>
