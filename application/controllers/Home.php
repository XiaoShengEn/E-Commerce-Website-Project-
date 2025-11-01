<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('katalog_model');
    }

	public function index()
	{
		// Load URL helper
		$this->load->helper('url');

    $data = array(
    'title' => 'E.F.S.F. Builds',
    'pages' => 'landing/home'
    );

		$this->load->view('landing/template/sites',$data);

	}
}