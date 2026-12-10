<?php
defined('BASEPATH') or exit('No direct script access allowed');

class db_backup extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        require_permission('user_management');
    }

    public function backup()
    {
        // date_default_timezone_set("Asia/Jakarta"); // set waktu sesuai lokasi

        $this->load->dbutil();
        $pref = [
            'format' => 'zip',
            'filename' => 'timbangmerah.sql',
            'add_drop' => TRUE,
            'add_insert' => TRUE,
            'newline' => '\n',
            'foreign_key_checks' => FALSE
        ];

        $backup     = $this->dbutil->backup($pref);
        $db_name    = 'backup' . date("YmdHis") . '.zip'; // nama backup dalam bentuk zip
        $save       = './backup/' . $db_name; //folder tempat database disimpan

        $this->load->helper('file'); // load helper file
        write_file($save, $backup);

        $this->load->helper("download"); // load helper download
        force_download($db_name, $backup);
    }
}
