<?php
use Restserver\Libraries\REST_Controller;

defined('BASEPATH') or exit('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Delete_Mahasiswa extends REST_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model', 'mahasiswa');
    }

    public function index_delete()
    {
        $npm = $this->delete('npm');

        if ($npm === null) {
            $this->response([
                'status'  => false,
                'message' => 'NPM kosong, masukkan NPM'
            ], REST_Controller::HTTP_BAD_REQUEST);
        } else {
            if ($this->mahasiswa->deleteMahasiswa($npm) > 0) {
                $this->response([
                    'status'  => true,
                    'npm'     => $npm,
                    'message' => 'berhasil dihapus'
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status'  => false,
                    'message' => 'NPM tidak ditemukan'
                ], REST_Controller::HTTP_BAD_REQUEST);
            }
        }
    }
}