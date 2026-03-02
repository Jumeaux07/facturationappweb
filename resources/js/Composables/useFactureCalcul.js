/**
 * Miroir JS des calculs FactureCalculService.php
 * Toutes les valeurs sont traitées comme des nombres flottants (suffisant côté UI).
 */

export const TVA_TYPES = {
  tva_exo_export:       { label: 'TVA Exo Export (0%)',          taux: 0 },
  tva_exoneree_legale:  { label: 'TVA Exonérée Légale (0%)',     taux: 0 },
  tva_reduite:          { label: 'TVA Réduite (9%)',             taux: 9 },
  tva_normale:          { label: 'TVA Normale (18%)',            taux: 18 },
  tva_exoneree_conv:    { label: 'TVA Exonérée Conv. (0%)',      taux: 0 },
};

export function tauxTvaParType(type) {
  return TVA_TYPES[type]?.taux ?? 0;
}

/**
 * Calcule les sous-totaux d'une ligne article.
 * @param {Object} art
 * @returns {{ total_hors_tva, montant_tva, montant_autres_taxes }}
 */
export function calculerLigne(art) {
  const q    = parseFloat(art.quantite)            || 0;
  const pu   = parseFloat(art.prix_unitaire_ht)    || 0;
  const rem  = parseFloat(art.remise_article_pct)  || 0;
  const tva  = parseFloat(art.taux_tva_valeur)     || 0;
  const taxes = art.autres_taxes ?? [];

  const totalHorsTva    = q * pu * (1 - rem / 100);
  const montantTva      = totalHorsTva * (tva / 100);
  let montantAutresTaxes = 0;

  for (const t of taxes) {
    montantAutresTaxes += totalHorsTva * ((parseFloat(t.taux) || 0) / 100);
  }

  return {
    total_hors_tva:       round4(totalHorsTva),
    montant_tva:          round4(montantTva),
    montant_autres_taxes: round4(montantAutresTaxes),
  };
}

/**
 * Calcule les totaux globaux de la facture.
 * @param {Array}  articles         - Chaque article doit avoir total_hors_tva et montant_tva
 * @param {number} remiseGlobalePct
 * @param {Array}  taxesSurTtc      - [{ nom, taux }]
 */
export function calculerTotaux(articles, remiseGlobalePct = 0, taxesSurTtc = []) {
  const rem = parseFloat(remiseGlobalePct) || 0;

  let totalHt    = 0;
  let sommeTva   = 0;

  for (const art of articles) {
    totalHt  += parseFloat(art.total_hors_tva) || 0;
    sommeTva += parseFloat(art.montant_tva)    || 0;
  }

  const montantRemise = totalHt * (rem / 100);
  const totalHtApres  = totalHt - montantRemise;
  const totalTva      = sommeTva * (1 - rem / 100);
  const totalTtc      = totalHtApres + totalTva;

  let totalAutresTaxes = 0;
  for (const t of taxesSurTtc) {
    totalAutresTaxes += totalTtc * ((parseFloat(t.taux) || 0) / 100);
  }

  const netAPayer = totalTtc + totalAutresTaxes;

  return {
    total_ht:           round4(totalHt),
    montant_remise:     round4(montantRemise),
    total_tva:          round4(totalTva),
    total_autres_taxes: round4(totalAutresTaxes),
    total_ttc:          round4(totalTtc),
    net_a_payer:        round4(netAPayer),
  };
}

function round4(n) {
  return Math.round(n * 10000) / 10000;
}

export function formatMontant(val) {
  const n = parseFloat(val) || 0;
  return n.toLocaleString('fr-FR', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
}
