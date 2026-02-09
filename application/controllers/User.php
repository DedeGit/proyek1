<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct()
{
    parent::__construct();
    #load_library dan helper yang dibutuhkan
    $this->load->library(array('table','form_validation'));
    $this->load->helper(array('form','url'));
    $this->load->model('Login_user','',TRUE);
    $this->load->library('session');
    $this->load->helper('date');
}
public function login() {
        $this->load->model('Login_user');
//          ambil detail data
            $result = $this->Login_user->data_login($this->input->post('username'), MD5($this->input->post('password')));

            if ($result) {
            $data = array();
            foreach($result as $row) {
                //create the session
                $data = array(
                    'ID' => $row->id_user,
                    'NAMA'=>$row->nama_user,
                    'USERNAME'=>$row->username,
                    'PSWD'=>$row->password,
                    'PW'=>$row->pw,
                    'EMAIL' => $row->email,
                    'FOTO' => $row->foto_user,
                );
//            redirect ke halaman sukses
            $this->session->set_userdata($data);
            redirect('User');
            }
             return TRUE;
            
        } else {
            echo "<script>alert('Kesalahan Login!! Anda Yakin Admin Aplikasi Ini?');history.go(-1);</script>";
//            tampilkan pesan error
                 $data['error'] = 'Invalid Username/Password!';
                 $this->load->view('/web/login', $data);
        }
    }

    public  function logout() {
        $this->session->sess_destroy();
        
        redirect('Welcome');
    }
    
    public function index()
    {

        $data=array(
            'data_ak'=>$this->Login_user->hitungstatusak(),
            'data_kk' =>$this->Login_user->hitungstatuskk(),
            'data_pd' =>$this->Login_user->hitungstatuspd(),
            'data_sktm' =>$this->Login_user->hitungstatussktm(),
            'data_tak'=>$this->Login_user->hitungstatusTak(),
            'data_tkk' =>$this->Login_user->hitungstatusTkk(),
            'data_tpd' =>$this->Login_user->hitungstatusTpd(),
            'data_tsktm' =>$this->Login_user->hitungstatusTsktm(),
 
        );
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->view('/admin/index',$data);
     
    }
}