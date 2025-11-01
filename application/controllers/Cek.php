<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cek extends CI_Controller {

	public function index()
	{
		// Load URL helper
		$this->load->helper('url');

    $data = array(
    'title' => 'E.F.S.F. Builds',
    'pages' => 'landing/cek'
    );

		$this->load->view('landing/template/sites',$data);

	}
}