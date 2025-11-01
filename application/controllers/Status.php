<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Status extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Pesanan_model');
    }

    public function cek() {
        $nama_modelkit = $this->input->post('nama_modelkit');
        $email = $this->input->post('email');

        $pesanan = $this->Pesanan_model->get_status_by_user($nama_modelkit, $email);

        if ($pesanan) {
            echo json_encode(['success' => true, 'status' => $pesanan->status]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan.']);
        }
    }
}