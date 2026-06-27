<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategoryCatalogSeeder extends Seeder
{
    public function run()
    {
        helper('slimmy');

        $hubCount = $this->db->table('categories')->where('parent_id', null)->countAllResults(false);
        if ($hubCount === 0) {
            $this->seedFreshCatalog();

            return;
        }

        $gamingHub = $this->db->table('categories')->where('slug', 'gaming-hub')->get()->getRowArray();
        if ($gamingHub && $this->db->table('categories')->where('parent_id', $gamingHub['id'])->countAllResults(false) === 0) {
            $this->restructureExistingCatalog();
        }
    }

    protected function seedFreshCatalog(): void
    {
        $now = date('Y-m-d H:i:s');

        if ($this->db->table('settings')->countAllResults(false) === 0) {
            $this->db->table('settings')->insertBatch([
                ['key_name' => 'store_name', 'value' => 'Slimmy All In One'],
                ['key_name' => 'tagline', 'value' => 'Solusi Digital Terintegrasi, Satu Pintu.'],
                ['key_name' => 'description', 'value' => 'Slimmy All In One adalah platform penyedia layanan digital dan teknis yang dirancang untuk memenuhi kebutuhan harianmu.'],
                ['key_name' => 'contact_email', 'value' => 'contact@slimmy.store'],
                ['key_name' => 'whatsapp', 'value' => '6285248062410'],
                ['key_name' => 'address', 'value' => 'Palangka Raya, Kalimantan Tengah'],
                ['key_name' => 'social_media', 'value' => 'Telegram @slimmystore'],
                ['key_name' => 'terms_condition', 'value' => 'Semua transaksi bersifat final.'],
            ]);
        }

        $hubs = [
            ['name' => 'Web & App Development', 'slug' => 'web-app-development', 'description' => 'Layanan pengembangan web, aplikasi, dan infrastruktur.'],
            ['name' => 'Digital Assets & Tools', 'slug' => 'digital-assets-tools', 'description' => 'Source code, lisensi software, dan tools premium.'],
            ['name' => 'Gaming Hub', 'slug' => 'gaming-hub', 'description' => 'Top-up game dan jasa joki kompetitif.'],
            ['name' => 'Offline Services', 'slug' => 'offline-services', 'description' => 'Layanan teknis offline area Palangka Raya.'],
        ];

        foreach ($hubs as $hub) {
            $this->db->table('categories')->insert(array_merge($hub, [
                'parent_id'  => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }

        $webId     = $this->db->table('categories')->where('slug', 'web-app-development')->get()->getRow('id');
        $digitalId = $this->db->table('categories')->where('slug', 'digital-assets-tools')->get()->getRow('id');
        $gamingId  = $this->db->table('categories')->where('slug', 'gaming-hub')->get()->getRow('id');
        $offlineId = $this->db->table('categories')->where('slug', 'offline-services')->get()->getRow('id');

        $groups = [
            [$webId, 'Development Services', 'web-dev-services', 'Pembuatan dan perbaikan aplikasi.'],
            [$webId, 'Infrastructure', 'web-infra', 'Hosting dan server.'],
            [$digitalId, 'Software & Keys', 'software-keys', 'Lisensi dan tools Android.'],
            [$digitalId, 'Source Code', 'source-code', 'Template dan source code siap pakai.'],
            [$gamingId, 'Top-Up Game', 'top-up-game', 'Isi ulang diamond/UC berbagai game.'],
            [$gamingId, 'Joki Game', 'joki-game', 'Jasa joki rank aman & cepat.'],
            [$offlineId, 'Komputer & Laptop', 'offline-computer', 'Servis PC dan laptop.'],
            [$offlineId, 'Smartphone', 'offline-smartphone', 'Servis HP Android.'],
        ];

        $groupIds = [];
        foreach ($groups as [$parentId, $name, $slug, $desc]) {
            $this->db->table('categories')->insert([
                'parent_id'   => $parentId,
                'name'        => $name,
                'slug'        => $slug,
                'description' => $desc,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
            $groupIds[$slug] = $this->db->insertID();
        }

        $leaves = [
            [$groupIds['web-dev-services'], 'Website & CMS', 'web-website-cms', 'Pembuatan website custom atau CMS.', [
                ['Jasa Pembuatan Website (Custom/CMS)', 'Website custom sesuai kebutuhan bisnis.', 0, 'custom_request'],
                ['Jasa Build APK Android', 'Aplikasi Android custom / cross-platform.', 0, 'custom_request'],
                ['Jasa Fix Kodingan / Debugging Web', 'Perbaikan bug dan optimasi kode.', 150000, 'fixed'],
                ['Joki Tugas Pemrograman Web', 'Bantuan pengerjaan tugas pemrograman.', 0, 'custom_request'],
            ]],
            [$groupIds['web-infra'], 'Hosting & Server', 'web-hosting', 'Infrastruktur server pribadi.', [
                ['Hosting Server Pribadi (High Performance)', 'Server fisik performa tinggi.', 50000, 'fixed'],
            ]],
            [$groupIds['software-keys'], 'Android Tools', 'digital-android-tools', 'Key software dan tools oprek.', [
                ['Key Software (Android Multi-Tool / Flasher)', 'Lisensi key software profesional.', 0, 'custom_request'],
                ['Android Tweaking Tools (Premium)', 'Tools oprek Android premium.', 0, 'custom_request'],
            ]],
            [$groupIds['source-code'], 'Web Templates', 'digital-web-templates', 'Source code siap deploy.', [
                ['Source Code Website', 'Source code dengan dokumentasi lengkap.', 250000, 'fixed'],
            ]],
            [$groupIds['top-up-game'], 'Mobile Legends', 'topup-mlbb', 'Top-up diamond MLBB.', [
                ['Top-Up MLBB Diamonds', 'Diamond Mobile Legends proses cepat.', 0, 'custom_request'],
            ]],
            [$groupIds['top-up-game'], 'Free Fire', 'topup-freefire', 'Top-up diamond Free Fire.', [
                ['Top-Up Free Fire Diamonds', 'Diamond Free Fire proses cepat.', 0, 'custom_request'],
            ]],
            [$groupIds['top-up-game'], 'PUBG Mobile', 'topup-pubg', 'Top-up UC PUBG Mobile.', [
                ['Top-Up PUBG Mobile UC', 'UC PUBG Mobile proses cepat.', 0, 'custom_request'],
            ]],
            [$groupIds['joki-game'], 'Mobile Legends', 'joki-mlbb', 'Joki rank MLBB.', [
                ['Joki MLBB Rank (Safe & Fast)', 'Joki rank MLBB dengan keamanan akun.', 0, 'custom_request'],
            ]],
            [$groupIds['joki-game'], 'Free Fire', 'joki-freefire', 'Joki rank Free Fire.', [
                ['Joki Free Fire Rank (Safe & Fast)', 'Joki rank Free Fire aman & cepat.', 0, 'custom_request'],
            ]],
            [$groupIds['offline-computer'], 'Windows Service', 'offline-windows', 'Install ulang Windows.', [
                ['Jasa Install Ulang Windows', 'Install ulang Windows area Palangka Raya.', 75000, 'fixed'],
            ]],
            [$groupIds['offline-smartphone'], 'Android Repair', 'offline-android-repair', 'Servis ringan HP Android.', [
                ['Jasa Servis Ringan HP Android', 'Perbaikan ringan HP Android lokal.', 50000, 'fixed'],
            ]],
        ];

        foreach ($leaves as [$groupId, $name, $slug, $desc, $products]) {
            $this->db->table('categories')->insert([
                'parent_id'   => $groupId,
                'name'        => $name,
                'slug'        => $slug,
                'description' => $desc,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
            $leafId = $this->db->insertID();

            foreach ($products as [$pName, $pDesc, $price, $type]) {
                $this->db->table('products')->insert([
                    'category_id'  => $leafId,
                    'name'         => $pName,
                    'slug'         => generate_unique_slug($pName, 'products'),
                    'description'  => $pDesc,
                    'price'        => $price,
                    'service_type' => $type,
                    'status'       => 'active',
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
            }
        }

        if ($this->db->table('users')->where('role', 'admin')->countAllResults(false) === 0) {
            $this->db->table('users')->insert([
                's_account_prefix' => 'admin',
                'email'            => 'admin@scount.com',
                'password'         => password_hash('admin123', PASSWORD_DEFAULT),
                'role'             => 'admin',
                'is_verified'      => 1,
                'created_at'       => $now,
            ]);
        }
    }

    protected function restructureExistingCatalog(): void
    {
        $this->db->query('SET FOREIGN_KEY_CHECKS=0');
        $this->db->table('orders')->truncate();
        $this->db->table('cart_items')->truncate();
        $this->db->table('products')->truncate();
        $this->db->table('categories')->truncate();
        $this->db->query('SET FOREIGN_KEY_CHECKS=1');

        $this->seedFreshCatalog();
    }
}
