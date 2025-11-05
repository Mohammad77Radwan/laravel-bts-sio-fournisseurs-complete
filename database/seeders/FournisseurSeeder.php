<?php

namespace Database\Seeders;

use App\Models\Fournisseur;
use Illuminate\Database\Seeder;

class FournisseurSeeder extends Seeder
{
    public function run(): void
    {
        Fournisseur::truncate();

        $data = [
            ['raison_sociale' => 'Alpha Industries', 'siret' => '12345678901234', 'ville' => 'Paris', 'email_contact' => 'contact@alpha.fr', 'actif' => true],
            ['raison_sociale' => 'Beta Commerce',     'siret' => '43210987654321', 'ville' => 'Lyon',  'email_contact' => 'info@beta.com',  'actif' => true],
            ['raison_sociale' => 'Gamma Services',     'siret' => '99887766554433', 'ville' => 'Lille', 'email_contact' => 'hello@gamma.fr', 'actif' => false],
        ];

        foreach ($data as $row) {
            Fournisseur::create($row);
        }
    }
}