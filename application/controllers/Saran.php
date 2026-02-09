<?php
class Saran extends CI_Controller{
    function __construct(){
        parent::__construct();
                
        $this->load->model('Saran_model');
       // $this->load->library('upload');
        $this->load->helper(array('form', 'url', 'html'));
        $this->load->library('pagination'); 
        $this->load->library('upload','table');

    }
    function index(){
      
      $data['model'] = $this->Saran_model->view(); // Panggil fungsi view() yang ada di model 
    
    $this->load->view('admin/saran', $data);
    }


function simpanedit($id){
    $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');
 
    if ($this->form_validation->run() == FALSE) {
      $this->load->view('admin/saran');
    } else {

      $data=array(
          'nik'=>$this->input->post('nik'),


      );
      $this->Saran_model->updateDatab('saran',$data, $id);
      $this->session->set_flashdata('notif','Edit Berhasil');
      redirect("Saran");
    }
  }

function hapus(){
    $id['nik'] = $this->uri->segment(3);
    $this->Saran_model->deleteData('saran',$id);

    $this->session->set_flashdata('notif','Hapus Data Berhasil');
    redirect("Saran");
}

function cari() {
    $data['model']=$this->Saran_model->caridata();
    if($data['model']==null) {
       print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
       print br(2);
       print anchor('saran','kembali');
       }
       else {
          $this->load->view('admin/saran',$data); 

       }
 }

function indexdaftar(){
    $data=array(
          'title'=>'Data Saran',
          'data_saran' =>$this->Saran_model->getAllDataSaran(),
    
      );
      $this->load->view('web/daftar_saran',$data);
  }
function daftarsaran(){
    $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

 
    if ($this->form_validation->run() == FALSE) {
      $this->load->view('web/daftar_saran');
    } else {
      $data=array(
          'nik'=>$this->input->post('nik'),
  
          'keterangan'=>$this->input->post('ktrng'),
          'tgl_daftarrrr'=>date("Y-m-d H:i:s"),

      );

      $nik=$this->input->post("nik");
      $this->Saran_model->insertData('saran',$data);
      $sql="insert berkas_sr(nik) values (?)";
      $this->db->query($sql,array($nik));
      redirect("Upload_Saran");
    }
  }
  function cariweb() {
    $data['monitoring_saran']=$this->Saran_model->caridatatabel();
    if($data['monitoring_saran']==null) {
       print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
       print br(2);
       print anchor('Saran/indexmonitoring','kembali');
       }
       else {
          $this->load->view('web/carimonitoring_saran',$data); 

       }
 }
function bantuansaran()
{
$this->load->helper('url');
$this->load->library('session');
$this->load->view('/web/bantuan_saran');
}

    function indexweb()
    {
      $this->load->helper('url');
      $this->load->library('session');
      $this->load->view('/web/saran');
    }
    function berhasil()
    {
      $this->load->helper('url');
      $this->load->library('session');
      $this->load->view('/web/berhasil5');
    }
    function indexmonitoring() {
        $data['monitoring_saran'] = $this->Saran_model->getAllDataSaran();
        $this->load->view('web/monitoring_saran',$data);
  
    }
}