<?php
class Pindahdomisili1 extends CI_Controller {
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
      
      $data['model'] = $this->Pindahkeluar1_model->view(); // Panggil fungsi view() yang ada di model 
    
    $this->load->view('admin/pindahdomisili1', $data);
    }
    function editdata($id){
            $data=array(
            'title'=>'Edit Data Pindahkeluar1',
            'data_pindahkeluar1'=>$this->Pindahkeluar1_model->getDataTujuanEdit($id),
        );
        $this->load->view('admin/edit_pindahdomisili1',$data);
    } 

      function simpanedit($id){

        $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/daftar_pindahkeluar1');
      } else {
        $data=array(
            //'id_tujuan'=>$this->session->userdata("ID"),
            'id_permohonanpp'=>$this->input->post('id'),
            'nik'=>$this->input->post("nik"),
            'alasan'=>$this->input->post("alsn"),
            'almt_tjuan'=>$this->input->post("almtt"),
            'rtt'=>$this->input->post("rtt"),
            'rww'=>$this->input->post("rww"),
            'dusunn'=>$this->input->post("dsn"),
            'provinsii'=>$this->input->post("prov"),
            'kabupatenn'=>$this->input->post("kabb"),
            'kecamatann'=>$this->input->post("kecc"),
            'kelurahann'=>$this->input->post("kell"),
            'kode_pos'=>$this->input->post("ps"),
            'jenis_kep'=>$this->input->post("jk"),
            'status_kktp'=>$this->input->post("ytp"),
            'status_kkp'=>$this->input->post("yp"),
        );
       
        $nik=$this->input->post("nik");
        $this->Pindahkeluar1_model->updateDatab('data_daerah_tujuan',$data,$id);
        $sql="insert data_keluarga(nik) values (?)";
        $this->db->query($sql,array($nik));
        redirect("Pindahkeluarga/indexdaftar1");
    }
  }

    function hapus(){
        $id['id_tujuan'] = $this->uri->segment(3);
        $this->Pindahkeluar1_model->deleteData('data_daerah_tujuan',$id);

        $this->session->set_flashdata('notif','Hapus Data Berhasil');
        redirect("Pindahdomisili1");
    }

    function cari() {
       $data['model']=$this->Pindahkeluar1_model->caridata();
       if($data['model']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Pindahdomisili1','kembali');
          }
          else {
             $this->load->view('admin/Pindahdomisili1',$data); 

          }
    }

    function indextambahpindah(){
        $id= $this->uri->segment(3);
      $data=array(
            'title'=>'Data Pindahkeluar1',
            'data_pindahkeluar1' =>$this->Pindahkeluar1_model->getAllDataTujuan(),
      
        );
        $this->load->view('admin/tambah_pindah1',$data);
    }

      function simpanedittambah($id){
        $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/edit_pindahdomisili1');
      } else {
        $data=array(
            //'id_tujuan'=>$this->session->userdata("ID"),
            'nik'=>$this->input->post("nik"),
            'alasan'=>$this->input->post("alsn"),
            'almt_tjuan'=>$this->input->post("almtt"),
            'rtt'=>$this->input->post("rtt"),
            'rww'=>$this->input->post("rww"),
            'dusunn'=>$this->input->post("dsn"),
            'provinsii'=>$this->input->post("prov"),
            'kabupatenn'=>$this->input->post("kabb"),
            'kecamatann'=>$this->input->post("kecc"),
            'kelurahann'=>$this->input->post("kell"),
            'kode_pos'=>$this->input->post("ps"),
            'jenis_kep'=>$this->input->post("jk"),
            'status_kktp'=>$this->input->post("ytp"),
            'status_kkp'=>$this->input->post("yp"),
        );
       
        $this->Pindahkeluar1_model->updateDatab('data_daerah_tujuan',$data,$id);
        $this->session->set_flashdata('notif','Edit Berhasil');
        redirect("Pindahdomisili1/index");

        }
    }

    function indexdaftar(){
        $id= $this->uri->segment(3);
      $data=array(
            'title'=>'Data Pindahkeluar1',
            'data_pindahkeluar1' =>$this->Pindahkeluar1_model->getAllDataTujuan(),
      
        );
        $this->load->view('web/daftar_pindahkeluar1',$data);
    }
    function indexdaftar1(){
      $id= $this->uri->segment(3);
    $data=array(
          'title'=>'Data Pindahkeluar1',
          'data_pindahkeluar1' =>$this->Pindahkeluar1_model->getAllDataTujuan(),
    
      );
      $this->load->view('admin/daftar_pindahkeluar1',$data);
  }
    
    function simpaneditdaftar($id){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('web/daftar_pindahkeluar1');
      } else {
        $data=array(
            //'id_tujuan'=>$this->session->userdata("ID"),
            'id_permohonanpp'=>$this->input->post('id'),
            'nik'=>$this->input->post("nik"),
            'alasan'=>$this->input->post("alsn"),
            'almt_tjuan'=>$this->input->post("almtt"),
            'rtt'=>$this->input->post("rtt"),
            'rww'=>$this->input->post("rww"),
            'dusunn'=>$this->input->post("dsn"),
            'provinsii'=>$this->input->post("prov"),
            'kabupatenn'=>$this->input->post("kabb"),
            'kecamatann'=>$this->input->post("kecc"),
            'kelurahann'=>$this->input->post("kell"),
            'kode_pos'=>$this->input->post("ps"),
            'jenis_kep'=>$this->input->post("jk"),
            'status_kktp'=>$this->input->post("ytp"),
            'status_kkp'=>$this->input->post("yp"),
        );
        $nik=$this->input->post("nik");
        $this->Pindahkeluar1_model->updateDatab('data_daerah_tujuan',$data,$id);
        $sql="insert data_keluarga(nik) values (?)";
        $this->db->query($sql,array($nik));
        redirect("Pindahkeluarga/indexdaftar");

        }
    }
}
