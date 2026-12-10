<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('permission_modules')) {
    /**
     * Master list of permissionable modules/menus.
     * key => label
     */
    function permission_modules()
    {
        return [
            'find' => 'Temukan Aset',
            'master' => 'Master Data',
            'kkp' => 'KKP',
            'alokasi' => 'Alokasi Aset',
            'rekap' => 'Rekap Tahunan',
            'penyusutan' => 'Rekap Penyusutan',
            'kir' => 'KIR (Kartu Inventaris Ruangan)',
            'user_management' => 'User Management & Role/Permission',
        ];
    }
}

if (!function_exists('current_user_role_id')) {
    function current_user_role_id()
    {
        $CI =& get_instance();
        return (int) $CI->session->userdata('role_id');
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in()
    {
        $CI =& get_instance();
        return (bool) $CI->session->userdata('email');
    }
}

if (!function_exists('is_admin')) {
    function is_admin()
    {
        return is_logged_in() && current_user_role_id() === 1;
    }
}

if (!function_exists('role_permissions')) {
    /**
     * Get allowed module keys for a role. Admin (1) = all modules.
     */
    function role_permissions($roleId = null)
    {
        $CI =& get_instance();
        $roleId = $roleId !== null ? (int) $roleId : current_user_role_id();
        $all = array_keys(permission_modules());

        if ($roleId === 1) {
            return $all;
        }

        // Load from DB if table exists; fallback to safe default (non-admin: all except user_management)
        $perms = [];
        if ($CI->db->table_exists('role_permissions')) {
            $rows = $CI->db->select('module')
                ->from('role_permissions')
                ->where('role_id', $roleId)
                ->get()->result_array();
            foreach ($rows as $r) {
                $perms[] = $r['module'];
            }
        } else {
            // fallback before migration runs
            $perms = array_values(array_diff($all, ['user_management']));
        }

        // only keep known modules
        $perms = array_values(array_intersect($all, $perms));

        return $perms;
    }
}

if (!function_exists('can_access')) {
    function can_access($module)
    {
        if (!is_logged_in()) {
            return false;
        }
        if (is_admin()) {
            return true;
        }
        return in_array($module, role_permissions(), true);
    }
}

if (!function_exists('require_login')) {
    function require_login()
    {
        if (!is_logged_in()) {
            redirect('auth');
            exit;
        }
    }
}

if (!function_exists('require_permission')) {
    function require_permission($module)
    {
        require_login();
        if (!can_access($module)) {
            $CI =& get_instance();
            $CI->session->set_flashdata('pesan', '<div class="alert alert-danger" role="alert">Akses ditolak. Anda tidak memiliki izin untuk membuka halaman ini.</div>');
            // redirect to first allowed module to avoid loop
            $target = first_allowed_url();
            redirect($target);
            exit;
        }
    }
}

if (!function_exists('require_admin')) {
    function require_admin()
    {
        require_permission('user_management');
    }
}

if (!function_exists('first_allowed_url')) {
    function first_allowed_url()
    {
        $map = [
            'find' => 'find',
            'master' => 'dash',
            'kkp' => 'report',
            'alokasi' => 'report/alokasi',
            'rekap' => 'report/rekap',
            'penyusutan' => 'report/penyusutan',
            'kir' => 'report/kir',
            'user_management' => 'user',
        ];
        foreach (array_keys(permission_modules()) as $mod) {
            if (can_access($mod)) {
                return $map[$mod];
            }
        }
        return 'auth/logout';
    }
}

if (!function_exists('refresh_role_permissions_cache')) {
    function refresh_role_permissions_cache()
    {
        $CI =& get_instance();
        $CI->session->unset_userdata('role_permissions');
        // repopulate
        role_permissions();
    }
}
