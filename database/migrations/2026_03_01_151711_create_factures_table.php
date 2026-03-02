<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();

            // Numéro de facture (null jusqu'à la génération)
            $table->string('numero_facture', 30)->nullable()->unique();

            // Section 1 — Type
            $table->enum('type_facture', ['vente', 'proforma', 'bordereau', 'avoir'])->default('vente');
            $table->enum('mode_paiement', ['carte_bancaire', 'cheque', 'especes', 'mobile_money', 'virement', 'a_terme'])->default('especes');
            $table->enum('type_facturation', ['B2B', 'B2C', 'B2F', 'B2G'])->default('B2C');
            $table->boolean('depuis_recu')->default(false);
            $table->string('numero_recu')->nullable();

            // Section 2 — Infos client dénormalisées (immuables après génération)
            $table->string('client_nom')->nullable();
            $table->string('client_telephone')->nullable();
            $table->string('client_email')->nullable();
            $table->string('client_ncc', 20)->nullable();
            $table->text('message_commercial')->nullable();
            $table->text('pied_de_page')->nullable();

            // Section 4 — Remise globale
            $table->decimal('remise_globale_pct', 5, 2)->default(0);

            // Section 5 — Taxes sur TTC (JSON: [{nom, taux}])
            $table->json('taxes_sur_ttc')->nullable();

            // Section 6 — Totaux calculés
            $table->decimal('total_ht', 15, 4)->default(0);
            $table->decimal('montant_remise', 15, 4)->default(0);
            $table->decimal('total_tva', 15, 4)->default(0);
            $table->decimal('total_autres_taxes', 15, 4)->default(0);
            $table->decimal('total_ttc', 15, 4)->default(0);
            $table->decimal('net_a_payer', 15, 4)->default(0);

            // Statut
            $table->enum('statut', ['brouillon', 'genere', 'annule'])->default('brouillon');

            // Référence pour les avoirs
            $table->foreignId('facture_originale_id')->nullable()->constrained('factures')->nullOnDelete();

            // QR Code (généré lors de la finalisation)
            $table->text('qr_code_data')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
