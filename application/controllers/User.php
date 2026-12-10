<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        require_permission('user_management');
        $this->load->model('mUser');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->load->model('mProfil');
        $email_login = $this->session->userdata('email');
        $data = $this->mProfil->get_user_login($email_login);
        $data['tittle'] = 'User Management';
        $data['roles'] = $this->mUser->getRoles();
        $data['modules'] = permission_modules();
        $this->load->view('temp/dash_header', $data);
        $this->load->view('user/index', $data);
        $this->load->view('temp/dash_footer');
    }

    public function getAll()
    {
        $results = $this->mUser->getAllUsers();
        $currentEmail = $this->session->userdata('email');
        $data = [];
        $no = 0;
        foreach ($results as $r) {
            $row = [];
            $row[] = ++$no;
            $nama = trim(($r->nama_depan ?? '') . ' ' . ($r->nama_belakang ?? ''));
            $row[] = $nama !== '' ? ucwords($nama) : '-';
            $row[] = $r->email;
            $row[] = ucwords($r->role ?? '-');
            $row[] = ((int) $r->is_active === 1)
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>';
            $row[] = $r->date_created ? date('d-m-Y H:i', $r->date_created) : '-';

            $isSelf = ($r->email === $currentEmail);
            $toggleLabel = ((int) $r->is_active === 1) ? 'Nonaktifkan' : 'Aktifkan';
            $toggleClass = ((int) $r->is_active === 1) ? 'btn-outline-warning' : 'btn-outline-success';
            $toggleBtn = $isSelf
                ? '<button class="btn btn-xs btn-outline-secondary" disabled title="Tidak bisa mengubah akun sendiri">Akun sendiri</button>'
                : '<button class="btn btn-xs ' . $toggleClass . '" onclick="toggleUser(' . $r->id . ')">' . $toggleLabel . '</button>';

            $row[] = '
                <button class="btn btn-xs btn-outline-primary" onclick="editUser(' . $r->id . ')"><i class="fas fa-edit"></i> Edit</button>
                ' . $toggleBtn . '
            ';
            $data[] = $row;
        }
        $this->output->set_content_type('application/json')->set_output(json_encode(['data' => $data]));
    }

    public function getById($id)
    {
        $row = $this->mUser->getById($id);
        $this->output->set_content_type('application/json')->set_output(json_encode($row));
    }

    public function add()
    {
        $this->_validate(true);
        if ($this->form_validation->run() == false) {
            return $this->_json(['status' => 'error', 'message' => validation_errors(' ', ' ')]);
        }

        $email = strtolower(trim($this->input->post('email', true)));
        if ($this->mUser->getByEmail($email)) {
            return $this->_json(['status' => 'error', 'message' => 'Email sudah terdaftar.']);
        }

        $data = [
            'nama_depan' => htmlspecialchars($this->input->post('nama_depan', true)),
            'nama_belakang' => htmlspecialchars($this->input->post('nama_belakang', true)),
            'email' => htmlspecialchars($email, true),
            'image' => 'user_default_img.png',
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'role_id' => (int) $this->input->post('role_id'),
            'is_active' => (int) $this->input->post('is_active') === 1 ? 1 : 0,
            'date_created' => time(),
        ];

        $this->mUser->insert($data);
        return $this->_json(['status' => 'success', 'message' => 'User berhasil ditambahkan.']);
    }

    public function update()
    {
        $id = (int) $this->input->post('id');
        $user = $this->mUser->getById($id);
        if (!$user) {
            return $this->_json(['status' => 'error', 'message' => 'User tidak ditemukan.']);
        }

        $this->_validate(false, $id);
        if ($this->form_validation->run() == false) {
            return $this->_json(['status' => 'error', 'message' => validation_errors(' ', ' ')]);
        }

        $email = strtolower(trim($this->input->post('email', true)));
        $existing = $this->mUser->getByEmail($email);
        if ($existing && (int) $existing->id !== $id) {
            return $this->_json(['status' => 'error', 'message' => 'Email sudah digunakan user lain.']);
        }

        $currentEmail = $this->session->userdata('email');
        $isSelf = ($user->email === $currentEmail);

        $roleId = (int) $this->input->post('role_id');
        $isActive = (int) $this->input->post('is_active') === 1 ? 1 : 0;

        // prevent admin from locking/demoting themselves
        if ($isSelf) {
            $roleId = (int) $user->role_id;
            $isActive = 1;
        }

        $data = [
            'nama_depan' => htmlspecialchars($this->input->post('nama_depan', true)),
            'nama_belakang' => htmlspecialchars($this->input->post('nama_belakang', true)),
            'email' => htmlspecialchars($email, true),
            'role_id' => $roleId,
            'is_active' => $isActive,
        ];

        $password = $this->input->post('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->mUser->update(['id' => $id], $data);
        // if editing own account role changed in effect (not allowed) no-op; refresh cache when admin edits others not needed
        return $this->_json(['status' => 'success', 'message' => 'User berhasil diperbarui.']);
    }

    public function toggleActive($id)
    {
        $user = $this->mUser->getById((int) $id);
        if (!$user) {
            return $this->_json(['status' => 'error', 'message' => 'User tidak ditemukan.']);
        }

        $currentEmail = $this->session->userdata('email');
        if ($user->email === $currentEmail) {
            return $this->_json(['status' => 'error', 'message' => 'Tidak bisa menonaktifkan akun sendiri.']);
        }

        $newStatus = ((int) $user->is_active === 1) ? 0 : 1;
        $this->mUser->update(['id' => (int) $id], ['is_active' => $newStatus]);
        $msg = $newStatus === 1 ? 'User diaktifkan.' : 'User dinonaktifkan.';
        return $this->_json(['status' => 'success', 'message' => $msg]);
    }

    // ===== Role management =====
    public function getRoles()
    {
        $roles = $this->mUser->getRoles();
        $data = [];
        foreach ($roles as $r) {
            $perms = $this->mUser->getPermissionsByRole($r->id);
            $data[] = [
                'id' => (int) $r->id,
                'role' => $r->role,
                'user_count' => $this->mUser->countUsersByRole($r->id),
                'permissions' => $perms,
            ];
        }
        $this->_json(['data' => $data, 'modules' => permission_modules()]);
    }

    public function saveRole()
    {
        $id = (int) $this->input->post('id');
        $name = trim($this->input->post('role', true));
        if ($name === '') {
            return $this->_json(['status' => 'error', 'message' => 'Nama role wajib diisi.']);
        }

        // unique name (except self)
        $existing = $this->db->get_where('user_role', ['role' => $name])->row();
        if ($existing && (int) $existing->id !== $id) {
            return $this->_json(['status' => 'error', 'message' => 'Nama role sudah digunakan.']);
        }

        if ($id > 0) {
            $role = $this->mUser->getRoleById($id);
            if (!$role) {
                return $this->_json(['status' => 'error', 'message' => 'Role tidak ditemukan.']);
            }
            // keep id 1 as Admin label flexible? allow rename except empty
            $this->mUser->updateRole(['id' => $id], ['role' => $name]);
            return $this->_json(['status' => 'success', 'message' => 'Role berhasil diperbarui.']);
        } else {
            $this->mUser->insertRole(['role' => $name]);
            $newId = (int) $this->db->insert_id();
            // default new role: no permissions except find? give find by default
            $this->mUser->saveRolePermissions($newId, ['find']);
            return $this->_json(['status' => 'success', 'message' => 'Role berhasil ditambahkan.']);
        }
    }

    public function deleteRole($id)
    {
        $id = (int) $id;
        if ($id === 1) {
            return $this->_json(['status' => 'error', 'message' => 'Role Admin tidak boleh dihapus.']);
        }
        $role = $this->mUser->getRoleById($id);
        if (!$role) {
            return $this->_json(['status' => 'error', 'message' => 'Role tidak ditemukan.']);
        }
        $count = $this->mUser->countUsersByRole($id);
        if ($count > 0) {
            return $this->_json(['status' => 'error', 'message' => 'Role tidak bisa dihapus karena masih dipakai oleh ' . $count . ' user.']);
        }
        $this->db->delete('role_permissions', ['role_id' => $id]);
        $this->mUser->deleteRole($id);
        return $this->_json(['status' => 'success', 'message' => 'Role berhasil dihapus.']);
    }

    public function getRolePermissions($id)
    {
        $role = $this->mUser->getRoleById((int) $id);
        if (!$role) {
            return $this->_json(['status' => 'error', 'message' => 'Role tidak ditemukan.']);
        }
        $perms = ((int) $id === 1) ? array_keys(permission_modules()) : $this->mUser->getPermissionsByRole((int) $id);
        $this->_json([
            'status' => 'success',
            'role' => $role,
            'permissions' => $perms,
            'modules' => permission_modules(),
        ]);
    }

    public function saveRolePermissions()
    {
        $roleId = (int) $this->input->post('role_id');
        $role = $this->mUser->getRoleById($roleId);
        if (!$role) {
            return $this->_json(['status' => 'error', 'message' => 'Role tidak ditemukan.']);
        }
        if ($roleId === 1) {
            return $this->_json(['status' => 'error', 'message' => 'Permission Admin selalu penuh dan tidak perlu diubah.']);
        }
        $modules = $this->input->post('modules');
        if (!is_array($modules)) {
            $modules = [];
        }
        $ok = $this->mUser->saveRolePermissions($roleId, $modules);
        if (!$ok) {
            return $this->_json(['status' => 'error', 'message' => 'Gagal menyimpan permission.']);
        }

        // if current user is this role, refresh cache
        if ((int) $this->session->userdata('role_id') === $roleId) {
            $this->session->set_userdata('role_permissions', $modules);
        }

        return $this->_json(['status' => 'success', 'message' => 'Permission role berhasil disimpan.']);
    }

    private function _validate($isNew = true, $id = null)
    {
        $this->form_validation->set_rules('nama_depan', 'Nama depan', 'required|trim');
        $this->form_validation->set_rules('nama_belakang', 'Nama belakang', 'trim');
        $emailRules = 'required|trim|valid_email';
        $this->form_validation->set_rules('email', 'Email', $emailRules);
        $this->form_validation->set_rules('role_id', 'Role', 'required|integer');
        $this->form_validation->set_rules('is_active', 'Status', 'required|in_list[0,1]');

        if ($isNew) {
            $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]');
        } else {
            $this->form_validation->set_rules('password', 'Password', 'trim|min_length[6]');
        }
    }

    private function _json($data)
    {
        return $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }
}
