<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kir extends CI_Controller
{
   public function __construct()
   {
      parent::__construct();
      $this->load->model('mReport');
   }

   public function ruangan($id = null)
   {
      if (empty($id) || !is_numeric($id)) {
         show_404();
         return;
      }

      $ruangan = $this->mReport->m_getRuanganDetail($id);
      if (!$ruangan) {
         show_404();
         return;
      }

      $data['tittle'] = 'KIR - ' . $ruangan->ruangan;
      $data['ruangan'] = $ruangan;
      $data['items'] = $this->mReport->m_getAsetByRuangan($id);
      $this->load->view('kir/ruangan', $data);
   }
}
