<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Find extends CI_Controller
{
   public function __construct()
   {
      parent::__construct();
      if ($this->session->userdata('email')) {
      } else {
         redirect('auth');
      }

      $this->load->model('mFind');
      // $this->load->library('form_validation');
      // $this->load->helper('rupiah');
   }


   public function index()
   {
      $this->load->model('mProfil');
      $email_login =  $this->session->userdata('email');
      $data = $this->mProfil->get_user_login($email_login);
      $data['tittle'] = 'Temukan Aset';
      $this->load->view('temp/dash_header', $data);
      $this->load->view('find');
      $this->load->view('temp/dash_footer');
   }

   public function hasil()
   {
      $thn =  $this->input->post('thn');
      $keyword = $this->input->post('keyword');
      $kat = $this->input->post('kat');
      
      $findResult = $this->mFind->m_hasil($thn, $keyword, $kat);

      $data = [];
      foreach ($findResult as $r) {
         $row = array();
         $row['kkp_nama_barang'] = ucwords($r->kkp_nama_barang);
         $row['date_created'] = date('d-m-Y H:i', $r->date_created);
         $row['no_inventaris'] = $r->no_inventaris;
         $row['label'] = $r->kode_label . '(' . sprintf("%'04d", $r->index_label) . ')';
         if ($r->id_ruangan == '1') {
            $row['alokasi'] = ucwords($r->ruangan);
         } else {
          $row['alokasi'] = ucwords($r->ruangan) . ' (' . ucwords($r->gedung) . ')';
          }
          $row['photo'] = $r->photo;
          $data[] = $row;
      }

      $json = [
         'count' => count($findResult),
         'data' => $data
      ];
      $this->output->set_content_type('application/json')->set_output(json_encode($json));

      // $this->load->view('hasil');
   }
}
