<?php

namespace App\Database\Migrations;

use App\Database\Seeds\CategoryCatalogSeeder;
use CodeIgniter\Database\Migration;

class RestructureThreeLevelCategories extends Migration
{
    public function up()
    {
        $seeder = \Config\Database::seeder();
        $seeder->call('CategoryCatalogSeeder');
    }

    public function down()
    {
        // Irreversible — catalog structure is data-dependent.
    }
}
