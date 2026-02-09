<?php
class Kritik extends CI_Controller{
    function __construct(){
        parent::__construct();
                
        $this->load->model('Kritik_model');
       // $this->load->library('upload');
        $this->load->helper(array('form', 'url', 'html'));
        $this->load->library('pagination'); 
        $this->load->library('upload','table');

    }
    function index(){
      
      $data['model'] = $this->Kritik_model->view(); // Panggil fungsi view() yang ada di model 
    
    $this->load->view('admin/kritik', $data);
    }


function simpanedit($id){
    $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');
 
    if ($this->form_validation->run() == FALSE) {
      $this->load->view('admin/kritik');
    } else {

      $data=array(
          'nik'=>$this->input->post('nik'),

          'alamat'=>$this->input->post("almtt"),

      );
      $this->Kritik_model->updateDatab('kritik',$data, $id);
      $this->session->set_flashdata('notif','Edit Berhasil');
      redirect("Kritik");
    }
  }

function hapus(){
    $id['nik'] = $this->uri->segment(3);
    $this->Kritik_model->deleteData('kritik',$id);

    $this->session->set_flashdata('notif','Hapus Data Berhasil');
    redirect("Kritik");
}

function cari() {
    $data['model']=$this->Kritik_model->caridata();
    if($data['model']==null) {
       print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
       print br(2);
       print anchor('kritik','kembali');
       }
       else {
          $this->load->view('admin/kritik',$data); 

       }
 }

function indexdaftar(){
    $data=array(
          'title'=>'Data Kritik',
          'data_kritik' =>$this->Kritik_model->getAllDataKritik(),
    
      );
      $this->load->view('web/daftar_kritik',$data);
  }
function daftarkritik(){
    $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

 
    if ($this->form_validation->run() == FALSE) {
      $this->load->view('web/daftar_kritik');
    } else {
      $data=array(
          'nik'=>$this->input->post('nik'),

          'keterangan'=>$this->input->post('ktrng'),
          'tgl_daftarrr'=>date("Y-m-d H:i:s"),

      );

      $nik=$this->input->post("nik");
      $this->Kritik_model->insertData('kritik',$data);
      $sql="insert berkas_kr(nik) values (?)";
      $this->db->query($sql,array($nik));
      redirect("Upload_Kritik");
    }
  }
  function cariweb() {
    $data['monitoring_kritik']=$this->Kritik_model->caridatatabel();
    if($data['monitoring_kritik']==null) {
       print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
       print br(2);
       print anchor('Kritik/indexmonitoring','kembali');
       }
       else {
          $this->load->view('web/carimonitoring_kritik',$data); 

       }
 }
function bantuankritik()
{
$this->load->helper('url');
$this->load->library('session');
$this->load->view('/web/bantuan_kritik');
}

    function indexweb()
    {
      $this->load->helper('url');
      $this->load->library('session');
      $this->load->view('/web/kritik');
    }
    function berhasil()
    {
      $this->load->helper('url');
      $this->load->library('session');
      $this->load->view('/web/berhasil5');
    }
    function indexmonitoring() {
        $data['monitoring_kritik'] = $this->Kritik_model->getAllDataKritik();
        $this->load->view('web/monitoring_kritik',$data);
  
    }
}