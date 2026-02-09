<?php
class Pindahkeluarga extends CI_Controller {
    function __construct(){
        parent::__construct();

         $this->load->database();
        $this->load->model('Pindahkeluar1_model');
        $this->load->model('Pindahkeluar_model');
        $this->load->model('Pindahkeluarga_model');
       // $this->load->library('upload');
        $this->load->helper(array('form', 'url'));
        $this->load->library('pagination'); 
        $this->load->library('upload');
    }

    function index(){
      
      $data['model'] = $this->Pindahkeluarga_model->view(); // Panggil fungsi view() yang ada di model 
    
    $this->load->view('admin/pindahkeluarga', $data);
    }
    function editdata($id){
            $data=array(
            'title'=>'Edit Data Pindahkeluarga',
            'data_pindahkeluarga'=>$this->Pindahkeluarga_model->getDataKeluargaEdit($id),
        );
        $this->load->view('admin/edit_pindahkeluarga',$data);
    } 

      function simpanedit($id){
        $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/daftar_pindahkeluarga');
      } else {
        $data=array(
            //'id_tujuan'=>$this->session->userdata("ID"),
            'id_tujuan'=>$this->input->post('id'),
            'nik'=>$this->input->post("nik"),

            'nama1'=>$this->input->post("nm1"),
            'nik1'=>$this->input->post("nik1"),
            'mb1'=>$this->input->post('mb1'),
            'sh1'=>$this->input->post('sh1'),

            'nama2'=>$this->input->post("nm2"),
            'nik2'=>$this->input->post("nik2"),
            'mb2'=>$this->input->post('mb2'),
            'sh2'=>$this->input->post('sh2'),

            'nama3'=>$this->input->post("nm3"),
            'nik3'=>$this->input->post("nik3"),
            'mb3'=>$this->input->post('mb3'),
            'sh3'=>$this->input->post('sh3'),

            'nama4'=>$this->input->post("nm4"),
            'nik4'=>$this->input->post("nik4"),
            'mb4'=>$this->input->post('mb4'),
            'sh4'=>$this->input->post('sh4'),

            'nama5'=>$this->input->post("nm5"),
            'nik5'=>$this->input->post("nik5"),
            'mb5'=>$this->input->post('mb5'),
            'sh5'=>$this->input->post('sh5'),

        );
       
        $nik=$this->input->post("nik");
        $this->Pindahkeluarga_model->updateDatab('data_keluarga',$data,$id);
        $sql="insert berkas_domisili(nik) values (?)";
        $this->db->query($sql,array($nik));
        redirect("Upload_Domisili/index1");
    }
  }

    function hapus(){
        $id['id_tujuan'] = $this->uri->segment(3);
        $this->Pindahkeluarga_model->deleteData('data_keluarga',$id);

        $this->session->set_flashdata('notif','Hapus Data Berhasil');
        redirect("Pindahkeluarga");
    }

    function cari() {
       $data['model']=$this->Pindahkeluarga_model->caridata();
       if($data['model']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Pindahkeluarga','kembali');
          }
          else {
             $this->load->view('admin/Pindahkeluarga',$data); 

          }
    }

    function indextambahpindah(){
        $id= $this->uri->segment(3);
      $data=array(
            'title'=>'Data Pindahkeluarga',
            'data_pindahkeluarga' =>$this->Pindahkeluarga_model->getAllDataKeluarga(),
      
        );
        $this->load->view('admin/tambah_pindah1',$data);
    }

      function simpanedittambah($id){
        $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/edit_pindahkeluarga');
      } else {
        $data=array(
            //'id_tujuan'=>$this->session->userdata("ID"),
            //'nik'=>$this->input->post("nik"),
            'nama1'=>$this->input->post("nm1"),
            'nik1'=>$this->input->post("nik1"),
            'mb1'=>$this->input->post('mb1'),
            'sh1'=>$this->input->post('sh1'),

            'nama2'=>$this->input->post("nm2"),
            'nik2'=>$this->input->post("nik2"),
            'mb2'=>$this->input->post('mb2'),
            'sh2'=>$this->input->post('sh2'),

            'nama3'=>$this->input->post("nm3"),
            'nik3'=>$this->input->post("nik3"),
            'mb3'=>$this->input->post('mb3'),
            'sh3'=>$this->input->post('sh3'),

            'nama4'=>$this->input->post("nm4"),
            'nik4'=>$this->input->post("nik4"),
            'mb4'=>$this->input->post('mb4'),
            'sh4'=>$this->input->post('sh4'),

            'nama5'=>$this->input->post("nm5"),
            'nik5'=>$this->input->post("nik5"),
            'mb5'=>$this->input->post('mb5'),
            'sh5'=>$this->input->post('sh5'),
        );
        $this->Pindahkeluarga_model->updateDatab('data_keluarga',$data,$id);
        redirect("Pindahkeluarga");

        }
    }

    function indexdaftar(){
        $id= $this->uri->segment(3);
      $data=array(
            'title'=>'Data Pindahkeluarga',
            'data_pindahkeluarga' =>$this->Pindahkeluarga_model->getAllDataKeluarga(),
      
        );
        $this->load->view('web/daftar_pindahkeluarga',$data);
    }
    function indexdaftar1(){
      $id= $this->uri->segment(3);
    $data=array(
          'title'=>'Data Pindahkeluarga',
          'data_pindahkeluarga' =>$this->Pindahkeluarga_model->getAllDataKeluarga(),
    
      );
      $this->load->view('admin/daftar_pindahkeluarga',$data);
  }
    
    function simpaneditdaftar($id){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('web/daftar_pindahkeluarga');
      } else {
        $data=array(
            //'id_tujuan'=>$this->session->userdata("ID"),
            'id_tujuan'=>$this->input->post('id'),
            'nik'=>$this->input->post("nik"),

            'nama1'=>$this->input->post("nm1"),
            'nik1'=>$this->input->post("nik1"),
            'mb1'=>$this->input->post('mb1'),
            'sh1'=>$this->input->post('sh1'),

            'nama2'=>$this->input->post("nm2"),
            'nik2'=>$this->input->post("nik2"),
            'mb2'=>$this->input->post('mb2'),
            'sh2'=>$this->input->post('sh2'),

            'nama3'=>$this->input->post("nm3"),
            'nik3'=>$this->input->post("nik3"),
            'mb3'=>$this->input->post('mb3'),
            'sh3'=>$this->input->post('sh3'),

            'nama4'=>$this->input->post("nm4"),
            'nik4'=>$this->input->post("nik4"),
            'mb4'=>$this->input->post('mb4'),
            'sh4'=>$this->input->post('sh4'),

            'nama5'=>$this->input->post("nm5"),
            'nik5'=>$this->input->post("nik5"),
            'mb5'=>$this->input->post('mb5'),
            'sh5'=>$this->input->post('sh5'),
        );
        $nik=$this->input->post("nik");
        $this->Pindahkeluarga_model->updateDatab('data_keluarga',$data,$id);
        $sql="insert berkas_domisili(nik) values (?)";
        $this->db->query($sql,array($nik));
        redirect("Upload_Domisili");

        }
    }
}
