<?php

defined('BASEPATH') or exit('No direct script access allowed');

class mProfil extends CI_Model
{
    public function update_profil($data, $where)
    {
        $this->db->update('user', $data, $where);
        return $this->db->affected_rows();
    }


    public function get_user_login($email_login)
    {
        $this->db->select('usr.id, usr.nama_depan, usr.nama_belakang, usr.jk, usr.tgl_lahir, usr.email, usr.alamat, usr.image, usr.date_created,
        usr.role_id, url.role, usr.mode');
        $this->db->from('user as usr');
        $this->db->join('user_role url ', 'url.id = usr.role_id');
        $this->db->where('usr.email', $email_login);
        $row = $this->db->get()->row();
        $data = [
            'id' => $row->id,
            'nama_depan' => ucwords($row->nama_depan),
            'nama_belakang' => ucwords($row->nama_belakang),
            'jk' => $row->jk,
            'tgl_lahir' => $row->tgl_lahir,
            'email' => $row->email,
            'image' => $row->image,
            'alamat' => $row->alamat,
            'date_created' => date('d-M-Y', $row->date_created),
            'role' => ucwords($row->role),
            'role_id' => (int) $row->role_id,
            'mode' => $row->mode
        ];
        return $data;
    }

    public function m_change_password($data, $where)
    {
        
    }
}
