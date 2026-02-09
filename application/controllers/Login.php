<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
	public function index()
	{
		$this->load->helper('url');
		$this->load->library('session');
		$this->load->view('/web/login');
	}
	 public function admin()
    {
       if($this->session->userdata('id')){
           redirect(base_url('/admin/index'));
       }else{
           $this->load->view('/web/login');
    }
}}