<template>
  <AppLayout :title="`Facture ${facture.numero_facture ?? 'brouillon'}`">

    <!-- Barre d'actions (masquée à l'impression) -->
    <div class="no-print max-w-5xl mx-auto mb-4 flex items-center gap-3">
      <Link :href="route('factures.index')" class="text-sm text-gray-500 hover:text-gray-700">
        ← Retour à la liste
      </Link>
      <div class="flex-1" />
      <span :class="badgeClass(facture.statut)" class="text-xs px-3 py-1 rounded-full font-semibold">
        {{ facture.statut }}
      </span>
      <Link v-if="facture.statut === 'brouillon'" :href="route('factures.edit', facture.id)"
        class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded text-sm">
        Modifier
      </Link>
      <button v-if="facture.statut === 'brouillon'" @click="generer"
        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm">
        Générer
      </button>
      <button v-if="facture.statut === 'genere'" @click="creerAvoir"
        class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded text-sm">
        Créer un avoir
      </button>
      <button v-if="facture.statut !== 'annule'" @click="annuler"
        class="border border-red-400 text-red-500 hover:bg-red-50 px-4 py-2 rounded text-sm">
        Annuler
      </button>
      <a :href="route('factures.pdf', facture.id)" target="_blank"
        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm font-medium">
        Aperçu PDF
      </a>
      <button @click="imprimer"
        class="border border-gray-300 text-gray-600 hover:bg-gray-50 px-4 py-2 rounded text-sm">
        🖨 Imprimer
      </button>
    </div>

    <!-- ══════════════════════════ DOCUMENT FACTURE ══════════════════════════ -->
    <div id="facture-print" class="max-w-5xl mx-auto bg-white border border-gray-300 p-8 print:p-6 print:border-0 print:max-w-none">

      <!-- ── LIGNE 1 : infos entreprise (gauche) + logo + titre + QR (droite) ── -->
      <div class="flex gap-6 mb-4">

        <!-- Bloc entreprise — encadré -->
        <div class="border border-gray-400 rounded p-3 w-64 flex-shrink-0 text-sm leading-snug">
          <p class="font-bold text-base">{{ p?.raison_sociale ?? '—' }}</p>
          <p>NCC : <span class="font-semibold">{{ p?.ncc }}</span></p>
          <p v-if="p?.regime_imposition">Régime d'imposition : {{ p.regime_imposition }}</p>
          <p v-if="p?.centre_impots">Centre des impôts : {{ p.centre_impots }}</p>
        </div>

        <!-- Droite : logo + titre + QR -->
        <div class="flex-1 flex flex-col">
          <!-- Logo entreprise -->
          <div class="flex justify-end mb-2">
            <img v-if="p?.logo_path" :src="`/storage/${p.logo_path}`" alt="Logo" class="h-16 object-contain" />
            <div v-else class="h-16 w-24 bg-gray-100 border border-gray-300 rounded flex items-center justify-center text-xs text-gray-400">
              LOGO
            </div>
          </div>

          <!-- Titre facture -->
          <p class="text-center font-semibold text-base mb-3">
            {{ typeFrancais(facture.type_facture) }}
            <span v-if="facture.numero_facture" class="font-bold">
              N° {{ facture.numero_facture }}
            </span>
          </p>

          <!-- QR code + badge FNE -->
          <div class="flex items-center gap-6">
            <img v-if="facture.qr_code_data" :src="facture.qr_code_data" alt="QR FNE" class="w-24 h-24" />
            <div v-else class="w-24 h-24 bg-gray-100 border border-dashed border-gray-400 flex items-center justify-center text-xs text-gray-400">
              QR Code
            </div>
            <!-- Badge FNE -->
            <img src="/images/onlylogofne.png" alt="FNE" class="w-20 h-20 object-contain">
          </div>
        </div>
      </div>

      <!-- ── LIGNE 2 : détails entreprise (gauche) + client (droite) ── -->
      <div class="flex gap-6 mb-5 text-sm">

        <!-- Détails entreprise -->
        <div class="w-64 flex-shrink-0 space-y-0.5 leading-snug">
          <p v-if="p?.rccm"><span class="font-medium">RCCM :</span> {{ p.rccm }}</p>
          <p v-if="p?.references_bancaires"><span class="font-medium">Références bancaires :</span></p>
          <p v-if="p?.etablissement"><span class="font-medium">Établissement :</span> {{ p.etablissement }}</p>
          <p v-if="p?.adresse"><span class="font-medium">Adresse :</span> {{ p.adresse }}</p>
          <p v-if="p?.telephone"><span class="font-medium">N° Tel :</span> {{ p.telephone }}</p>
          <p v-if="p?.email"><span class="font-medium">Mail :</span> {{ p.email }}</p>
          <p v-if="p?.nom_vendeur"><span class="font-medium">Nom du vendeur :</span> {{ p.nom_vendeur }}</p>
          <p v-if="p?.nom_pdv"><span class="font-medium">Nom de PDV :</span> {{ p.nom_pdv }}</p>
          <p><span class="font-medium">Date et heure :</span> {{ formatDateHeure(facture.created_at) }}</p>
          <p><span class="font-medium">Mode de paiement :</span> {{ formatModePaiement(facture.mode_paiement) }}</p>
        </div>

        <!-- Bloc client -->
        <div class="flex-1 text-sm leading-snug">
          <p class="font-bold mb-1">Client</p>
          <p><span class="font-medium">Nom :</span> {{ facture.client_nom ?? '' }}</p>
          <p><span class="font-medium">Adresse :</span> {{ facture.client_telephone ?? '' }}</p>
          <p><span class="font-medium">NCC :</span> {{ facture.client_ncc ?? '' }}</p>
        </div>
      </div>

      <!-- ── TABLEAU DES ARTICLES ── -->
      <table class="w-full text-xs border-collapse mb-0">
        <thead>
          <tr class="bg-gray-100 border border-gray-400">
            <th class="border border-gray-400 px-2 py-1.5 text-left font-semibold">Réf</th>
            <th class="border border-gray-400 px-2 py-1.5 text-left font-semibold">Désignation</th>
            <th class="border border-gray-400 px-2 py-1.5 text-right font-semibold">P.U HT</th>
            <th class="border border-gray-400 px-2 py-1.5 text-right font-semibold">Qté</th>
            <th class="border border-gray-400 px-2 py-1.5 text-center font-semibold">Unité</th>
            <th class="border border-gray-400 px-2 py-1.5 text-center font-semibold">Taxes (%)</th>
            <th class="border border-gray-400 px-2 py-1.5 text-right font-semibold">Rem. (%)</th>
            <th class="border border-gray-400 px-2 py-1.5 text-right font-semibold">Montant HT</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="art in facture.articles" :key="art.id" class="border border-gray-300">
            <td class="border border-gray-300 px-2 py-1">{{ art.reference }}</td>
            <td class="border border-gray-300 px-2 py-1">{{ art.designation }}</td>
            <td class="border border-gray-300 px-2 py-1 text-right">{{ fmtNum(art.prix_unitaire_ht) }}</td>
            <td class="border border-gray-300 px-2 py-1 text-right">{{ fmtQte(art.quantite) }}</td>
            <td class="border border-gray-300 px-2 py-1 text-center">{{ art.unite }}</td>
            <td class="border border-gray-300 px-2 py-1 text-center">{{ abrevTva(art.taux_tva_type, art.taux_tva_valeur) }}</td>
            <td class="border border-gray-300 px-2 py-1 text-right">{{ art.remise_article_pct ?? 0 }}</td>
            <td class="border border-gray-300 px-2 py-1 text-right font-medium">{{ fmtNum(art.total_hors_tva) }}</td>
          </tr>
        </tbody>

        <!-- Totaux dans le tableau -->
        <tfoot>
          <tr>
            <td colspan="6" class="border-0 p-0"></td>
            <td colspan="1" class="border border-gray-400 px-2 py-1 text-right font-semibold bg-gray-50 text-xs">TOTAL HT</td>
            <td class="border border-gray-400 px-2 py-1 text-right font-semibold text-xs">{{ fmtNum(facture.total_ht) }}</td>
          </tr>
          <tr>
            <td colspan="6" class="border-0 p-0"></td>
            <td class="border border-gray-400 px-2 py-1 text-right bg-gray-50 text-xs">TVA</td>
            <td class="border border-gray-400 px-2 py-1 text-right text-xs">{{ fmtNum(facture.total_tva) }}</td>
          </tr>
          <tr>
            <td colspan="6" class="border-0 p-0"></td>
            <td class="border border-gray-400 px-2 py-1 text-right font-semibold bg-gray-50 text-xs">TOTAL TTC</td>
            <td class="border border-gray-400 px-2 py-1 text-right font-semibold text-xs">{{ fmtNum(facture.total_ttc) }}</td>
          </tr>
          <tr>
            <td colspan="6" class="border-0 p-0"></td>
            <td class="border border-gray-400 px-2 py-1 text-right bg-gray-50 text-xs">AUTRES TAXES</td>
            <td class="border border-gray-400 px-2 py-1 text-right text-xs">{{ fmtNum(facture.total_autres_taxes) }}</td>
          </tr>
          <tr>
            <td colspan="6" class="border-0 p-0"></td>
            <td class="border border-gray-400 px-2 py-1.5 text-right font-bold bg-gray-100 text-xs">TOTAL A PAYER</td>
            <td class="border border-gray-400 px-2 py-1.5 text-right font-bold text-xs">{{ fmtNum(facture.net_a_payer) }}</td>
          </tr>
        </tfoot>
      </table>

      <!-- ── RÉSUMÉ DE LA FACTURE ── -->
      <div class="mt-5">
        <p class="font-bold text-sm mb-1">RESUME DE LA FACTURE</p>
        <table class="w-full text-xs border-collapse">
          <thead>
            <tr class="bg-gray-100 border border-gray-400">
              <th class="border border-gray-400 px-3 py-1.5 text-left font-semibold">CATEGORIE</th>
              <th class="border border-gray-400 px-3 py-1.5 text-right font-semibold">SOUS-TOTAL</th>
              <th class="border border-gray-400 px-3 py-1.5 text-right font-semibold">TAUX (%)</th>
              <th class="border border-gray-400 px-3 py-1.5 text-right font-semibold">TOTAL TAXES</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="ligne in resumeTva" :key="ligne.type" class="border border-gray-300">
              <td class="border border-gray-300 px-3 py-1">{{ ligne.categorie }}</td>
              <td class="border border-gray-300 px-3 py-1 text-right">{{ fmtNum(ligne.sousTotal) }}</td>
              <td class="border border-gray-300 px-3 py-1 text-right">{{ ligne.taux }}%</td>
              <td class="border border-gray-300 px-3 py-1 text-right">{{ fmtNum(ligne.totalTaxes) }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- ── Message commercial ── -->
      <div v-if="facture.message_commercial || facture.pied_de_page" class="mt-5 pt-3 border-t border-gray-300 text-xs text-gray-600 space-y-1">
        <p v-if="facture.message_commercial">{{ facture.message_commercial }}</p>
        <p v-if="facture.pied_de_page" class="text-gray-400">{{ facture.pied_de_page }}</p>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
  facture: { type: Object, required: true },
});

const page = usePage();
const p = computed(() => page.props.parametre);

// ── Formatage ──────────────────────────────────────────────────────────────

function fmtNum(val) {
  const n = parseFloat(val) || 0;
  return n.toLocaleString('fr-FR', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
}

function fmtQte(val) {
  const n = parseFloat(val) || 0;
  return n % 1 === 0 ? n.toString() : n.toLocaleString('fr-FR');
}

function formatDateHeure(dateStr) {
  if (!dateStr) return '';
  const d = new Date(dateStr);
  return d.toLocaleDateString('fr-FR') + ' ' + d.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
}

function formatModePaiement(mode) {
  return {
    especes:       'Espèces',
    carte_bancaire:'Carte bancaire',
    cheque:        'Chèque',
    mobile_money:  'Mobile Money',
    virement:      'Virement',
    a_terme:       'À terme',
  }[mode] ?? mode;
}

function typeFrancais(type) {
  return {
    vente:     'Facture de vente',
    proforma:  'Facture Proforma',
    bordereau: "Bordereau d'Achat",
    avoir:     "Facture d'Avoir",
  }[type] ?? type;
}

// Abréviation TVA affichée dans la colonne Taxes (%)
function abrevTva(type, valeur) {
  const taux = parseFloat(valeur) || 0;
  const labels = {
    tva_exo_export:      'TVAexp',
    tva_exoneree_legale: 'TVAD',
    tva_reduite:         'TVAr',
    tva_normale:         'TVA',
    tva_exoneree_conv:   'TVAconv',
  };
  return `${labels[type] ?? 'TVA'} (${taux})`;
}

// ── Résumé TVA (groupé par type) ─────────────────────────────────────────

const CATEGORIES_TVA = {
  tva_exo_export:      (taux) => `TVA exo. export - Exonéré Export ${fmt2(taux)}% - A`,
  tva_normale:         (taux) => `TVA normale ${fmt2(taux)}% - B`,
  tva_reduite:         (taux) => `TVA réduite ${fmt2(taux)}% - C`,
  tva_exoneree_legale: (taux) => `TVA exo.lég - Pas de TVA sur HT ${fmt2(taux)}% - D`,
  tva_exoneree_conv:   (taux) => `TVA exo. conv - Pas de TVA sur HT ${fmt2(taux)}% - E`,
};

function fmt2(n) {
  return parseFloat(n).toFixed(2).replace('.', ',');
}

const resumeTva = computed(() => {
  const groupes = {};
  for (const art of props.facture.articles ?? []) {
    const type = art.taux_tva_type;
    if (!groupes[type]) {
      groupes[type] = {
        type,
        taux:       parseFloat(art.taux_tva_valeur) || 0,
        sousTotal:  0,
        totalTaxes: 0,
      };
    }
    groupes[type].sousTotal  += parseFloat(art.total_hors_tva) || 0;
    groupes[type].totalTaxes += parseFloat(art.montant_tva)    || 0;
  }
  return Object.values(groupes).map(g => ({
    ...g,
    categorie: CATEGORIES_TVA[g.type]?.(g.taux) ?? g.type,
  }));
});

// ── Badge statut ────────────────────────────────────────────────────────────

function badgeClass(statut) {
  return {
    brouillon: 'bg-yellow-100 text-yellow-700 border border-yellow-300',
    genere:    'bg-green-100 text-green-700 border border-green-300',
    annule:    'bg-red-100 text-red-600 border border-red-300',
  }[statut] ?? 'bg-gray-100 text-gray-600';
}

// ── Actions ─────────────────────────────────────────────────────────────────

function generer() {
  if (confirm('Générer la facture ? Le numéro sera attribué définitivement.')) {
    router.post(route('factures.generer', props.facture.id));
  }
}
function creerAvoir() {
  if (confirm('Créer un avoir basé sur cette facture ?')) {
    router.post(route('factures.avoir', props.facture.id));
  }
}
function annuler() {
  if (confirm('Annuler cette facture ?')) {
    router.post(route('factures.annuler', props.facture.id));
  }
}
function imprimer() {
  window.print();
}
</script>

<style>
@media print {
  .no-print { display: none !important; }
  nav { display: none !important; }
  body { background: white !important; }
  #facture-print {
    border: none !important;
    box-shadow: none !important;
    max-width: 100% !important;
    margin: 0 !important;
  }
}
</style>
