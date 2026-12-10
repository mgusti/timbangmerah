<?php

defined('BASEPATH') or exit('No direct script access allowed');

class mUser extends CI_Model
{
    public function getAllUsers()
    {
        $this->db->select('u.id, u.nama_depan, u.nama_belakang, u.email, u.role_id, u.is_active, u.date_created, r.role');
        $this->db->from('user as u');
        $this->db->join('user_role as r', 'r.id = u.role_id', 'left');
        $this->db->order_by('u.id', 'DESC');
        return $this->db->get()->result();
    }

    public function getRoles()
    {
        return $this->db->order_by('id', 'ASC')->get('user_role')->result();
    }

    public function getRoleById($id)
    {
        return $this->db->get_where('user_role', ['id' => (int) $id])->row();
    }

    public function insertRole($data)
    {
        $this->db->insert('user_role', $data);
        return $this->db->affected_rows();
    }

    public function updateRole($where, $data)
    {
        $this->db->update('user_role', $data, $where);
        return $this->db->affected_rows();
    }

    public function deleteRole($id)
    {
        $this->db->delete('user_role', ['id' => (int) $id]);
        return $this->db->affected_rows();
    }

    public function countUsersByRole($roleId)
    {
        return (int) $this->db->where('role_id', (int) $roleId)->count_all_results('user');
    }

    public function getPermissionsByRole($roleId)
    {
        $rows = $this->db->select('module')
            ->from('role_permissions')
            ->where('role_id', (int) $roleId)
            ->get()->result_array();
        $modules = [];
        foreach ($rows as $r) {
            $modules[] = $r['module'];
        }
        return $modules;
    }

    public function saveRolePermissions($roleId, $modules)
    {
        $roleId = (int) $roleId;
        $this->db->trans_start();
        $this->db->delete('role_permissions', ['role_id' => $roleId]);
        $allowed = array_keys(permission_modules());
        foreach ($modules as $mod) {
            $mod = trim((string) $mod);
            if ($mod !== '' && in_array($mod, $allowed, true)) {
                $this->db->insert('role_permissions', [
                    'role_id' => $roleId,
                    'module' => $mod,
                ]);
            }
        }
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function getById($id)
    {
        return $this->db->get_where('user', ['id' => $id])->row();
    }

    public function getByEmail($email)
    {
        return $this->db->get_where('user', ['email' => $email])->row();
    }

    public function insert($data)
    {
        $this->db->insert('user', $data);
        return $this->db->affected_rows();
    }

    public function update($where, $data)
    {
        $this->db->update('user', $data, $where);
        return $this->db->affected_rows();
    }
}
