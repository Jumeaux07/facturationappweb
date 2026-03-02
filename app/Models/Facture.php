<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Facture extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'client_id',
        'numero_facture',
        'type_facture',
        'mode_paiement',
        'type_facturation',
        'depuis_recu',
        'numero_recu',
        'client_nom',
        'client_telephone',
        'client_email',
        'client_ncc',
        'message_commercial',
        'pied_de_page',
        'remise_globale_pct',
        'taxes_sur_ttc',
        'total_ht',
        'montant_remise',
        'total_tva',
        'total_autres_taxes',
        'total_ttc',
        'net_a_payer',
        'statut',
        'facture_originale_id',
        'qr_code_data',
    ];

    protected $casts = [
        'depuis_recu'        => 'boolean',
        'remise_globale_pct' => 'decimal:2',
        'taxes_sur_ttc'      => 'array',
        'total_ht'           => 'decimal:4',
        'montant_remise'     => 'decimal:4',
        'total_tva'          => 'decimal:4',
        'total_autres_taxes' => 'decimal:4',
        'total_ttc'          => 'decimal:4',
        'net_a_payer'        => 'decimal:4',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(FactureArticle::class)->orderBy('ordre');
    }

    public function factureOriginale(): BelongsTo
    {
        return $this->belongsTo(Facture::class, 'facture_originale_id');
    }

    public function avoirs(): HasMany
    {
        return $this->hasMany(Facture::class, 'facture_originale_id');
    }

    public function estBrouillon(): bool
    {
        return $this->statut === 'brouillon';
    }

    public function estGenere(): bool
    {
        return $this->statut === 'genere';
    }
}
