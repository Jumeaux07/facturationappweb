<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parametres', function (Blueprint $table) {
            $table->string('rccm')->nullable()->after('email');
            $table->string('regime_imposition', 20)->nullable()->default('TEE')->after('rccm');
            $table->string('centre_impots')->nullable()->after('regime_imposition');
            $table->text('references_bancaires')->nullable()->after('centre_impots');
            $table->string('etablissement')->nullable()->after('references_bancaires');
            $table->string('nom_vendeur')->nullable()->after('etablissement');
            $table->string('nom_pdv')->nullable()->after('nom_vendeur');
        });
    }

    public function down(): void
    {
        Schema::table('parametres', function (Blueprint $table) {
            $table->dropColumn([
                'rccm', 'regime_imposition', 'centre_impots',
                'references_bancaires', 'etablissement', 'nom_vendeur', 'nom_pdv',
            ]);
        });
    }
};
