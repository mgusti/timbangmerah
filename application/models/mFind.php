<?php

defined('BASEPATH') or exit('No direct script access allowed');

class mFind extends CI_Model
{
    public function m_hasil($thn, $keyword, $kat)
    {
        $this->db->select('*');
        $this->db->from('kkp as kkp');
        $this->db->join('thn_perolehan as thp', 'thp.id = kkp.id_thn_perolehan');
        $this->db->join('label_barang as liv', 'liv.id = kkp.id_label_inventaris');
        $this->db->join('ruangan as rgn', 'rgn.id = kkp.id_ruangan');
        $this->db->join('gedung_rs as grs', 'grs.id = rgn.id_gedung', 'left');
        $this->db->like($kat, $keyword);
        $this->db->where_in('kkp.id_thn_perolehan', $thn);
        $this->db->order_by('kkp.kkp_nama_barang ASC, kkp.index_label ASC');
        return $this->db->get()->result();
    }
}
