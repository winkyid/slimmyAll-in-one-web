<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlignPrdSchema extends Migration
{
    public function up()
    {
        helper(['text', 'slimmy']);
        $db = \Config\Database::connect();

        if (! $this->db->fieldExists('slug', 'categories')) {
            $this->forge->addColumn('categories', [
                'parent_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'id',
                ],
                'slug' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '150',
                    'null'       => true,
                    'after'      => 'name',
                ],
            ]);

            $categories = $db->table('categories')->get()->getResultArray();
            foreach ($categories as $cat) {
                $db->table('categories')->where('id', $cat['id'])->update([
                    'slug' => generate_unique_slug($cat['name'], 'categories', (int) $cat['id']),
                ]);
            }

            $this->forge->modifyColumn('categories', [
                'slug' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '150',
                    'null'       => false,
                    'unique'     => true,
                ],
            ]);
        }

        if ($this->db->tableExists('services') && $db->table('products')->countAllResults(false) === 0) {
            $services = $db->table('services')->get()->getResultArray();
            foreach ($services as $service) {
                $db->table('products')->insert([
                    'category_id'  => $service['category_id'],
                    'name'         => $service['name'],
                    'slug'         => generate_unique_slug($service['name'], 'products'),
                    'description'  => $service['description'],
                    'price'        => 0,
                    'service_type' => 'custom_request',
                    'status'       => 'active',
                    'created_at'   => $service['created_at'],
                    'updated_at'   => $service['updated_at'],
                ]);
            }
            $this->forge->dropTable('services', true);
        }

        if ($this->db->fieldExists('username', 'users')) {
            $this->forge->modifyColumn('users', [
                'username' => [
                    'name'       => 's_account_prefix',
                    'type'       => 'VARCHAR',
                    'constraint' => '100',
                ],
                'password_hash' => [
                    'name'       => 'password',
                    'type'       => 'VARCHAR',
                    'constraint' => '255',
                ],
            ]);

            $users = $db->table('users')->get()->getResultArray();
            foreach ($users as $user) {
                $email = str_replace('@s-count.com', '@scount.com', $user['email']);
                $prefix = str_replace('@scount.com', '', $email);
                $db->table('users')->where('id', $user['id'])->update([
                    'email'            => $email,
                    's_account_prefix' => $prefix,
                ]);
            }
        }

        if ($db->table('users')->where('role', 'admin')->countAllResults(false) === 0) {
            $db->table('users')->insert([
                's_account_prefix' => 'admin',
                'email'            => 'admin@scount.com',
                'password'         => password_hash('admin123', PASSWORD_DEFAULT),
                'role'             => 'admin',
                'is_verified'      => 1,
                'created_at'       => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function down()
    {
        // Non-destructive rollback not supported for schema alignment.
    }
}
