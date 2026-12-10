<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_role_permissions extends CI_Migration
{
    public function up()
    {
        $this->load->dbforge();

        if (!$this->db->table_exists('role_permissions')) {
            $this->dbforge->add_field([
                'id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'auto_increment' => true,
                ],
                'role_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                ],
                'module' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                ],
            ]);
            $this->dbforge->add_key('id', true);
            $this->dbforge->add_key('role_id');
            $this->dbforge->create_table('role_permissions', true);
        }

        // unique index (role_id, module) - guard if already exists
        $indexExists = $this->db->query("SHOW INDEX FROM `role_permissions` WHERE Key_name = 'role_module_unique'")->num_rows() > 0;
        if (!$indexExists) {
            $this->db->query('CREATE UNIQUE INDEX role_module_unique ON role_permissions (role_id, module)');
        }

        // Ensure default roles exist
        $adminRole = $this->db->get_where('user_role', ['id' => 1])->row();
        if (!$adminRole) {
            $this->db->insert('user_role', ['id' => 1, 'role' => 'Administrator']);
        }
        $userRole = $this->db->get_where('user_role', ['id' => 2])->row();
        if (!$userRole) {
            $this->db->insert('user_role', ['id' => 2, 'role' => 'User']);
        }

        // Seed default permissions (idempotent)
        $modules = ['find', 'master', 'kkp', 'alokasi', 'rekap', 'penyusutan', 'kir', 'user_management'];
        $defaults = [
            1 => $modules, // Admin: all
            2 => ['find', 'master', 'kkp', 'alokasi', 'rekap', 'penyusutan', 'kir'], // User: all except user_management
        ];

        foreach ($defaults as $roleId => $mods) {
            foreach ($mods as $mod) {
                $exists = $this->db->get_where('role_permissions', ['role_id' => $roleId, 'module' => $mod])->row();
                if (!$exists) {
                    $this->db->insert('role_permissions', ['role_id' => $roleId, 'module' => $mod]);
                }
            }
        }
    }

    public function down()
    {
        $this->dbforge->drop_table('role_permissions', true);
    }
}
