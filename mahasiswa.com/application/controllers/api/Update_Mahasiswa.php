<?php
use Restserver\Libraries\REST_Controller;

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Update_Mahasiswa extends REST_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model', 'mahasiswa');
    }

    public function index_put()
    {
        $npm = $this->put('npm');

        $data = [
            'nama'   => $this->put('nama'),
            'alamat' => $this->put('alamat'),
            'nilai'  => $this->put('nilai')
        ];

        if ($this->mahasiswa->updateMahasiswa($data, $npm) > 0) {
            $this->response([
                'status'  => true,
                'message' => 'data mahasiswa berhasil diubah'
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status'  => false,
                'message' => 'data mahasiswa gagal diubah'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }
}