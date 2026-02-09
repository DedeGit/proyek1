<?php
class Sktm extends CI_Controller{
    function __construct(){
        parent::__construct();
        
        $this->load->model('Sktm_model');
        $this->load->model('Penduduk_model');
       // $this->load->library('upload');
        $this->load->helper(array('form', 'url','html'));
        $this->load->library('pagination');
        $this->load->library('upload','table');

    }

    function index(){
      
      $data['model'] = $this->Sktm_model->view(); // Panggil fungsi view() yang ada di model 
    
    $this->load->view('admin/sktm', $data);
    }
    function inputnik(){
      $data['data_penduduk']=$this->Penduduk_model->caridata();
        if($data['data_penduduk']==null) {
           print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
           print br(2);
           print anchor('Sktm/indexdaftar','kembali');
           }
           else {
              $this->load->view('web/daftar_sktm',$data); 
 
           }
}
    function inputnik1(){
      $data['data_penduduk']=$this->Penduduk_model->caridata();
        if($data['data_penduduk']==null) {
           print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
           print br(2);
           print anchor('Sktm/indexdaftar1','kembali');
           }
           else {
              $this->load->view('admin/daftar_sktm',$data); 
 
           }
}
    function editsktm($id){
            $data=array(
            'title'=>'Edit SKTM',
            'data_sktm'=>$this->Sktm_model->getDataSKTMEdit($id),
        );
        $this->load->view('admin/edit_sktm',$data);
    } 

    function updatesktm($id){
            $data=array(
            'title'=>'Edit SKTM',
            'data_sktm'=>$this->Sktm_model->getDataSKTMEdit($id),
        );
        $this->load->view('admin/update_sktm',$data);
    } 

    function tambah(){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');
    
      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/sktm');
      } else {

        $data=array(
            'nik'=>$this->input->post('nik'),
            'nama_lengkap'=>$this->input->post('nm'),
            'telp'=>$this->input->post("telp"),
            'jenis_sktm'=>$this->input->post('jns'),
            'tgl_daftarrrrr'=>date("Y-m-d H:i:s"),
            'statusssss'=>$this->input->post("status"),


        );
        $nik=$this->input->post("nik");
        $this->Sktm_model->insertData('sktm',$data);
        $sql="insert berkas_sktm(nik) values (?)";
        $this->db->query($sql,array($nik));

        $this->session->set_flashdata('notif','Pendaftaran Berhasil');
        redirect("Sktm");
        }
    }

    function simpanedit($id){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');
      
      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/sktm');
      } else {

        $data=array(
            'nik'=>$this->input->post('nik'),
            'nama_lengkap'=>$this->input->post('nm'),
            'telp'=>$this->input->post("telp"),
            'jenis_sktm'=>$this->input->post('jns'),
            'tgl_ambil'=>$this->input->post("tgll"),
            'statusssss'=>$this->input->post("status"),
        );
        $this->Sktm_model->updateDatab('sktm',$data, $id);
        $this->session->set_flashdata('notif','Edit Berhasil');
        redirect("Sktm");
      }
    }

    function hapus(){
        $id['id_permohonansktm'] = $this->uri->segment(3);
        $this->Sktm_model->deleteData('sktm',$id);

        $this->session->set_flashdata('notif','Hapus Data Berhasil');
        redirect("Sktm");
    }

    function cari() {
       $data['model']=$this->Sktm_model->caridata();
       if($data['model']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Sktm','kembali');
          }
          else {
             $this->load->view('admin/sktm',$data); 

          }
    }

    function indexdaftar(){
            $data=array(
            'title'=>'Data SKTM',
            'data_sktm' =>$this->Sktm_model->getAllDataSKTM(),
            
        );
        $this->load->view('web/niksktm',$data);
    }

    function indexdaftar1(){
            $data=array(
            'title'=>'Data SKTM',
            'data_sktm' =>$this->Sktm_model->getAllDataSKTM(),
            
        );
        $this->load->view('admin/niksktm',$data);
    }

    function daftarsktm(){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('web/daftar_sktm');
      } else {
        $data=array(
          'nik'=>$this->input->post('nik'),
          'nama_lengkap'=>$this->input->post('nm'),
          'telp'=>$this->input->post("telp"),
          'jenis_sktm'=>$this->input->post('jns'),
          'tgl_daftarrrrr'=>date("Y-m-d H:i:s"),
          'statusssss'=>$this->input->post("status"),
        );
        $nik=$this->input->post("nik");
        $this->Sktm_model->insertData('sktm',$data);
        $sql="insert berkas_sktm(nik) values (?)";
        $this->db->query($sql,array($nik));
        redirect("Upload_SKTM");
      }
    }

    function daftarsktm1(){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');
     

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('web/daftar_sktm');
      } else {
        $data=array(
            'nik'=>$this->input->post('nik'),
            'nama_lengkap'=>$this->input->post('nm'),
            'telp'=>$this->input->post("telp"),
            'jenis_sktm'=>$this->input->post('jns'),
            'tgl_daftarrrrr'=>date("Y-m-d H:i:s"),
            'statusssss'=>$this->input->post("status"),
        );
        $nik=$this->input->post("nik");
        $this->Sktm_model->insertData('sktm',$data);
        $sql="insert berkas_sktm(nik) values (?)";
        $this->db->query($sql,array($nik));
        redirect("Upload_SKTM/index1");
      }
    }

    function cariweb() {
       $data['monitoring_sktm']=$this->Sktm_model->caridatatabel();
       if($data['monitoring_sktm']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Sktm/indexmonitoring','kembali');
          }
          else {
             $this->load->view('web/carimonitoring_sktm',$data); 

          }
    }

    function bantuansktm()
    {
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->view('/web/bantuan_sktm');
    }

    function indexweb()
    {
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->view('/web/sktm');
    }
    function berhasil()
    {
      $this->load->helper('url');
      $this->load->library('session');
      $this->load->view('/web/berhasil4');
    }
    function indexmonitoring() {
        $data['monitoring_sktm'] = $this->Sktm_model->getAllDataSKTM();
        $this->load->view('web/monitoring_sktm',$data);
  
    }
}