<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FactureArticle extends Model
{
    protected $fillable = [
        'facture_id',
        'ordre',
        'reference',
        'designation',
        'unite',
        'quantite',
        'prix_unitaire_ht',
        'remise_article_pct',
        'taux_tva_type',
        'taux_tva_valeur',
        'autres_taxes',
        'total_hors_tva',
        'montant_tva',
        'montant_autres_taxes',
    ];

    protected $casts = [
        'quantite'            => 'decimal:4',
        'prix_unitaire_ht'    => 'decimal:4',
        'remise_article_pct'  => 'decimal:2',
        'taux_tva_valeur'     => 'decimal:2',
        'autres_taxes'        => 'array',
        'total_hors_tva'      => 'decimal:4',
        'montant_tva'         => 'decimal:4',
        'montant_autres_taxes' => 'decimal:4',
    ];

    public function facture(): BelongsTo
    {
        return $this->belongsTo(Facture::class);
    }
}
