<?php
use Restserver\Libraries\REST_Controller;
defined('BASEPATH') OR exit ('No direct script access allowed');

require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Get_Mahasiswa extends REST_Controller{

    public function __construct(){
        parent::__construct();
        $this->load->model('Mahasiswa_model','mahasiswa');
    }

    public function index_get(){

        $npm = $this->get('npm');

        if($npm === null){
            $mahasiswa = $this->mahasiswa->getMahasiswa();
        }else{
            $mahasiswa = $this->mahasiswa->getMahasiswa($npm);
        }

        if($mahasiswa){
            $this->response([
                'status' => true,
                'data' => $mahasiswa
            ], REST_Controller::HTTP_OK);
        }else{
            $this->response([
                'status' => false,
                'message' => 'NPM not found'
            ], REST_Controller::HTTP_OK);
        }
    }
}