<?php


defined('BASEPATH') or exit('No direct script access allowed');

class mDash extends CI_Model
{
    var $table = 'master_kode_aset';
    var $column_order = array('id', 'kd_aset', 'uraian');
    var $order = array('id', 'kd_aset', 'uraian');
    var $tLableBarang = 'label_barang';
    var $column_order_label_barang = array('id', 'kode_label', 'nama_barang', 'kategori');
    var $order_label_barang = array('id', 'kode_label', 'nama_barang', 'kategori');


    // Get data
    private function _getKodeAset()
    {
        $this->db->from($this->table);
        if (isset($_POST['search']['value'])) {
            $this->db->like('kd_aset', $_POST['search']['value']);
            $this->db->or_like('uraian', $_POST['search']['value']);
        }
        if (isset($_POST['order'])) {
            $this->db->order_by($this->order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('id', 'DESC');
        }
    }
    public function m_getKodeAset()
    {
        $this->_getKodeAset();
        if ($_POST['length'] != 1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered_data()
    {
        $this->_getKodeAset();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all_data()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }
    // End get data
    public function m_addKodeAset($data)
    {
        $this->db->insert('master_kode_aset', $data);
        return $this->db->affected_rows();
    }

    public function getDataById($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function m_updateKodeAset($where, $data)
    {
        $this->db->update($this->table, $data, $where);
        return $this->db->affected_rows();
    }

    public function m_deleteKodeAset($id)
    {
        $this->db->delete($this->table, ['id' => $id]);
        return $this->db->affected_rows();
    }

    // SUMBER
    public function m_getAllSumber()
    {
        $this->db->order_by("id", "DESC");
        return $this->db->get('sumber')->result();
    }

    public function m_addSumber($data)
    {
        $this->db->insert('sumber', $data);
        return $this->db->affected_rows();
    }

    public function m_delSumber($id)
    {
        $this->db->delete('sumber', ['id' => $id]);
        return $this->db->affected_rows();
    }


    // RUANGAN

    public function m_getAllRuangan()
    {
        $this->db->select('rgn.id, rgn.ruangan, rgn.karu, grs.gedung');
        $this->db->from('ruangan as rgn');
        $this->db->join('gedung_rs as grs', 'grs.id = rgn.id_gedung');
        $this->db->order_by("rgn.id", "DESC");
        return $this->db->get()->result();
    }

    public function m_remoteGedung($search)
    {
        $this->db->from('gedung_rs');
        $this->db->like('gedung', $search);
        $this->db->order_by("gedung", "ASC");
        return $this->db->get()->result_array();
    }

    public function m_addRuangan($data)
    {
        $this->db->insert('ruangan', $data);
        return $this->db->affected_rows();
    }

    public function getDataRuanganById($id)
    {
        return $this->db->get_where('ruangan', ['id' => $id])->row();
    }

    public function m_getGedungToUpdate($id)
    {
        return $this->db->get_where('gedung_rs', ['id' => $id])->row();
    }

    function m_editRuangan($where, $data)
    {
        $this->db->update('ruangan', $data, $where);
        return $this->db->affected_rows();
    }

    public function m_delRuangan($id)
    {
        $this->db->delete('ruangan', ['id' => $id]);
        return $this->db->affected_rows();
    }

    // MASA MANFAAT
    function m_getAllPenyusutan()
    {
        $this->db->order_by("id", "ASC");
        return $this->db->get('penyusutan')->result();
    }

    function m_addPenyusutan($data)
    {
        $this->db->insert('penyusutan', $data);
        return $this->db->affected_rows();
    }

    function getPenyusutanById($id)
    {
        return $this->db->get_where('penyusutan', ['id' => $id])->row();
    }

    function m_updatePenyusutan($where, $data)
    {
        $this->db->update('penyusutan', $data, $where);
        return $this->db->affected_rows();
    }

    function m_delPenyusutan($id)
    {
        $this->db->delete('penyusutan', ['id' => $id]);
        return $this->db->affected_rows();
    }


    // Label Barang
    private function _getLabelBarang()
    {
        $this->db->from($this->tLableBarang);
        if (isset($_POST['search']['value'])) {
            $this->db->like('kode_label', $_POST['search']['value']);
            $this->db->or_like('nama_barang', $_POST['search']['value']);
            $this->db->or_like('kategori', $_POST['search']['value']);
        }
        if (isset($_POST['order'])) {
            $this->db->order_by($this->order_label_barang[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('id', 'DESC');
        }
    }
    public function m_getAllLabelBarang()
    {
        $this->_getLabelBarang();
        if ($_POST['length'] != 1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered_data_label_barang()
    {
        $this->_getLabelBarang();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all_data_label_barang()
    {
        $this->db->from($this->tLableBarang);
        return $this->db->count_all_results();
    }

    public function m_addlabelBarang($data)
    {
        $this->db->insert('label_barang', $data);
        return $this->db->affected_rows();
    }

    public function getLabelBarangById($id)
    {
        return $this->db->get_where('label_barang', ['id' => $id])->row();
    }

    public function m_updateLabelBarang($where, $data)
    {
        $this->db->update('label_barang', $data, $where);
        return $this->db->affected_rows();
    }

    public function m_delLabelBarang($id)
    {
        $this->db->delete('label_barang', ['id' => $id]);
        return $this->db->affected_rows();
    }

    // Nomor inventaris
    public function m_getAllNoInventaris()
    {
        $this->db->order_by("thn_perolehan", "DESC");
        return $this->db->get('thn_perolehan')->result();
    }

    public function m_addNoInventaris($data)
    {
        $this->db->insert('thn_perolehan', $data);
        return $this->db->affected_rows();
    }

    public function m_delNoInventaris($id)
    {
        $this->db->delete('thn_perolehan', ['id' => $id]);
        return $this->db->affected_rows();
    }

    // Gedung
    public function m_getAllGedung()
    {
        $this->db->order_by("gedung", "DESC");
        return $this->db->get('gedung_rs')->result();
    }

    public function m_addGedung($data)
    {
        $this->db->insert('gedung_rs', $data);
        return $this->db->affected_rows();
    }

    public function m_delGedung($id)
    {
        $this->db->delete('gedung_rs', ['id' => $id]);
        return $this->db->affected_rows();
    }
}
