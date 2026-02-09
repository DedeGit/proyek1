<?php
class Kartukeluarga extends CI_Controller{
    function __construct(){
        parent::__construct();
        
        $this->load->model('Kartukeluarga_model');
        $this->load->model('Penduduk_model');
       // $this->load->library('upload');
        $this->load->helper(array('form', 'url','html'));
        $this->load->library('pagination');          
        $this->load->library('upload','table');

    }

    function index(){
      
      $data['model'] = $this->Kartukeluarga_model->view(); // Panggil fungsi view() yang ada di model 
    
    $this->load->view('admin/kartukeluarga', $data);
    }

    function editkk($id){
            $data=array(
            'title'=>'Edit KK',
            'data_kk'=>$this->Kartukeluarga_model->getDataKKEdit($id),
        );
        $this->load->view('admin/edit_kk',$data);
    } 
    function inputnik(){
      $data['data_penduduk']=$this->Penduduk_model->caridata();
        if($data['data_penduduk']==null) {
           print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
           print br(2);
           print anchor('Kartukeluarga/indexdaftar','kembali');
           }
           else {
              $this->load->view('web/daftar_kk',$data); 
 
           }
}
function inputnik1(){
  $data['data_penduduk']=$this->Penduduk_model->caridata();
    if($data['data_penduduk']==null) {
       print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
       print br(2);
       print anchor('Kartukeluarga/indexdaftar1','kembali');
       }
       else {
          $this->load->view('admin/daftar_kk',$data); 

       }
}
    function updatekk($id){
            $data=array(
            'title'=>'Edit KK',
            'data_kk'=>$this->Kartukeluarga_model->getDataKKEdit($id),
        );
        $this->load->view('admin/update_kk',$data);
    } 

    function tambah(){
      $this->form_validation->set_rules('nikk', 'NIK', 'required|numeric');
     
      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/kartukeluarga');
      } else {

        $data=array(
            'nik'=>$this->input->post('nikk'),
           
            'tgl_daftarr'=>date("Y-m-d H:i:s"),
            'statuss'=>$this->input->post("status"),
        );
        $nik=$this->input->post("nikk");
        $this->Kartukeluarga_model->insertData('kartu_keluarga',$data);
        $sql="insert berkas_kk(nik) values (?)";
        $this->db->query($sql,array($nik));

        $this->session->set_flashdata('notif','Pendaftaran Berhasil');
        redirect("Kartukeluarga");
        }
    }

    function simpanedit($id){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');
     

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/kartukeluarga');
        
      } else {
  
        $data=array(
            'nik'=>$this->input->post('nik'),
            'nama_lengkap'=>$this->input->post('nm'),
            'telp'=>$this->input->post("telp"),
            'jenis_pm'=>$this->input->post('jns'),
            'tgl_ambil'=>$this->input->post("tgll"),
            'statuss'=>$this->input->post("status"),
    );

        $this->Kartukeluarga_model->updateDatab('kartu_keluarga',$data, $id);
        $this->session->set_flashdata('notif','Edit Berhasil');
        redirect("Kartukeluarga");
      }
    }

    function hapus(){
        $id['id_permohonankk'] = $this->uri->segment(3);
        $this->Kartukeluarga_model->deleteData('kartu_keluarga',$id);

        $this->session->set_flashdata('notif','Hapus Data Berhasil');
        redirect("Kartukeluarga");
    }

    function cari() {
       $data['model']=$this->Kartukeluarga_model->caridata();
       if($data['model']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Kartukeluarga','kembali');
          }
          else {
             $this->load->view('admin/kartukeluarga',$data); 

          }
    }

    function indexdaftar(){
            $data=array(
            'title'=>'Data KK',
            'data_kk' =>$this->Kartukeluarga_model->getAllDataKK(),
            
        );
        $this->load->view('web/nikkk',$data);
    }

    function indexdaftar1(){
            $data=array(
            'title'=>'Data KK',
            'data_kk' =>$this->Kartukeluarga_model->getAllDataKK(),
            
        );
        $this->load->view('admin/nikkk',$data);
    }

    function daftarkk(){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('web/daftar_kk');
      } else {
        $data=array(
          'nik'=>$this->input->post('nik'),
          'nama_lengkap'=>$this->input->post('nm'),
          'telp'=>$this->input->post("telp"),
          'jenis_pm'=>$this->input->post('jns'),
        
          'tgl_daftarr'=>date("Y-m-d H:i:s"),
          'statuss'=>$this->input->post("status"),
        );
        $nik=$this->input->post("nik");
        $this->Kartukeluarga_model->insertData('kartu_keluarga',$data);
        $sql="insert berkas_kk(nik) values (?)";
        $this->db->query($sql,array($nik));
        redirect("Upload_KK");
      }
    }

    function daftarkk1(){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');


      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/daftar_kk');
      } else {
        $data=array(
            'nik'=>$this->input->post('nik'),
            'nama_lengkap'=>$this->input->post('nm'),
            'telp'=>$this->input->post("telp"),
            'jenis_pm'=>$this->input->post('jns'),

            'tgl_daftarr'=>date("Y-m-d H:i:s"),
            'statuss'=>$this->input->post("status"),
        );
        $nik=$this->input->post("nik");
        $this->Kartukeluarga_model->insertData('kartu_keluarga',$data);
        $sql="insert berkas_kk(nik) values (?)";
        $this->db->query($sql,array($nik));
        redirect("Upload_KK/index1");
      }
    }

    function cariweb() {
       $data['monitoring_kk']=$this->Kartukeluarga_model->caridatatabel();
       if($data['monitoring_kk']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Kartukeluarga/indexmonitoring','kembali');
          }
          else {
             $this->load->view('web/carimonitoring_kk',$data); 

          }
    }

    function bantuankk()
    {
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->view('/web/bantuan_kk');
    }

    function indexweb()
    {
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->view('/web/kk');
    }
    function berhasil()
    {
      $this->load->helper('url');
      $this->load->library('session');
      $this->load->view('/web/berhasil2');
    }
    function indexmonitoring() {
        $data['monitoring_kk'] = $this->Kartukeluarga_model->getAllDataKK();
        $this->load->view('web/monitoring_kk',$data);
  
    }
}