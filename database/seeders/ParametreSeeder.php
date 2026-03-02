<?php

namespace Database\Seeders;

use App\Models\Parametre;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ParametreSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@fne.ci'],
            [
                'name'     => 'Administrateur FNE',
                'password' => Hash::make('password'),
            ]
        );

        Parametre::firstOrCreate(
            ['user_id' => $user->id],
            [
                'ncc'                  => '9500015F',
                'raison_sociale'       => 'FNE Entreprise SARL',
                'etablissement'        => 'FNE Entreprise SARL',
                'adresse'              => '13 BP 928 ABIDJAN 13',
                'telephone'            => '0708000000',
                'email'                => 'contact@fne-entreprise.ci',
                'rccm'                 => 'CI-ABJ-03-2024-B13-00001',
                'regime_imposition'    => 'TEE',
                'centre_impots'        => 'Recette principale d\'Abidjan Nord 2',
                'references_bancaires' => '',
                'nom_vendeur'          => 'ADMIN FNE',
                'nom_pdv'              => 'SIEGE',
                'compteur_facture'     => 0,
                'timbre_quittance'     => false,
                'pied_de_page'         => 'Merci pour votre confiance. Tout litige sera réglé amiablement.',
                'message_commercial'   => 'Nous vous remercions de votre fidélité.',
            ]
        );

        $this->command->info('Parametre créé pour ' . $user->email . ' (password: password)');
    }
}
