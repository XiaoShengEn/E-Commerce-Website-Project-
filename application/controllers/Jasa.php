<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jasa extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->database();
		$this->load->model('katalog_model');
		$this->load->model('pesanan_model');
	}

	public function index()
	{
		// Load URL helper
		$this->load->helper('url');

    $data = array(
    'title' => 'E.F.S.F. Builds',
    'pages' => 'landing/jasa',
	'getAllKatalog' => $this->katalog_model->get_all_katalog_landing()->result()
    );

		$this->load->view('landing/template/sites',$data);

	}


	public function pesan()
{
    $post = $this->input->post();

    $datetime = date("Y-m-d H:i:s");
    $fileName = date('Ymd') . '_' . uniqid();

    $data = array(
        'catalogue_id' => $post['id'],
        'name' => $post['name'],
        'email' => $post['email'],
        'phone_number' => $post['phone_number'],
        'nama_modelkit' => $post['nama_modelkit'],
        'metode_pengiriman' => $post['metode_pengiriman'],
        'status' => 'pending',
        'created_at' => $datetime
    );

    $upload = $this->_do_upload($fileName);
    if (!$upload) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Upload bukti transfer gagal!'
        ]);
        return;
    }

    $data['bukti_transfer'] = $upload;

    $insert = $this->pesanan_model->insert($data);

    if ($insert) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Pemesanan berhasil dikirim!'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Terjadi kesalahan saat menyimpan!'
        ]);
    }
}


private function _do_upload($fileName) {
    $config['file_name'] = $fileName;
    $config['upload_path'] = './assets/files/buktitransfer';
    $config['allowed_types'] = 'gif|jpg|jpeg|png';
    $config['max_size'] = 5000;

    $this->load->library('upload', $config);
    $this->upload->initialize($config);

    if (!$this->upload->do_upload('bukti_transfer')) {
        return false; // Jangan echo json dan exit langsung
    }

    return $this->upload->data('file_name');
}


public function cek_status_pesanan()
{
    $nohp = $this->input->post('nohp');
    $email = $this->input->post('email');

    $result = $this->pesanan_model->get_status_pesanan($nohp, $email);

    $data = array(
        'status_list' => $result,
        'nohp' => $nohp,
        'email' => $email,
        'title' => 'Catering Kita',
        'page' => 'landing/beranda',
        'getAllPaket' => $this->paket_model->get_all_paket_landing()->result()
    );

    $this->load->view('landing/template/sites', $data);
}

}

// public function pesan()
// {
//     $post = $this->input->post();

// $datetime = date("Y-m-d H:i:s");
//     $fileName = date('Ymd') . '_' . uniqid();

// $data = array(
//         'paket_id' => $post['id'],
//         'nama_pengguna' => $post['nama_pengguna'],
//         'no_telpon' => $post['no_telpon'],
//         'email' => $post['email'],
//         'nama_akun' => $post['nama_akun'],
//         'email_akun' => $post['email_akun'],
//         'password_akun' => $post['password_akun'],
//         'deskripsi' => $post['deskripsi'],
//         'status' => 'in_queue',
//         'created_at' => $datetime
//     );

// $upload = $this->_do_upload($fileName);
//     if (!$upload) {
//         redirect('Beranda/detail?id=' . $post['id'] . '&status=uploadgagal');
//     }

// $data['bukti_pembayaran'] = $upload;

// $insert = $this->pesanan_model->insert($data);

// if ($insert) {
//         redirect('Beranda/detail?id=' . $post['id'] . '&status=sukses');
//     } else {
//         redirect('Beranda/detail?id=' . $post['id'] . '&status=gagal');
//     }
// }

// }