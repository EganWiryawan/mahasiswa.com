<?php
use Restserver\Libraries\REST_Controller;

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Insert_Mahasiswa extends REST_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model', 'mahasiswa');
    }

    public function index_post()
    {
        $data = [
            'npm'    => $this->post('npm'),
            'nama'   => $this->post('nama'),
            'alamat' => $this->post('alamat'),
            'nilai'  => $this->post('nilai')
        ];

        if ($this->mahasiswa->insertMahasiswa($data) > 0) {
            $this->response([
                'status'  => true,
                'message' => 'input mahasiswa berhasil'
            ], REST_Controller::HTTP_CREATED);
        } else {
            $this->response([
                'status'  => false,
                'message' => 'input mahasiswa gagal'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }
}