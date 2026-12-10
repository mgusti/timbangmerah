<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Report extends CI_Controller
{
   public function __construct()
   {
      parent::__construct();
      require_login();

      $method = strtolower($this->router->fetch_method());
      $moduleMap = [
         // KKP
         'index' => 'kkp',
         'addkkp' => 'kkp',
         'getallkkp' => 'kkp',
         'getkkpbyid' => 'kkp',
         'editkkp' => 'kkp',
         'delkkp' => 'kkp',
         // Alokasi
         'alokasi' => 'alokasi',
         'getallalokasi' => 'alokasi',
         'getidedit' => 'alokasi',
         'editalokasi' => 'alokasi',
         'delkkpalokasi' => 'alokasi',
         // Rekap
         'rekap' => 'rekap',
         'getallrekap' => 'rekap',
         // Penyusutan
         'penyusutan' => 'penyusutan',
         'getallpenyusutanaset' => 'penyusutan',
         // KIR
         'kir' => 'kir',
         'getallkir' => 'kir',
      ];

      // Module-specific lookups
      $moduleMap['remoteruangan'] = 'alokasi';
      $moduleMap['getruangantoupdate'] = 'alokasi';
      $moduleMap['getruangandetail'] = 'kir';

      // Shared lookup endpoints (used across modules) - login is enough
      $sharedLookups = [
         'remotekdper','remotekdpenyusutan','remotelabelinventaris','remotethnperolehan','remotesumber',
         'getkdpertoupdate','getkdmasamanfaattoupdate','getthnperolehantoupdate','getlabelinventaristoupdate','getsumbertoupdate',
         'getsumberjson','_sumber','_sumbercount'
      ];

      if (in_array($method, $sharedLookups, true)) {
         require_login();
      } else {
         $module = isset($moduleMap[$method]) ? $moduleMap[$method] : null;
         if ($module) {
            require_permission($module);
         } else {
            // unknown method: require login only (safe default)
            require_login();
         }
      }

      $this->load->library('form_validation');
      $this->load->model('mReport');
      $this->load->helper('rupiah');
   }


   public function index()
   {
      $this->load->model('mProfil');
      $email_login =  $this->session->userdata('email');
      $data = $this->mProfil->get_user_login($email_login);
      $data['tittle'] = 'KKP';
      $this->load->view('temp/dash_header', $data);
      $this->load->view('report/kkp');
      $this->load->view('temp/dash_footer', $data);
   }

   // kode barang kdper
   public function remoteKdPer()
   {
      $search = $this->input->POST('search');
      $results = $this->mReport->m_remoteKdPer($search);
      $data = [];
      foreach ($results as $row) {
         $data[] = [
            'id' => $row['id'],
            'text' => '(' . $row['kd_aset'] . ') ' . $row['uraian']
         ];
      }
      $this->output->set_content_type('application/json')->set_output(json_encode($data));
   }

   // Penyusutan / masa manfaat
   public function remoteKdPenyusutan()
   {
      $search = $this->input->POST('search');
      $results = $this->mReport->m_remoteKdPenyusutan($search);
      $data = [];
      foreach ($results as $row) {
         $data[] = [
            'id' => $row['id'],
            'text' => '(' . $row['kode_penyusutan'] . ') ' . $row['uraian'],
            'elemen' => $row['masa_manfaat']
         ];
      }
      $this->output->set_content_type('application/json')->set_output(json_encode($data));
   }

   // Label inventaris
   public function remoteLabelInventaris()
   {
      $search = $this->input->POST('search');
      $results = $this->mReport->m_remoteLabelInventaris($search);
      $data = [];
      foreach ($results as $row) {
         $data[] = [
            'id' => $row['id'],
            'text' => '(' . $row['kode_label'] . ') ' . $row['nama_barang']
         ];
      }
      $this->output->set_content_type('application/json')->set_output(json_encode($data));
   }

   // Tahun perolehan
   public function remoteThnPerolehan()
   {
      $search = $this->input->POST('search');
      $results = $this->mReport->m_remoteThnPerolehan($search);
      $data = [];
      foreach ($results as $row) {
         $data[] = [
            'id' => $row['id'],
            'text' => $row['thn_perolehan']
         ];
      }
      $this->output->set_content_type('application/json')->set_output(json_encode($data));
   }

   // Sumber dana
   public function remoteSumber()
   {
      $search = $this->input->POST('search');
      $results = $this->mReport->m_remoteSumber($search);
      $data = [];
      foreach ($results as $row) {
         $data[] = [
            'id' => $row['id'],
            'text' => $row['sumber']
         ];
      }
      $this->output->set_content_type('application/json')->set_output(json_encode($data));
   }

   // Add KKP
   public function addKKP()
   {
      if ($this->input->post('jumlah') <= 0 || $this->input->post('jumlah') == "") {
         $jml = 1;
      } else {
         $jml = $this->input->post('jumlah');
      }
      $data = [];
      for ($i = 1; $i <= $jml; $i++) {
         $row = [];
         $masa_manfaat = preg_replace("/[^0-9]/", "", $this->input->post('masa_manfaat'));
         $harga_satuan = rupiahstr($this->input->post('harga_satuan'));
         $penyusutan_per_tahun = $harga_satuan / $masa_manfaat;
         $harga_satuan . '+' . $masa_manfaat . '=' . $penyusutan_per_tahun;
         $row['kkp_nama_barang'] = $this->input->post('nama_barang');
         $row['id_master_kode_aset'] = $this->input->post('kdper');
         $row['id_penyusutan'] = $this->input->post('kd_penyusutan');
         // $row['masa_manfaat'] = $masa_manfaat;
         $row['id_thn_perolehan'] = $this->input->post('th_perolehan');
         $row['id_label_inventaris'] = $this->input->post('label_inventaris');
         $row['index_label'] = $i;
         $row['merk'] = $this->input->post('merk');
         $row['tipe'] = $this->input->post('tipe');
         $row['ukuran_cc'] = $this->input->post('ukuran_cc');
         $row['bahan'] = $this->input->post('bahan');
         $row['pabrik'] = $this->input->post('pabrik');
         $row['rangka'] = $this->input->post('rangka');
         $row['mesin'] = $this->input->post('mesin');
         $row['nopol'] = $this->input->post('nopol');
         $row['bpkb'] = $this->input->post('bpkb');
         $row['id_sumber'] = $this->input->post('sumber');
         $row['harga_satuan'] = $harga_satuan;
         $row['penyusutan_per_tahun'] = $penyusutan_per_tahun;
         $row['id_ruangan'] = 1;
         $row['date_created'] = time();
         $row['last_modify'] = time();
         $data[] = $row;
      }
      if ($this->mReport->m_addKKP($data) > 0) {
         $message = [
            'status' => 'success',
            'info' => 'Input data baru berhasil'
         ];
      } else {
         $message = [
            'status' => 'failed',
            'info' => 'Terjadi kesalahan, muat ulang halaman!'
         ];
      }

      $this->output->set_content_type('application/json')->set_output(json_encode($message));
   }

   public function getAllKKP()
   {
      $results = $this->mReport->m_getAllKKP();
      $no = $_POST['start'];
      $data = [];
      foreach ($results as $r) {
         $row = array();
         $row['index'] = ++$no;
         $where = [ // start get jml
            'date_created' => $r->date_created
         ];
         $getJml = $this->mReport->_count($where);
         $row['nama_barang'] = [
            'nama' => ucwords($r->kkp_nama_barang),
            'jml' => $getJml
         ];
         $row['kdper'] = $r->kd_aset;
         $row['kd_penyusutan'] = $r->kode_penyusutan;
         $row['masa_manfaat'] = $r->masa_manfaat . " Tahun";
         $row['thn_perolehan'] = $r->thn_perolehan;
         $row['label_inventaris'] = $r->kode_label;
         $row['sumber'] = $r->sumber;
         $row['merk'] = $r->merk;
         $row['tipe'] = $r->tipe;
         $row['ukuran_cc'] = $r->ukuran_cc;
         $row['bahan'] = ucwords($r->bahan);
         $row['pabrik'] = ucwords($r->pabrik);
         $row['rangka'] = ucwords($r->rangka);
         $row['mesin'] = ucwords($r->mesin);
         $row['nopol'] = ucwords($r->nopol);
         $row['bpkb'] = $r->bpkb;
         $row['harga_satuan'] = 'Rp ' . format_rupiah_kkp_table($r->harga_satuan);
         $row['penyusutan_per_tahun'] = 'Rp ' . format_rupiah_kkp_table($r->penyusutan_per_tahun);
         $row['act'] = '
         <a href="#edit"><i class="far fa-edit text-primary" onclick="act(' . "'" . $r->date_created . "','edit'" . ')"></i></a> |
         <a href="#"><i class="fas fa-trash-alt text-danger" onclick="act(' . "'" . $r->date_created . "','delete'" . '); return false"></i></a>
         ';
         $row['date_created'] = $r->date_created;
         $row['date_created_for_show'] = date('d-m-Y H:i ', $r->date_created);
         // !end
         $data[] = $row;
      }
      // echo json_encode($data);

      $output = array(
         "draw" => $_POST['draw'],
         "recordsTotal" => $this->mReport->count_all_dataKKP(),
         "recordsFiltered" => $this->mReport->count_filtered_dataKKP(),
         "data" => $data,
      );
      //output to json format
      echo json_encode($output);
   }


   public function getKKPById($id)
   {
      $where = [ // start get jml
         'date_created' => $id
      ];
      $getJml = $this->mReport->_count($where);

      $data = [
         'out' => $this->mReport->m_getKKPById($id),
         'jml' => $getJml
      ];
      $this->output->set_content_type('application/json')->set_output(json_encode($data));
   }

   function getKdPerToUpdate($id)
   {
      $data = $this->mReport->m_getKdPerToUpdate($id);
      $obj = new stdClass();
      $obj->id = $data->id;
      $obj->text = '(' . $data->kd_aset . ') ' . $data->uraian;
      $json = json_encode((array) $obj);
      echo $json;
   }

   function getKdMasaManfaatToUpdate($id)
   {
      $data = $this->mReport->m_getKdMasaManfaatToUpdate($id);
      $obj = new stdClass();
      $obj->id = $data->id;
      $obj->text = '(' . $data->kode_penyusutan . ') ' . $data->uraian;
      $obj->masa_manfaat = $data->masa_manfaat;
      $json = json_encode((array) $obj);
      echo $json;
   }

   function getThnPerolehanToUpdate($id)
   {
      $data = $this->mReport->m_getThnPerolehanToUpdate($id);
      $obj = new stdClass();
      $obj->id = $data->id;
      $obj->text = $data->thn_perolehan;
      $json = json_encode((array) $obj);
      echo $json;
   }

   function getLabelInventarisToUpdate($id)
   {
      $data = $this->mReport->m_getLabelInventarisToUpdate($id);
      $obj = new stdClass();
      $obj->id = $data->id;
      $obj->text = '(' . $data->kode_label . ') ' . $data->nama_barang;
      $json = json_encode((array) $obj);
      echo $json;
   }

   function getSumberToUpdate($id)
   {
      $data = $this->mReport->m_getSumberToUpdate($id);
      $obj = new stdClass();
      $obj->id = $data->id;
      $obj->text = $data->sumber;
      $json = json_encode((array) $obj);
      echo $json;
   }

   public function editKKP()
   {
      $masa_manfaat = preg_replace("/[^0-9]/", "", $this->input->post('masa_manfaat'));
      $harga_satuan = rupiahstr($this->input->post('harga_satuan'));
      $penyusutan_per_tahun = $harga_satuan / $masa_manfaat;

      $jml = $this->input->post('jumlah');
      $jml_distinct = $this->input->post('jumlah_distinct');

      $where = [
         'date_created' => $this->input->post('get_date_created_for_update')
      ];
      $data = [
         'kkp_nama_barang' => $this->input->post('nama_barang'),
         'id_master_kode_aset' => $this->input->post('kdper'),
         'id_penyusutan' => $this->input->post('kd_penyusutan'),
         'id_thn_perolehan' => $this->input->post('th_perolehan'),
         'id_label_inventaris' => $this->input->post('label_inventaris'),
         'merk' => $this->input->post('merk'),
         'tipe' => $this->input->post('tipe'),
         'ukuran_cc' => $this->input->post('ukuran_cc'),
         'bahan' => $this->input->post('bahan'),
         'pabrik' => $this->input->post('pabrik'),
         'rangka' => $this->input->post('rangka'),
         'mesin' => $this->input->post('mesin'),
         'nopol' => $this->input->post('nopol'),
         'bpkb' => $this->input->post('bpkb'),
         'id_sumber' => $this->input->post('sumber'),
         'harga_satuan' => $harga_satuan,
         'penyusutan_per_tahun' => $penyusutan_per_tahun,
         'date_created' => $this->input->post('get_date_created_for_update'),
         'last_modify' => time(),
      ];
      if ($jml > $jml_distinct) {
         // $selisih = $jml - $jml_distinct;
         $last_index = $this->mReport->m_getLastIndex($where)->index_label;
         $data_selisih = [];
         for ($i = $jml_distinct; $i < $jml; $i++) {
            $row = [];
            $row['kkp_nama_barang'] = $this->input->post('nama_barang');
            $row['id_master_kode_aset'] = $this->input->post('kdper');
            $row['id_penyusutan'] = $this->input->post('kd_penyusutan');
            $row['id_thn_perolehan'] = $this->input->post('th_perolehan');
            $row['id_label_inventaris'] = $this->input->post('label_inventaris');
            $row['index_label'] = ++$last_index;
            $row['merk'] = $this->input->post('merk');
            $row['tipe'] = $this->input->post('tipe');
            $row['ukuran_cc'] = $this->input->post('ukuran_cc');
            $row['bahan'] = $this->input->post('bahan');
            $row['pabrik'] = $this->input->post('pabrik');
            $row['rangka'] = $this->input->post('rangka');
            $row['mesin'] = $this->input->post('mesin');
            $row['nopol'] = $this->input->post('nopol');
            $row['bpkb'] = $this->input->post('bpkb');
            $row['id_sumber'] = $this->input->post('sumber');
            $row['harga_satuan'] = $harga_satuan;
            $row['penyusutan_per_tahun'] = $penyusutan_per_tahun;
            $row['id_ruangan'] = 1;
            $row['date_created'] = $this->input->post('get_date_created_for_update');
            $row['last_modify'] = time();
            $data_selisih[] = $row;
         }
         if ($this->mReport->m_addSelisihKKP($data_selisih) and $this->mReport->m_updateKKP($where, $data)) { //update procces
            $message = [
               'status' => 'success',
               'info' => 'Data berhasil di perbarui'
            ];
         } else {
            $message['status'] = 'failed';
         }
         $this->output->set_content_type('application/json')->set_output(json_encode($message));
      } else if ($jml < $jml_distinct) {
         $selisih = $jml_distinct - $jml;

         $this->mReport->m_delSelisih($selisih, $where);
         if ($this->mReport->m_updateKKP($where, $data) > 0) { //update procces
            $message = [
               'status' => 'success',
               'info' => 'Data berhasil di perbarui'
            ];
         } else {
            $message['status'] = 'failed';
         }
         $this->output->set_content_type('application/json')->set_output(json_encode($message));
      } else {
         if ($this->mReport->m_updateKKP($where, $data) > 0) { //update procces
            $message = [
               'status' => 'success',
               'info' => 'Data berhasil di perbarui'
            ];
         } else {
            $message['status'] = 'failed';
         }
         $this->output->set_content_type('application/json')->set_output(json_encode($message));
      }
   }

   public function delKKP($id)
   {
      $where = [
         'date_created' => $id
      ];

      if ($this->mReport->m_delKKP($where) > 0) {
         $message = [
            'status' => 'success',
            'info' => 'Data berhasil dihapus!'
         ];
      } else {
         $message['status'] = 'failed';
      }
      $this->output->set_content_type('application/json')->set_output(json_encode($message));
   }


   // ALOKASI
   // ALOKASI
   // ALOKASI
   // ALOKASI
   // ALOKASI


   public function alokasi()
   {
      $this->load->model('mProfil');
      $email_login =  $this->session->userdata('email');
      $data = $this->mProfil->get_user_login($email_login);
      $data['tittle'] = 'Alokasi Aset';
      $this->load->view('temp/dash_header', $data);
      $this->load->view('report/alokasi');
      $this->load->view('temp/dash_footer');
   }

   public function getAllAlokasi()
   {
      $results = $this->mReport->m_getAllAlokasi();
      $data = [];
      foreach ($results as $r) {
         $row = array();
         $row['kkp_nama_barang'] = $r->kkp_nama_barang;
         $row['no_inventaris'] = [
            'inv' => $r->no_inventaris,
            'lbl' => $r->kode_label,
            'idx' => sprintf("%'.04d", $r->index_label),
         ];
         $row['thn_perolehan'] = $r->thn_perolehan;
         $row['merk'] = $r->merk;
         $row['tipe'] = $r->tipe;
         $row['ukuran_cc'] = $r->ukuran_cc;
         $row['bahan'] = $r->bahan;
         $row['pabrik'] = $r->pabrik;
         $row['rangka'] = $r->rangka;
         $row['mesin'] = $r->mesin;
         $row['nopol'] = $r->nopol;
         $row['bpkb'] = $r->bpkb;
         $row['alokasi'] = $r->ruangan;
         $row['kondisi'] = $r->kondisi;
         $row['act'] = '
         <button class="btn btn-sm btn-outline-primary" onclick="actAlokasi(' . "'" . $r->id . "','edit'" . '); "><i class="fas fa-pencil-alt"></i></button>
         <button class="btn btn-sm btn-outline-danger name" onclick="actAlokasi(' . "'" . $r->id . "','hapus'" . '); "><i class="fas fa-trash-alt"></i></button>
         ';
         $data[] = $row;
      }
      $output = array(
         "draw" => $_POST['draw'],
         "recordsTotal" => $this->mReport->count_all_data(),
         "recordsFiltered" => $this->mReport->count_filtered_data(),
         "data" => $data,
      );

      $this->output->set_content_type('application/json')->set_output(json_encode($output));
   }

   public function getIdEdit($id)
   {
      $where = [
         'id' => $id
      ];
      // $data = [
      //    'status' => 'success',
      //    'data' => $this->mReport->m_getIdEdit($where)
      // ];
      if ($this->mReport->m_getIdEdit($where)) {
         $json = [
            'status' => 'success',
            'data' => $this->mReport->m_getIdEdit($where)
         ];
      } else {
         $json = [
            'status' => 'failed',
            'info' => 'Terjadi kesalahan, muat ulang halaman!'
         ];
      }
      $this->output->set_content_type('application/json')->set_output(json_encode($json));
   }

   public function remoteRuangan()
   {
      $search = $this->input->POST('search');
      $results = $this->mReport->m_remoteRuangan($search);
      $data = [];
      foreach ($results as $row) {
         $data[] = [
            'id' => $row['id'],
            'text' => $row['ruangan']
         ];
      }
      $this->output->set_content_type('application/json')->set_output(json_encode($data));
   }

   function getRuanganToUpdate($id)
   {
      $data = $this->mReport->m_getRuanganToUpdate($id);
      $obj = new stdClass();
      $obj->id = $data->id;
      $obj->text = $data->ruangan;
      $json = json_encode((array) $obj);
      echo $json;
   }

   function editAlokasi()
   {
      $where = [
         'id' => $this->input->post('rowId')
      ];
      $data = [
         'id_ruangan' => $this->input->post('ruangan'),
         'index_label' => $this->input->post('label_index'),
         'kondisi' => $this->input->post('kondisi'),
         'last_modify' => time()
      ];

      if (!empty($_FILES['photo']['name'])) {
         $config['upload_path']   = './src/img/aset/';
         $config['allowed_types'] = 'gif|jpg|jpeg|png';
         $config['max_size']      = 10240;
         $config['encrypt_name']  = true;
         $this->load->library('upload', $config);

         if ($this->upload->do_upload('photo')) {
            $fileData = $this->upload->data();
            $data['photo'] = $fileData['file_name'];
         } else {
            $json = [
               'status' => 'failed',
               'info' => strip_tags($this->upload->display_errors())
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
            return;
         }
      }

      if ($this->mReport->m_editAlokasi($where, $data)) {
         $json = [
            'status' => 'success',
            'info' => 'Data berhasil diperbarui'
         ];
      } else {
         $json = [
            'status' => 'failed',
            'info' => 'Terjadi kesalahan, muat ulang halaman!'
         ];
      }
      $this->output->set_content_type('application/json')->set_output(json_encode($json));
   }

   public function delKkpAlokasi($id)
   {
      if ($this->mReport->m_delKkpAlokasi($id)) {
         $json = [
            'status' => 'success',
            'info' => 'Data berhasil dihapus'
         ];
      } else {
         $json = [
            'status' => 'failed',
            'info' => 'Terjadi kesalahan, periksa koneksi internet lalu muat ulang halaman!'
         ];
      }
      $this->output->set_content_type('application/json')->set_output(json_encode($json));
   }

   function _sumber()
   {
      return $this->db->get('sumber')->result_array();
   }

   public function getSumberJSON()
   {
      $json = $this->_sumber();
      $this->output->set_content_type('application/json')->set_output(json_encode($json));
   }

   function _sumberCount()
   {
      return $this->db->get('sumber')->num_rows();
   }

   public function rekap()
   {
      $this->load->model('mProfil');
      $email_login =  $this->session->userdata('email');
      $data = $this->mProfil->get_user_login($email_login);
      $data['tittle'] = 'Laporan Rekap Aset';
      $data['sumber'] = $this->_sumber();

      // var_dump($data['sumber']);die;

      $this->load->view('temp/dash_header', $data);
      $this->load->view('report/rekap');
      $this->load->view('temp/dash_footer', $data);
   }

   public function getAllRekap()
   {
      $optRekap = $this->input->post('opt_rekap');
      $postOptIdThn = $this->input->post('opt_id_thn');

      $results = $this->mReport->m_getAllRekap();
      $no = $_POST['start'];
      $data = [];
      foreach ($results as $r) {
         $row = [];
         $row[] = ++$no;
         $row[] = $r['kd_aset'];
         $row[] = $r['uraian'];
         $kdper = $r['id_master_kode_aset'];
         $query_sumber = $this->db->get('sumber')->result_array();

         $totalAllFromSumber = 0;
         foreach ($query_sumber as $key) {

            if (!empty($postOptIdThn) and $optRekap == 0) {
               $queryThnSelected = $this->db->select('thn_perolehan')->get_where('thn_perolehan', ['id' => $postOptIdThn])->row_array();
               $queryThnMin = $this->db->select_min('thn_perolehan')->get('thn_perolehan')->row_array();
               $thnSelected = (int) $queryThnSelected['thn_perolehan'];
               $thnMin = (int) $queryThnMin['thn_perolehan']; //TAHUN TERKECIL
               $thnTargetArr = [];
               for ($i = $thnMin; $i <= $thnSelected; $i++) {
                  array_push($thnTargetArr, $i);
               }
               $qGetIdThnSelected = $this->db->from('thn_perolehan')->where_in('thn_perolehan', $thnTargetArr)->get()->result_array();
               $idThnSelected = [];
               foreach ($qGetIdThnSelected as $value) {
                  array_push($idThnSelected, $value['id']);
               }
               // PROCCESS BELOW
               $sumEachSumber = $this->db->select('SUM(harga_satuan) as total')
                  ->where_in('id_thn_perolehan', $idThnSelected)
                  ->get_where('kkp', ['id_master_kode_aset' => $kdper, 'id_sumber' => $key['id']])
                  ->row()->total;
            } elseif (!empty($postOptIdThn) and $optRekap == 1) {
               $sumEachSumber = $this->db->select('SUM(harga_satuan) as total')
                  ->get_where('kkp', ['id_master_kode_aset' => $kdper, 'id_sumber' => $key['id'], 'id_thn_perolehan' => $postOptIdThn])
                  ->row()->total;
            } else {
               $sumEachSumber = $this->db->select('SUM(harga_satuan) as total')
                  ->get_where('kkp', ['id_master_kode_aset' => $kdper, 'id_sumber' => $key['id']])
                  ->row()->total;
            }


            $row[] = 'Rp ' . format_rupiah_kkp_table($sumEachSumber);
            $totalAllFromSumber += $sumEachSumber;
         }
         $row[] = 'Rp ' . format_rupiah_kkp_table($totalAllFromSumber);
         $data[] = $row;
      }
      array_walk_recursive($data, function (&$value) {
         $value = $value === 'Rp 0,00' ? '-' : $value;
      });
      $output = [
         "draw" => $_POST['draw'],
         "recordsTotal" => $this->mReport->count_all_data_rekap(),
         "recordsFiltered" => $this->mReport->count_filtered_data_rekap(),
         "data" => $data,
      ];
      $this->output->set_content_type('application/json')->set_output(json_encode($output));
   }


   public function penyusutan()
   {
      $this->load->model('mProfil');
      $email_login =  $this->session->userdata('email');
      $data = $this->mProfil->get_user_login($email_login);
      $data['tittle'] = 'Rekap Penyusutan';
      $data['tahun'] = $this->db->from('thn_perolehan')->order_by('thn_perolehan', 'DESC')->get()->result_array();


      $this->load->view('temp/dash_header', $data);
      $this->load->view('report/penyusutan');
      $this->load->view('temp/dash_footer', $data);
   }

   public function getAllPenyusutanAset()
   {
      $thnSelected = $this->input->post('thn_selected');
      $results = $this->mReport->m_getAllPenyusutanAset($thnSelected);
      $data = [];
      foreach ($results as $r) {
         $row = [];
         $row['nama_barang'] = $r['kkp_nama_barang'];
         $row['kdper'] = $r['kd_aset'];
         $row['uraian'] = $r['uraian'];
         $row['kd_penyusutan'] = $r['kode_penyusutan'];
         $row['masa_manfaat'] = $r['masa_manfaat'] . ' Tahun';
         $row['thn_perolehan'] = $r['thn_perolehan'];
         $row['sumber'] = $r['sumber'];
         $row['harga_satuan'] = 'Rp ' . format_rupiah_kkp_table($r['harga_satuan']);
         $row['penyusutan_per_tahun'] = 'Rp ' . format_rupiah_kkp_table($r['penyusutan_per_tahun']);

         $asetActive = $thnSelected - $r['thn_perolehan'] + 1;
         if ($r['masa_manfaat'] - $asetActive <= 0) {
            $asetActive = 0;
         } else {
            $asetActive = $r['masa_manfaat'] - $asetActive;
         }

         $nilaiAset = $asetActive * $r['penyusutan_per_tahun'];

         $row['nilai_aset'] = 'Rp ' . format_rupiah_kkp_table($nilaiAset);
         $data[] = $row;
      }

      // var_dump($data);die;

      $output = [
         "draw" => $_POST['draw'],
         "recordsTotal" => $this->mReport->count_all_data_penyusutan_aset($thnSelected),
         "recordsFiltered" => $this->mReport->count_filtered_data_penyusutan_aset($thnSelected),
         "data" => $data,
      ];
      $this->output->set_content_type('application/json')->set_output(json_encode($output));
   }

   // KIR - Kartu Inventaris Ruangan
   public function kir()
   {
      $this->load->model('mProfil');
      $email_login =  $this->session->userdata('email');
      $data = $this->mProfil->get_user_login($email_login);
      $data['tittle'] = 'KIR (Kartu Inventaris Ruangan)';
      $this->load->view('temp/dash_header', $data);
      $this->load->view('report/kir');
      $this->load->view('temp/dash_footer');
   }

   public function getAllKir()
   {
      $id_ruangan = $this->input->post('id_ruangan');
      $results = $this->mReport->m_getAllKir($id_ruangan);
      $data = [];
      foreach ($results as $r) {
         $row = array();
         $row['kkp_nama_barang'] = ucwords($r->kkp_nama_barang);
         $row['no_inventaris'] = [
            'inv' => $r->no_inventaris,
            'lbl' => $r->kode_label,
            'idx' => sprintf("%'.04d", $r->index_label),
         ];
         $row['thn_perolehan'] = $r->thn_perolehan;
         $row['merk'] = $r->merk;
         $row['tipe'] = $r->tipe;
         $row['ukuran_cc'] = $r->ukuran_cc;
         $row['bahan'] = $r->bahan;
         $row['kondisi'] = $r->kondisi;
         $row['photo'] = $r->photo;
         $data[] = $row;
      }
      $output = array(
         "draw" => $_POST['draw'],
         "recordsTotal" => $this->mReport->count_all_data_kir($id_ruangan),
         "recordsFiltered" => $this->mReport->count_filtered_data_kir($id_ruangan),
         "data" => $data,
      );

      $this->output->set_content_type('application/json')->set_output(json_encode($output));
   }

   public function getRuanganDetail($id)
   {
      $data = $this->mReport->m_getRuanganDetail($id);
      $this->output->set_content_type('application/json')->set_output(json_encode($data));
   }
}
