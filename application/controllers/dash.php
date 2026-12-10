<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dash extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        require_permission('master');

        $this->load->library('form_validation');
        $this->load->model('mDash');
    }

    public function index()
    {
        $this->load->model('mProfil');
        $email_login =  $this->session->userdata('email');
        $data = $this->mProfil->get_user_login($email_login);
        $data['tittle'] = 'Master Data';
        $this->load->view('temp/dash_header', $data);
        $this->load->view('dash/index');
    }

    public function getAllSumber()
    {
        $results = $this->mDash->m_getAllSumber();
        $data = [];
        $no = 0;
        foreach ($results as $result) {
            $row = array();
            $row[] = ++$no;
            $row[] = $result->sumber;
            $row[] = '<a href="#"><i class="fas fa-trash-alt text-danger" onclick="delSumber(' . "'" . $result->id . "'" . '); return false"></i></a>';
            $data[] = $row;
        }
        $output = array(
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function addSumber()
    {
        $this->form_validation->set_rules('sumber', 'Sumber', 'required|trim|is_unique[sumber_dana.sumber]');

        if ($this->form_validation->run() == false) {
            $json = [
                'status' => 'error',
                'pesan' => validation_errors(' ', ' ')
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
        } else {
            $data = [
                'sumber' => $this->input->post('sumber')
            ];
            $result = $this->mDash->m_addSumber($data);
            if ($result > 0) {
                $json = [
                    'status' => 'success',
                    'pesan' => 'Sumber dana berhasil ditambahkan'
                ];
            } else {
                $json = [
                    'status' => 'error',
                    'pesan' => 'Sumber dana gagal ditambahkan'
                ];
            }
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
        }
    }

    public function delSumber()
    {
        $where = [
            'id' => $this->uri->segment(3)
        ];
        $result = $this->mDash->m_delSumber($where);
        if ($result > 0) {
            $json = [
                'status' => 'success',
                'pesan' => 'Sumber dana berhasil dihapus'
            ];
        } else {
            $json = [
                'status' => 'error',
                'pesan' => 'Sumber dana gagal dihapus'
            ];
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($json));
    }

    public function getAllKdPer()
    {
        $results = $this->mDash->m_getAllKdPer();
        $data = [];
        $no = 0;
        foreach ($results as $result) {
            $row = array();
            $row[] = ++$no;
            $row[] = $result->kd_aset;
            $row[] = $result->uraian;
            $row[] = '<a href="#"><i class="fas fa-trash-alt text-danger" onclick="delKdPer(' . "'" . $result->id . "'" . '); return false"></i></a>';
            $data[] = $row;
        }
        $output = array(
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function addKdPer()
    {
        $this->form_validation->set_rules('kdAset', 'Kode Aset', 'required|trim|is_unique[kd_persediaan.kd_aset]|max_length[10]');
        $this->form_validation->set_rules('namaAset', 'Nama Aset', 'required|trim|is_unique[kd_persediaan.uraian]|max_length[100]');

        if ($this->form_validation->run() == false) {
            $json = [
                'status' => 'error',
                'pesan' => validation_errors(' ', ' ')
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
        } else {
            $data = [
                'kd_aset' => $this->input->post('kdAset'),
                'uraian' => $this->input->post('namaAset')
            ];
            $result = $this->mDash->m_addKdPer($data);
            if ($result > 0) {
                $json = [
                    'status' => 'success',
                    'pesan' => 'Data Kode persediaan berhasil ditambahkan'
                ];
            } else {
                $json = [
                    'status' => 'error',
                    'pesan' => 'Data Kode persediaan gagal ditambahkan'
                ];
            }
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
        }
    }

    public function delKdPer()
    {
        $where = [
            'id' => $this->uri->segment(3)
        ];
        $result = $this->mDash->m_delKdPer($where);
        if ($result > 0) {
            $json = [
                'status' => 'success',
                'pesan' => 'Kode persediaan berhasil dihapus'
            ];
        } else {
            $json = [
                'status' => 'error',
                'pesan' => 'Kode persediaan gagal dihapus'
            ];
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($json));
    }

    public function getAllMasaManfaat()
    {
        $results = $this->mDash->m_getAllMasaManfaat();
        $data = [];
        $no = 0;
        foreach ($results as $result) {
            $row = array();
            $row[] = ++$no;
            $row[] = $result->kode_penyusutan;
            $row[] = $result->uraian;
            $row[] = $result->masa_manfaat;
            $row[] = '<a href="#"><i class="fas fa-trash-alt text-danger" onclick="delMasaManfaat(' . "'" . $result->id . "'" . '); return false"></i></a>';
            $data[] = $row;
        }
        $output = array(
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function addMasaManfaat()
    {
        $this->form_validation->set_rules('kodePenyusutan', 'Kode Penyusutan', 'required|trim|is_unique[penyusutan.kode_penyusutan]|max_length[10]');
        $this->form_validation->set_rules('uraian', 'Nama Aset', 'required|trim|is_unique[penyusutan.uraian]|max_length[100]');
        $this->form_validation->set_rules('masaManfaat', 'Masa Manfaat', 'required|trim|numeric|max_length[2]');

        if ($this->form_validation->run() == false) {
            $json = [
                'status' => 'error',
                'pesan' => validation_errors(' ', ' ')
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
        } else {
            $data = [
                'kode_penyusutan' => $this->input->post('kodePenyusutan'),
                'uraian' => $this->input->post('uraian'),
                'masa_manfaat' => $this->input->post('masaManfaat')
            ];
            $result = $this->mDash->m_addMasaManfaat($data);
            if ($result > 0) {
                $json = [
                    'status' => 'success',
                    'pesan' => 'Data masa manfaat berhasil ditambahkan'
                ];
            } else {
                $json = [
                    'status' => 'error',
                    'pesan' => 'Data masa manfaat gagal ditambahkan'
                ];
            }
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
        }
    }

    public function delMasaManfaat()
    {
        $where = [
            'id' => $this->uri->segment(3)
        ];
        $result = $this->mDash->m_delMasaManfaat($where);
        if ($result > 0) {
            $json = [
                'status' => 'success',
                'pesan' => 'Masa manfaat berhasil dihapus'
            ];
        } else {
            $json = [
                'status' => 'error',
                'pesan' => 'Masa manfaat gagal dihapus'
            ];
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($json));
    }

    public function getAllKodeInventaris()
    {
        $results = $this->mDash->m_getAllKodeInventaris();
        $data = [];
        $no = 0;
        foreach ($results as $result) {
            $row = array();
            $row[] = ++$no;
            $row[] = $result->kode_label;
            $row[] = $result->nama_barang;
            $row[] = '<a href="#"><i class="fas fa-trash-alt text-danger" onclick="delKodeInventaris(' . "'" . $result->id . "'" . '); return false"></i></a>';
            $data[] = $row;
        }
        $output = array(
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function addKodeInventaris()
    {
        $this->form_validation->set_rules('kodeInventaris', 'Kode Inventaris', 'required|trim|is_unique[label_inv.kode_label]|max_length[10]');
        $this->form_validation->set_rules('namaBarang', 'Nama Barang', 'required|trim|is_unique[label_inv.nama_barang]|max_length[100]');

        if ($this->form_validation->run() == false) {
            $json = [
                'status' => 'error',
                'pesan' => validation_errors(' ', ' ')
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
        } else {
            $data = [
                'kode_label' => $this->input->post('kodeInventaris'),
                'nama_barang' => $this->input->post('namaBarang')
            ];
            $result = $this->mDash->m_addKodeInventaris($data);
            if ($result > 0) {
                $json = [
                    'status' => 'success',
                    'pesan' => 'Data kode inventaris berhasil ditambahkan'
                ];
            } else {
                $json = [
                    'status' => 'error',
                    'pesan' => 'Data kode inventaris gagal ditambahkan'
                ];
            }
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
        }
    }

    public function delKodeInventaris()
    {
        $where = [
            'id' => $this->uri->segment(3)
        ];
        $result = $this->mDash->m_delKodeInventaris($where);
        if ($result > 0) {
            $json = [
                'status' => 'success',
                'pesan' => 'Kode inventaris berhasil dihapus'
            ];
        } else {
            $json = [
                'status' => 'error',
                'pesan' => 'Kode inventaris gagal dihapus'
            ];
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($json));
    }

    public function getAllLokasi()
    {
        $results = $this->mDash->m_getAllLokasi();
        $data = [];
        $no = 0;
        foreach ($results as $result) {
            $row = array();
            $row[] = ++$no;
            $row[] = $result->ruangan;
            $row[] = $result->gedung;
            $row[] = $result->karu;
            $row[] = '<a href="#"><i class="fas fa-trash-alt text-danger" onclick="delLokasi(' . "'" . $result->id . "'" . '); return false"></i></a>';
            $data[] = $row;
        }
        $output = array(
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function addLokasi()
    {
        $this->form_validation->set_rules('ruangan', 'Ruangan', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('gedung', 'Gedung', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('penanggungJawab', 'Penanggung Jawab', 'required|trim|max_length[100]');

        if ($this->form_validation->run() == false) {
            $json = [
                'status' => 'error',
                'pesan' => validation_errors(' ', ' ')
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
        } else {
            $data = [
                'ruangan' => $this->input->post('ruangan'),
                'gedung' => $this->input->post('gedung'),
                'karu' => $this->input->post('penanggungJawab')
            ];
            $result = $this->mDash->m_addLokasi($data);
            if ($result > 0) {
                $json = [
                    'status' => 'success',
                    'pesan' => 'Data lokasi berhasil ditambahkan'
                ];
            } else {
                $json = [
                    'status' => 'error',
                    'pesan' => 'Data lokasi gagal ditambahkan'
                ];
            }
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
        }
    }

    public function delLokasi()
    {
        $where = [
            'id' => $this->uri->segment(3)
        ];
        $result = $this->mDash->m_delLokasi($where);
        if ($result > 0) {
            $json = [
                'status' => 'success',
                'pesan' => 'Lokasi berhasil dihapus'
            ];
        } else {
            $json = [
                'status' => 'error',
                'pesan' => 'Lokasi gagal dihapus'
            ];
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($json));
    }

    public function getAllTahunPerolehan()
    {
        $results = $this->mDash->m_getAllTahunPerolehan();
        $data = [];
        $no = 0;
        foreach ($results as $result) {
            $row = array();
            $row[] = ++$no;
            $row[] = $result->thn_perolehan;
            $row[] = '<a href="#"><i class="fas fa-trash-alt text-danger" onclick="delTahunPerolehan(' . "'" . $result->id . "'" . '); return false"></i></a>';
            $data[] = $row;
        }
        $output = array(
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function addTahunPerolehan()
    {
        $this->form_validation->set_rules('tahunPerolehan', 'Tahun Perolehan', 'required|trim|is_unique[thn_perolehan.thn_perolehan]|numeric|max_length[4]');

        if ($this->form_validation->run() == false) {
            $json = [
                'status' => 'error',
                'pesan' => validation_errors(' ', ' ')
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
        } else {
            $data = [
                'thn_perolehan' => $this->input->post('tahunPerolehan')
            ];
            $result = $this->mDash->m_addTahunPerolehan($data);
            if ($result > 0) {
                $json = [
                    'status' => 'success',
                    'pesan' => 'Tahun perolehan berhasil ditambahkan'
                ];
            } else {
                $json = [
                    'status' => 'error',
                    'pesan' => 'Tahun perolehan gagal ditambahkan'
                ];
            }
            $this->output->set_content_type('application/json')->set_output(json_encode($json));
        }
    }

    public function delTahunPerolehan()
    {
        $where = [
            'id' => $this->uri->segment(3)
        ];
        $result = $this->mDash->m_delTahunPerolehan($where);
        if ($result > 0) {
            $json = [
                'status' => 'success',
                'pesan' => 'Tahun perolehan berhasil dihapus'
            ];
        } else {
            $json = [
                'status' => 'error',
                'pesan' => 'Tahun perolehan gagal dihapus'
            ];
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($json));
    }
}
