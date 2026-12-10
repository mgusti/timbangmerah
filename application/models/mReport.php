<?php

defined('BASEPATH') or exit('No direct script access allowed');

class mReport extends CI_Model
{
   // Kode barang/kdper
   public function m_remoteKdPer($search)
   {
      // $array = ['page1' => $search, 'page2' => $search];
      $this->db->from('master_kode_aset');
      $this->db->like('kd_aset', $search);
      $this->db->or_like('uraian', $search);
      $this->db->limit(40);

      return $this->db->get()->result_array();
   }

   // Penyusutan/Masa Manfaat
   public function m_remoteKdPenyusutan($search)
   {
      $this->db->from('penyusutan');
      $this->db->like('kode_penyusutan', $search);
      $this->db->or_like('uraian', $search);
      $this->db->or_like('kategori', $search);
      $this->db->limit(20);

      return $this->db->get()->result_array();
   }

   // Label Barang
   public function m_remoteLabelInventaris($search)
   {
      $this->db->from('label_barang');
      $this->db->like('kode_label', $search);
      $this->db->or_like('nama_barang', $search);
      $this->db->or_like('kategori', $search);
      $this->db->limit(50);

      return $this->db->get()->result_array();
   }

   // Nomor Inventaris
   public function m_remoteThnPerolehan($search)
   {
      $this->db->from('thn_perolehan');
      $this->db->like('thn_perolehan', $search);
      $this->db->order_by('thn_perolehan', 'DESC');


      return $this->db->get()->result_array();
   }

   // Sumber
   public function m_remoteSumber($search)
   {
      $this->db->from('sumber');
      $this->db->like('sumber', $search);

      return $this->db->get()->result_array();
   }

   // KKP


   // Get all data KKP Table
   var $order_kkp = array('kkp.id', 'kkp.kkp_nama_barang', 'kda.kd_aset', 'kode_penyusutan', 'pny.masa_manfaat', 'thp.thn_perolehan', 'liv.kode_label', 'smb.sumber', 'kkp.merk', 'kkp.tipe', 'kkp.ukuran_cc', 'kkp.bahan', 'kkp.pabrik', 'kkp.rangka', 'kkp.mesin', 'kkp.nopol', 'kkp.bpkb', 'kkp.harga_satuan', 'kkp.penyusutan_per_tahun', 'kkp.date_created');
   private function _getKKP()
   {
      $this->db->select(
         'kkp.id, kkp.kkp_nama_barang, kkp.merk, kkp.tipe, kkp.ukuran_cc, kkp.bahan, kkp.pabrik, kkp.rangka, kkp.mesin, kkp.nopol, kkp.bpkb, kkp.harga_satuan, kkp.penyusutan_per_tahun, kkp.date_created, 
         kda.kd_aset, 
         pny.kode_penyusutan, pny.masa_manfaat,
         thp.thn_perolehan,
         liv.kode_label,
         smb.sumber'
      );
      $this->db->distinct();
      $this->db->from('kkp as kkp');
      $this->db->join('master_kode_aset as kda', 'kda.id = kkp.id_master_kode_aset', 'left');
      $this->db->join('penyusutan as pny', 'pny.id = kkp.id_penyusutan', 'left');
      $this->db->join('thn_perolehan as thp', 'thp.id = kkp.id_thn_perolehan', 'left');
      $this->db->join('label_barang as liv', 'liv.id = kkp.id_label_inventaris', 'left');
      $this->db->join('sumber as smb', 'smb.id = kkp.id_sumber', 'left');
      if (isset($_POST['search']['value'])) {
         $this->db->like('kkp.kkp_nama_barang', $_POST['search']['value']);
         $this->db->or_like('kda.kd_aset', $_POST['search']['value']);
         $this->db->or_like('pny.kode_penyusutan', $_POST['search']['value']);
         $this->db->or_like('pny.masa_manfaat', $_POST['search']['value']);
         $this->db->or_like('thp.thn_perolehan', $_POST['search']['value']);
         $this->db->or_like('thp.thn_perolehan', $_POST['search']['value']);
         $this->db->or_like('liv.kode_label', $_POST['search']['value']);
         $this->db->or_like('smb.sumber', $_POST['search']['value']);
         $this->db->or_like('kkp.merk', $_POST['search']['value']);
         $this->db->or_like('kkp.tipe', $_POST['search']['value']);
         $this->db->or_like('kkp.ukuran_cc', $_POST['search']['value']);
         $this->db->or_like('kkp.bahan', $_POST['search']['value']);
         $this->db->or_like('kkp.pabrik', $_POST['search']['value']);
         $this->db->or_like('kkp.rangka', $_POST['search']['value']);
         $this->db->or_like('kkp.mesin', $_POST['search']['value']);
         $this->db->or_like('kkp.nopol', $_POST['search']['value']);
         $this->db->or_like('kkp.bpkb', $_POST['search']['value']);
         if (isset($_POST['order'])) {
            $this->db->order_by($this->order_kkp[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
         } else {
            $this->db->order_by('kkp.id', 'DESC');
         }
      }
   }
   public function m_getAllKKP()
   {
      $this->_getKKP();
      if ($_POST['length'] != 1) {
         $this->db->limit($_POST['length'], $_POST['start']);
      }
      $query = $this->db->get();
      return $query->result();
   }

   public function count_filtered_dataKKP()
   {
      $this->_getKKP();
      $query = $this->db->get();
      return $query->num_rows();
   }

   public function count_all_dataKKP()
   {
      $this->db->select('date_created');
      $this->db->distinct();
      $this->db->from('kkp');
      return $this->db->count_all_results();
   }

   public function m_addKKP($data)
   {
      $this->db->insert_batch('kkp', $data);
      return $this->db->affected_rows();
   }

   function m_updateKKP($where, $data)
   {
      $this->db->update('kkp', $data, $where);
      return $this->db->affected_rows();
   }

   public function m_getLastIndex($where)
   {
      $this->db->select_max('index_label');
      return $this->db->get_where('kkp', $where)->row();
   }

   public function m_addSelisihKKP($data_selisih)
   {
      $this->db->insert_batch('kkp', $data_selisih);
      return $this->db->affected_rows();
   }

   public function m_delSelisih($selisih, $where)
   {
      $this->db->order_by('index_label', "DESC");
      $this->db->limit($selisih);
      $query = $this->db->get_where('kkp', $where)->result();

      foreach ($query as $q) {
         $this->db->where('id', $q->id)->delete('kkp');
      }
   }

   public function m_delKKP($where)
   {
      // $this->db->get_where('kkp', $where)->result();
      $this->db->delete('kkp', $where);
      return $this->db->affected_rows();
   }

   // !KKP

   public function m_getKKPById($id)
   {
      return $this->db->get_where('kkp', ['date_created' => $id])->row();
   }
   public function m_getKdPerToUpdate($id)
   {
      return $this->db->get_where('master_kode_aset', ['id' => $id])->row();
   }
   public function m_getKdMasaManfaatToUpdate($id)
   {
      return $this->db->get_where('penyusutan', ['id' => $id])->row();
   }
   public function m_getThnPerolehanToUpdate($id)
   {
      return $this->db->get_where('thn_perolehan', ['id' => $id])->row();
   }
   public function m_getLabelInventarisToUpdate($id)
   {
      return $this->db->get_where('label_barang', ['id' => $id])->row();
   }
   public function m_getSumberToUpdate($id)
   {
      return $this->db->get_where('sumber', ['id' => $id])->row();
   }



   var $order_alokasi = array('kkp.id', 'kkp.kkp_nama_barang', 'kkp.index_label', 'thp.thn_perolehan', 'kkp.merk', 'kkp.tipe', 'kkp.ukuran_cc', 'kkp.bahan', 'kkp.pabrik', 'kkp.rangka', 'kkp.mesin', 'kkp.nopol', 'kkp.bpkb', 'rgn.ruangan', 'kkp.kondisi',);
   // Get data
   private function _getAlokasi()
   {
      $this->db->select('
         kkp.id, kkp.kkp_nama_barang, kkp.index_label, kkp.merk, kkp.tipe, kkp.ukuran_cc, kkp.bahan, kkp.pabrik, kkp.rangka, kkp.mesin, kkp.nopol, kkp.bpkb, kkp.kondisi,
         thp.thn_perolehan, thp.no_inventaris,
         liv.kode_label,
         rgn.ruangan');
      $this->db->from('kkp as kkp');
      $this->db->join('thn_perolehan as thp', 'thp.id = kkp.id_thn_perolehan');
      $this->db->join('label_barang as liv', 'liv.id = kkp.id_label_inventaris');
      $this->db->join('ruangan as rgn', 'rgn.id = kkp.id_ruangan');
      if (isset($_POST['search']['value'])) {
         $this->db->like('kkp.kkp_nama_barang', $_POST['search']['value']);
         $this->db->or_like('thp.thn_perolehan', $_POST['search']['value']);
         $this->db->or_like('liv.kode_label', $_POST['search']['value']);
         $this->db->or_like('kkp.index_label', $_POST['search']['value']);
         $this->db->or_like('kkp.merk', $_POST['search']['value']);
         $this->db->or_like('kkp.tipe', $_POST['search']['value']);
         $this->db->or_like('kkp.ukuran_cc', $_POST['search']['value']);
         $this->db->or_like('kkp.bahan', $_POST['search']['value']);
         $this->db->or_like('kkp.pabrik', $_POST['search']['value']);
         $this->db->or_like('kkp.rangka', $_POST['search']['value']);
         $this->db->or_like('kkp.mesin', $_POST['search']['value']);
         $this->db->or_like('kkp.nopol', $_POST['search']['value']);
         $this->db->or_like('kkp.bpkb', $_POST['search']['value']);
         $this->db->or_like('rgn.ruangan', $_POST['search']['value']);
         $this->db->or_like('kkp.kondisi', $_POST['search']['value']);
      }
      if (isset($_POST['order'])) {
         $this->db->order_by($this->order_alokasi[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
      } else {
         $this->db->order_by('kkp.id', 'DESC');
      }
   }
   public function m_getAllAlokasi()
   {
      $this->_getAlokasi();
      if ($_POST['length'] != 1) {
         $this->db->limit($_POST['length'], $_POST['start']);
      }
      $query = $this->db->get();
      return $query->result();
   }

   public function count_filtered_data()
   {
      $this->_getAlokasi();
      $query = $this->db->get();
      return $query->num_rows();
   }

   public function count_all_data()
   {
      $this->db->from('kkp');
      return $this->db->count_all_results();
   }



   // public function mTest()
   // {
   //    $this->db->select('*');
   //    $this->db->from('kkp');
   //    $query = $this->db->get();
   //    return $query->result();

   // }

   public function _count($where)
   {
      $query = $this->db->get_where('kkp', $where);
      return $query->num_rows();
   }

   // ALOKASI 
   public function m_getIdEdit($where)
   {
      return $this->db->get_where('kkp', $where)->row();
   }

   public function m_remoteRuangan($search)
   {
      $this->db->from('ruangan');
      if ($search) {
         $this->db->like('ruangan', $search);
         $this->db->or_like('karu', $search);
      }
      $this->db->order_by('ruangan', 'ASC');
      $this->db->limit(100);

      return $this->db->get()->result_array();
   }

   public function m_getRuanganToUpdate($id)
   {
      return $this->db->get_where('ruangan', ['id' => $id])->row();
   }

   function m_editAlokasi($where, $data)
   {
      $this->db->update('kkp', $data, $where);
      return $this->db->affected_rows();
   }

   public function m_delKkpAlokasi($id)
   {
      $this->db->delete('kkp', ['id' => $id]);
      return $this->db->affected_rows();
   }



   // OLAH DATA REKAPITULASI
   // OLAH DATA REKAPITULASI
   // OLAH DATA REKAPITULASI
   private function _getRekap()
   {
      $rekap_order = ['kda.kd_aset', 'kda.kd_aset', 'kda.uraian'];
      $this->db->select('kkp.id_master_kode_aset, kda.kd_aset, kda.uraian');
      $this->db->distinct();
      $this->db->from('kkp as kkp');
      $this->db->join('master_kode_aset as kda', 'kda.id = kkp.id_master_kode_aset');
      if (isset($_POST['search']['value'])) {
         $this->db->like('kda.kd_aset', $_POST['search']['value']);
         $this->db->or_like('kda.uraian', $_POST['search']['value']);
      }
      if (isset($_POST['order'])) {
         $this->db->order_by($rekap_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
      } else {
         $this->db->order_by('kda.kd_aset', 'ASC');
      }
   }
   public function m_getAllRekap()
   {
      $this->_getRekap();
      if ($_POST['length'] != 1) {
         $this->db->limit($_POST['length'], $_POST['start']);
      }
      $query = $this->db->get();
      return $query->result_array();
   }

   public function count_filtered_data_rekap()
   {
      $this->_getRekap();
      $query = $this->db->get();
      return $query->num_rows();
   }

   public function count_all_data_rekap()
   {
      $this->db->select('id_master_kode_aset');
      $this->db->distinct();
      $this->db->from('kkp');
      return $this->db->count_all_results();
   }

   // public function getSumFromSumber($kdper)
   // {
   // $this->db->select('id_master_kode_aset,');
   // $this->db->from('kkp');
   // }

   // public function getSumByKdper($kdper)
   // {
   //    $this->db->select('SUM(harga_satuan) as total');
   //    return $this->db->get_where('kkp', ['id_master_kode_aset' => $kdper])->row()->total;
   // }

   // REPORT PENYUSUTAN ASET
   // REPORT PENYUSUTAN ASET
   // REPORT PENYUSUTAN ASET
   var $oPenyusutan = array('kkp.date_created', 'kkp.kkp_nama_barang', 'kda.kd_aset', 'pny.kode_penyusutan', 'kda.uraian', 'pny.masa_manfaat', 'thp.thn_perolehan', 'smb.sumber', 'kkp.harga_satuan', 'kkp.penyusutan_per_tahun', 'kkp.date_created');
   // private function _getPenyusutanAset()
   // {
   //    $this->db->select(
   //       'kkp.kkp_nama_barang, kkp.harga_satuan, kkp.penyusutan_per_tahun, kkp.date_created, 
   //       kda.kd_aset, kda.uraian,
   //       pny.kode_penyusutan, pny.masa_manfaat,
   //       thp.thn_perolehan,
   //       smb.sumber'
   //    );
   //    $this->db->distinct();
   //    $this->db->from('kkp as kkp');
   //    $this->db->join('master_kode_aset as kda', 'kda.id = kkp.id_master_kode_aset', 'left');
   //    $this->db->join('penyusutan as pny', 'pny.id = kkp.id_penyusutan', 'left');
   //    $this->db->join('thn_perolehan as thp', 'thp.id = kkp.id_thn_perolehan', 'left');
   //    $this->db->join('sumber as smb', 'smb.id = kkp.id_sumber', 'left');
   //    if (isset($_POST['search']['value'])) {
   //       $this->db->like('kkp.kkp_nama_barang', $_POST['search']['value']);
   //       $this->db->or_like('kda.kd_aset', $_POST['search']['value']);
   //       $this->db->or_like('pny.kode_penyusutan', $_POST['search']['value']);
   //       $this->db->or_like('pny.masa_manfaat', $_POST['search']['value']);
   //       $this->db->or_like('thp.thn_perolehan', $_POST['search']['value']);
   //       $this->db->or_like('smb.sumber', $_POST['search']['value']);
   //       if (isset($_POST['order'])) {
   //          $this->db->order_by($this->oPenyusutan[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
   //       } else {
   //          $this->db->order_by('kkp.id', 'DESC');
   //       }
   //    }
   // }

   public function m_getAllPenyusutanAset($thnSelected)
   {
      $queryThnMin = $this->db->select_min('thn_perolehan')->get('thn_perolehan')->row_array();
      $thnMin = (int) $queryThnMin['thn_perolehan']; //TAHUN TERKECIL
      $thnTarget = [];
      for ($i = $thnMin; $i <= (int) $thnSelected; $i++) {
         array_push($thnTarget, $i);
      }
      $qGetIdThnSelected = $this->db->from('thn_perolehan')->where_in('thn_perolehan', $thnTarget)->get()->result_array();
      $idThnTarget = [];
      foreach ($qGetIdThnSelected as $key) {
         array_push($idThnTarget, $key['id']);
      }

      $this->db->select('date_created, kkp_nama_barang, kd_aset, kda.uraian, kode_penyusutan, masa_manfaat, thn_perolehan, sumber, harga_satuan, penyusutan_per_tahun');
      $this->db->distinct();
      $this->db->where_in('id_thn_perolehan', $idThnTarget);
      $this->db->from('kkp as kkp');
      $this->db->join('master_kode_aset as kda', 'kda.id = kkp.id_master_kode_aset');
      $this->db->join('penyusutan as pny', 'pny.id = kkp.id_penyusutan');
      $this->db->join('thn_perolehan as thp', 'thp.id = kkp.id_thn_perolehan');
      $this->db->join('sumber as smb', 'smb.id = kkp.id_sumber');
      if (isset($_POST['search']['value'])) {
         $this->db->group_start();
         $this->db->like('kkp.kkp_nama_barang', $_POST['search']['value']);
         $this->db->or_like('kda.kd_aset', $_POST['search']['value']);
         $this->db->or_like('kda.uraian', $_POST['search']['value']);
         $this->db->or_like('kode_penyusutan', $_POST['search']['value']);
         $this->db->or_like('masa_manfaat', $_POST['search']['value']);
         $this->db->or_like('thn_perolehan', $_POST['search']['value']);
         $this->db->or_like('sumber', $_POST['search']['value']);
         $this->db->or_like('harga_satuan', $_POST['search']['value']);
         $this->db->or_like('penyusutan_per_tahun', $_POST['search']['value']);
         $this->db->group_end();
      }
      if (isset($_POST['order'])) {
         $this->db->order_by($this->oPenyusutan[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
      } else {
         $this->db->order_by('kkp.date_created', 'DESC');
      }
      if ($_POST['length'] != 1) {
         $this->db->limit($_POST['length'], $_POST['start']);
      }
      $query = $this->db->get()->result_array();
      return $query;
   }

   public function count_all_data_penyusutan_aset()
   {
      $this->db->select('date_created');
      $this->db->distinct();
      $query = $this->db->get('kkp');
      return $query->num_rows();
   }

   public function count_filtered_data_penyusutan_aset($thnSelected)
   {
      $queryThnMin = $this->db->select_min('thn_perolehan')->get('thn_perolehan')->row_array();
      $thnMin = (int) $queryThnMin['thn_perolehan'];
      $thnTarget = [];
      for ($i = $thnMin; $i <= (int) $thnSelected; $i++) {
         array_push($thnTarget, $i);
      }
      $qGetIdThnSelected = $this->db->from('thn_perolehan')->where_in('thn_perolehan', $thnTarget)->get()->result_array();
      $idThnTarget = [];
      foreach ($qGetIdThnSelected as $key) {
         array_push($idThnTarget, $key['id']);
      }

      $this->db->select('date_created, kkp_nama_barang, kd_aset, kda.uraian, kode_penyusutan, masa_manfaat, thn_perolehan, sumber, harga_satuan, penyusutan_per_tahun');
      $this->db->distinct();
      $this->db->where_in('id_thn_perolehan', $idThnTarget);
      $this->db->from('kkp as kkp');
      $this->db->join('master_kode_aset as kda', 'kda.id = kkp.id_master_kode_aset');
      $this->db->join('penyusutan as pny', 'pny.id = kkp.id_penyusutan');
      $this->db->join('thn_perolehan as thp', 'thp.id = kkp.id_thn_perolehan');
      $this->db->join('sumber as smb', 'smb.id = kkp.id_sumber');
      if (isset($_POST['search']['value'])) {
         $this->db->group_start();
         $this->db->like('kkp.kkp_nama_barang', $_POST['search']['value']);
         $this->db->or_like('kda.kd_aset', $_POST['search']['value']);
         $this->db->or_like('kda.uraian', $_POST['search']['value']);
         $this->db->or_like('kode_penyusutan', $_POST['search']['value']);
         $this->db->or_like('masa_manfaat', $_POST['search']['value']);
         $this->db->or_like('thn_perolehan', $_POST['search']['value']);
         $this->db->or_like('sumber', $_POST['search']['value']);
         $this->db->or_like('harga_satuan', $_POST['search']['value']);
         $this->db->or_like('penyusutan_per_tahun', $_POST['search']['value']);
         $this->db->group_end();
      }
      if (isset($_POST['order'])) {
         $this->db->order_by($this->oPenyusutan[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
      } else {
         $this->db->order_by('kkp.date_created', 'DESC');
      }
      return $this->db->count_all_results();
   }

   // KIR - Kartu Inventaris Ruangan
   private function _getKir($id_ruangan)
   {
      $this->db->select('
         kkp.id, kkp.kkp_nama_barang, kkp.index_label, kkp.merk, kkp.tipe, kkp.ukuran_cc, kkp.bahan, kkp.kondisi, kkp.photo,
         thp.thn_perolehan, thp.no_inventaris,
         liv.kode_label,
         rgn.ruangan, rgn.karu');
      $this->db->from('kkp as kkp');
      $this->db->join('thn_perolehan as thp', 'thp.id = kkp.id_thn_perolehan');
      $this->db->join('label_barang as liv', 'liv.id = kkp.id_label_inventaris');
      $this->db->join('ruangan as rgn', 'rgn.id = kkp.id_ruangan');
      if (!empty($id_ruangan)) {
         $this->db->where('kkp.id_ruangan', $id_ruangan);
      } else {
         $this->db->where('1=0', null, false);
      }
      if (isset($_POST['search']['value']) && $_POST['search']['value'] !== '') {
         $this->db->group_start();
         $this->db->like('kkp.kkp_nama_barang', $_POST['search']['value']);
         $this->db->or_like('thp.thn_perolehan', $_POST['search']['value']);
         $this->db->or_like('liv.kode_label', $_POST['search']['value']);
         $this->db->or_like('kkp.index_label', $_POST['search']['value']);
         $this->db->or_like('kkp.merk', $_POST['search']['value']);
         $this->db->or_like('kkp.tipe', $_POST['search']['value']);
         $this->db->or_like('kkp.kondisi', $_POST['search']['value']);
         $this->db->group_end();
      }
      $order_kir = array('kkp.id', 'kkp.kkp_nama_barang', 'kkp.index_label', 'thp.thn_perolehan', 'kkp.merk', 'kkp.tipe', 'kkp.ukuran_cc', 'kkp.bahan', 'kkp.kondisi');
      if (isset($_POST['order'])) {
         $this->db->order_by($order_kir[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
      } else {
         $this->db->order_by('kkp.kkp_nama_barang', 'ASC');
      }
   }

   public function m_getAllKir($id_ruangan)
   {
      $this->_getKir($id_ruangan);
      if ($_POST['length'] != 1) {
         $this->db->limit($_POST['length'], $_POST['start']);
      }
      $query = $this->db->get();
      return $query->result();
   }

   public function count_filtered_data_kir($id_ruangan)
   {
      $this->_getKir($id_ruangan);
      $query = $this->db->get();
      return $query->num_rows();
   }

   public function count_all_data_kir($id_ruangan)
   {
      $this->db->from('kkp');
      if (!empty($id_ruangan)) {
         $this->db->where('id_ruangan', $id_ruangan);
      } else {
         $this->db->where('1=0', null, false);
      }
      return $this->db->count_all_results();
   }

   public function m_getRuanganDetail($id)
   {
      $this->db->select('rgn.id, rgn.ruangan, rgn.karu, grs.gedung');
      $this->db->from('ruangan as rgn');
      $this->db->join('gedung_rs as grs', 'grs.id = rgn.id_gedung', 'left');
      $this->db->where('rgn.id', $id);
      return $this->db->get()->row();
   }

   public function m_getAsetByRuangan($id_ruangan)
   {
      $this->db->select('
         kkp.id, kkp.kkp_nama_barang, kkp.index_label, kkp.merk, kkp.tipe, kkp.ukuran_cc, kkp.bahan, kkp.kondisi, kkp.photo,
         thp.thn_perolehan, thp.no_inventaris,
         liv.kode_label');
      $this->db->from('kkp as kkp');
      $this->db->join('thn_perolehan as thp', 'thp.id = kkp.id_thn_perolehan');
      $this->db->join('label_barang as liv', 'liv.id = kkp.id_label_inventaris');
      $this->db->where('kkp.id_ruangan', $id_ruangan);
      $this->db->order_by('kkp.kkp_nama_barang', 'ASC');
      return $this->db->get()->result();
   }
}