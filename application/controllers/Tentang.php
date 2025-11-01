<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tentang extends CI_Controller {

	public function index()
	{
		// Load URL helper
		$this->load->helper('url');

    $data = array(
    'title' => 'E.F.S.F. Builds',
    'pages' => 'landing/tentang'
    );

		$this->load->view('landing/template/sites',$data);

	}
}