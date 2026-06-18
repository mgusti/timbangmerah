<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dash extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('email')) {
        } else {
            redirect('auth');
        }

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
            "data" => $data,
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function addSumber()
    {
        $data = [
            'sumber' => $this->input->post('sumber')
        ];
        $insert = $this->mDash->m_addSumber($data);

        $this->session->set_flashdata('pesan', 'tambah');
        redirect('dash');
    }

    // Kode aset

    public function getKodeAset()
    {
        $results = $this->mDash->m_getKodeAset();
        $data = [];
        $no = $_POST['start'];
        foreach ($results as $result) {
            $row = array();
            $row[] = ++$no;
            $row[] = $result->kd_aset;
            $row[] = $result->uraian;
            $row[] = '
            <a href="#"><i class="far fa-edit text-primary" onclick="byid(' . "'" . $result->id . "','edit'" . '); return false"></i></a> |
            <a href="#"><i class="fas fa-trash-alt text-danger" onclick="byid(' . "'" . $result->id . "','delete'" . '); return false"></i></a>
            ';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->mDash->count_all_data(),
            "recordsFiltered" => $this->mDash->count_filtered_data(),
            "data" => $data,
        );

        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function addKodeAset()
    {
        $data = [
            'kd_aset' => $this->input->post('kdAset'),
            'uraian' => htmlspecialchars($this->input->post('uraian'))
        ];

        if ($this->mDash->m_addKodeAset($data) > 0) {
            $message['status'] = 'success';
        } else {
            $message['status'] = 'failed';
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($message));
    }

    public function byid($id)
    {
        $data = $this->mDash->getDataById($id);
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }

    public function updateKodeAset()
    {
        $data = [
            'kd_aset' => $this->input->post('kdAset'),
            'uraian' => htmlspecialchars($this->input->post('uraian'))
        ];

        if ($this->mDash->m_updateKodeAset(array('id' => $this->input->post('id')), $data) > 0) {
            $message['status'] = 'success';
        } else {
            $message['status'] = 'failed';
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($message));
    }

    public function delete($id)
    {
        if ($this->mDash->m_deleteKodeAset($id) > 0) {
            $message['status'] = 'success';
        } else {
            $message['status'] = 'failed';
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($message));
    }


    public function addSumberDana()
    {
        $data = [
            'sumber' => strtoupper($this->input->post('sumber'))
        ];

        if ($this->mDash->m_addSumber($data) > 0) {
            $message['status'] = 'success';
        } else {
            $message['status'] = 'failed';
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($message));
    }

    public function delSumber($id)
    {
        if ($this->mDash->m_delSumber($id) > 0) {
            $message['status'] = 'success';
        } else {
            $message['status'] = 'failed';
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($message));
    }



    // GEDUNG
    public function getAllGedung()
    {
        $results = $this->mDash->m_getAllGedung();
        $data = [];
        foreach ($results as $r) {
            $row = array();
            $row['gedung'] = ucwords($r->gedung);
            $row['act'] = '<a href="#"><i class="fas fa-trash-alt text-danger" onclick="delGedung(' . $r->id . '); return false"></i></a>';
            $data[] = $row;
        }
        $output = array(
            "data" => $data,
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function addGedung()
    {
        $data = [
            'gedung' => $this->input->post('gedung')
        ];

        if ($this->mDash->m_addGedung($data) > 0) {
            $json = [
                'status' => 'success',
                'info' => 'Data baru berhasil ditambahkan'
            ];
        } else {
            $json = [
                'status' => 'failed',
            ];
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($json));
    }

    public function delGedung()
    {
        $id = $this->input->post('id');
        if ($this->mDash->m_delGedung($id) > 0) {
            $json = [
                'status' => 'success',
                'info' => 'Data baru berhasil dihapus'
            ];
        } else {
            $json = [
                'status' => 'failed',
            ];
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($json));
    }


    // RUANGAN

    public function getAllRuangan()
    {
        $results = $this->mDash->m_getAllRuangan();
        $data = [];
        foreach ($results as $result) {
            $row = array();
            $row[] = ucwords($result->ruangan);
            $row[] = ucwords($result->gedung);
            $row[] = ucwords($result->karu);
            $row[] = '
            <a href="#"><i class="far fa-edit text-primary" onclick="actRuangan(' . "'" . $result->id . "','edit'" . '); return false"></i></a> |
            <a href="#"><i class="fas fa-trash-alt text-danger" onclick="actRuangan(' . "'" . $result->id . "','hapus'" . '); return false"></i></a>
            ';
            $data[] = $row;
        }
        $output = array(
            "data" => $data,
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function remoteGedung()
    {
        $search = $this->input->POST('search');
        $results = $this->mDash->m_remoteGedung($search);
        $data = [];
        foreach ($results as $row) {
            $data[] = [
                'id' => ucwords($row['id']),
                'text' => ucwords($row['gedung'])
            ];
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }

    public function addRuangan()
    {
        $data = [
            'ruangan' => $this->input->post('nama_ruangan'),
            'karu' => $this->input->post('kepala_ruangan'),
            'id_gedung' => $this->input->post('id_gedung'),
        ];


        if ($this->mDash->m_addRuangan($data) > 0) {
            $json = [
                'status' => 'success',
                'info' => 'Data baru berhasil ditambahkan'
            ];
        } else {
            $json = [
                'status' => 'failed',
            ];
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($json));
    }


    public function getIdRuangan($id)
    {
        $data = $this->mDash->getDataRuanganById($id);
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }


    function getGedungToUpdate($id)
    {
        $data = $this->mDash->m_getGedungToUpdate($id);
        $obj = new stdClass();
        $obj->id = $data->id;
        $obj->text = ucwords($data->gedung);
        $json = json_encode((array) $obj);
        echo $json;
    }

    function editRuangan()
    {
        $where = [
            'id' => $this->input->post('id_ruangan')
        ];

        $data = [
            'ruangan' => $this->input->post('nama_ruangan'),
            'karu' => $this->input->post('kepala_ruangan'),
            'id_gedung' => $this->input->post('id_gedung'),
        ];

        if ($this->mDash->m_editRuangan($where, $data) > 0) {
            $json = [
                'status' => 'success',
                'info' => 'Data berhasil perbarui'
            ];
        } else {
            $json = [
                'status' => 'failed',
            ];
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($json));
    }


    public function delRuangan($id)
    {
        if ($this->mDash->m_delRuangan($id) > 0) {
            $message['status'] = 'success';
        } else {
            $message['status'] = 'failed';
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($message));
    }

    // PENYUSUTAN
    function getAllPenyusutan()
    {
        $results = $this->mDash->m_getAllPenyusutan();
        foreach ($results as $result) {
            $row = array();
            $row[] = $result->id;
            $row[] = $result->kode_penyusutan;
            $row[] = $result->uraian;
            $row[] = $result->kategori;
            $row[] = $result->masa_manfaat . ' Tahun';
            $row[] = '
            <a href="#"><i class="far fa-edit text-primary" onclick="actPenyusutan(' . "'" . $result->id . "','edit'" . '); return false"></i></a> |
            <a href="#"><i class="fas fa-trash-alt text-danger" onclick="actPenyusutan(' . "'" . $result->id . "','hapus'" . '); return false"></i></a>
            ';
            $data[] = $row;
        }
        $output = array(
            "data" => $data,
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    function addPenyusutan()
    {
        $data = [
            'kode_penyusutan' => $this->input->post('kode_penyusutan'),
            'uraian' => $this->input->post('uraian_penyusutan'),
            'kategori' => $this->input->post('kategori'),
            'masa_manfaat' => $this->input->post('masa_manfaat')
        ];

        if ($this->mDash->m_addPenyusutan($data) > 0) {
            $message['status'] = 'success';
        } else {
            $message['status'] = 'failed';
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($message));
    }

    function getIdPenyusutan($id)
    {
        $data = $this->mDash->getPenyusutanById($id);
        if ($data) {
            $json = [
                'status' => 'success',
                'data' => $data
            ];
        } else {
            $json = 'failed';
        }

        echo json_encode($json);
    }

    function editPenyusutan()
    {
        $where = [
            'id' => $this->input->post('id_penyusutan')
        ];
        $data = [
            'id' => $this->input->post('id_penyusutan'),
            'kode_penyusutan' => $this->input->post('kode_penyusutan'),
            'uraian' => htmlspecialchars($this->input->post('uraian_penyusutan')),
            'kategori' => htmlspecialchars($this->input->post('kategori')),
            'masa_manfaat' => $this->input->post('masa_manfaat')
        ];

        if ($this->mDash->m_updatePenyusutan($where, $data) > 0) {
            $message['status'] = 'success';
        } else {
            $message['status'] = 'failed';
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($message));
    }

    function delPenyusutan($id)
    {
        if ($this->mDash->m_delPenyusutan($id) > 0) {
            $message['status'] = 'success';
        } else {
            $message['status'] = 'failed';
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($message));
    }

    // Label Barang
    function getAllLabelBarang()
    {
        $results = $this->mDash->m_getAllLabelBarang();
        $data = [];
        $no = $_POST['start'];
        foreach ($results as $result) {
            $row = array();
            $row[] = ++$no;
            $row[] = $result->kode_label;
            $row[] = $result->nama_barang;
            $row[] = $result->kategori;
            $row[] = '
            <a href="#"><i class="far fa-edit text-primary" onclick="actLabelBarang(' . "'" . $result->id . "','edit'" . '); return false"></i></a> |
            <a href="#"><i class="fas fa-trash-alt text-danger" onclick="actLabelBarang(' . "'" . $result->id . "','hapus'" . '); return false"></i></a>
            ';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->mDash->count_all_data_label_barang(),
            "recordsFiltered" => $this->mDash->count_filtered_data_label_barang(),
            "data" => $data,
        );

        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    function addLabelBarang()
    {
        $data = [
            'kode_label' => $this->input->post('kode_label'),
            'nama_barang' => $this->input->post('nama_barang'),
            'kategori' => $this->input->post('kategori_barang')
        ];

        if ($this->mDash->m_addlabelBarang($data) > 0) {
            $message['status'] = 'success';
        } else {
            $message['status'] = 'failed';
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($message));
    }

    public function getIdLabelBarang($id)
    {

        $data = $this->mDash->getLabelBarangById($id);
        if ($data) {
            $json = [
                'status' => 'success',
                'data' => $data
            ];
        } else {
            $json = 'failed';
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($json));
    }

    public function editLabelBarang()
    {
        $where = [
            'id' => $this->input->post('id_label_barang')
        ];
        $data = [
            'id' => $this->input->post('id_label_barang'),
            'kode_label' => $this->input->post('kode_label'),
            'nama_barang' => $this->input->post('nama_barang'),
            'kategori' => $this->input->post('kategori_barang')
        ];

        if ($this->mDash->m_updateLabelBarang($where, $data) > 0) {
            $message['status'] = 'success';
        } else {
            $message['status'] = 'failed';
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($message));
    }

    public function delLabelBarang($id)
    {
        if ($this->mDash->m_delLabelBarang($id) > 0) {
            $message['status'] = 'success';
        } else {
            $message['status'] = 'failed';
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($message));
    }

    // Nomor Inventaris
    public function getAllNoInventaris()
    {
        $results = $this->mDash->m_getAllNoInventaris();
        foreach ($results as $result) {
            $row = array();
            $row['th_perolehan'] = $result->thn_perolehan;
            $row['no_inventaris'] = $result->no_inventaris;
            $row['act'] = '<a href="#"><i class="fas fa-trash-alt text-danger" onclick="delNoInventaris(' . "'" . $result->id . "'" . '); return false"></i></a>';
            $data[] = $row;
        }
        $output = array(
            "data" => $data,
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function addNoInventaris()
    {
        $data = [
            'thn_perolehan' => $this->input->post('th_perolehan'),
            'no_inventaris' => '12.05.10.07.02.' . $this->input->post('th_perolehan') . '.01'
        ];

        if ($this->mDash->m_addNoInventaris($data) > 0) {
            $message['status'] = 'success';
        } else {
            $message['status'] = 'failed';
        }

        $this->output->set_content_type('application/json')->set_output(json_encode($message));
    }

    public function delNoInventaris($id)
    {
        if ($this->mDash->m_delNoInventaris($id) > 0) {
            $message['status'] = 'success';
        } else {
            $message['status'] = 'failed';
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($message));
    }
}
