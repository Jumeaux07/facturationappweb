<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Parametre extends Model
{
    protected $fillable = [
        'user_id',
        'ncc',
        'raison_sociale',
        'adresse',
        'telephone',
        'email',
        'logo_path',
        'compteur_facture',
        'timbre_quittance',
        'pied_de_page',
        'message_commercial',
        'rccm',
        'regime_imposition',
        'centre_impots',
        'references_bancaires',
        'etablissement',
        'nom_vendeur',
        'nom_pdv',
    ];

    protected $casts = [
        'timbre_quittance' => 'boolean',
        'compteur_facture' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
