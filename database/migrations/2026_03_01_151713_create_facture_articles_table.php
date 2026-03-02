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
        Schema::create('facture_articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facture_id')->constrained('factures')->onDelete('cascade');
            $table->unsignedSmallInteger('ordre')->default(0);

            $table->string('reference')->nullable();
            $table->string('designation');
            $table->string('unite')->nullable();
            $table->decimal('quantite', 12, 4);
            $table->decimal('prix_unitaire_ht', 15, 4);
            $table->decimal('remise_article_pct', 5, 2)->default(0);

            $table->enum('taux_tva_type', [
                'tva_exo_export',
                'tva_exoneree_legale',
                'tva_reduite',
                'tva_normale',
                'tva_exoneree_conv',
            ])->default('tva_normale');
            $table->decimal('taux_tva_valeur', 5, 2)->default(18.00);

            // Autres taxes par ligne [{nom, taux}]
            $table->json('autres_taxes')->nullable();

            // Totaux calculés par ligne
            $table->decimal('total_hors_tva', 15, 4)->default(0);
            $table->decimal('montant_tva', 15, 4)->default(0);
            $table->decimal('montant_autres_taxes', 15, 4)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facture_articles');
    }
};
