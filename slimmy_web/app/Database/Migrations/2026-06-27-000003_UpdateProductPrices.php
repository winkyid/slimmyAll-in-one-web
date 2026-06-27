<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateProductPrices extends Migration
{
    public function up()
    {
        $prices = [
            'jasa-fix-kodingan-debugging-web' => 150000,
            'hosting-server-pribadi-high-performance' => 50000,
            'source-code-website' => 250000,
            'jasa-install-ulang-windows' => 75000,
            'jasa-servis-ringan-hp-android' => 50000,
        ];

        $db = \Config\Database::connect();
        foreach ($prices as $slug => $price) {
            $db->table('products')->where('slug', $slug)->update([
                'price'        => $price,
                'service_type' => 'fixed',
            ]);
        }
    }

    public function down()
    {
    }
}
