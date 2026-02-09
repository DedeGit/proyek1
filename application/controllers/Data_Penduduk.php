<?php
class Data_Penduduk extends CI_Controller{
    function __construct(){
        parent::__construct();
                
        $this->load->model('Penduduk_model');
       // $this->load->library('upload');
        $this->load->helper(array('form', 'url', 'html'));
        $this->load->library('pagination');  
        $this->load->library('upload','table');

    }

    function index(){
      
      $data['model'] = $this->Penduduk_model->view(); // Panggil fungsi view() yang ada di model 
    
    $this->load->view('admin/data_penduduk', $data);
    }
    function editpenduduk($id){
      $data=array(
      'title'=>'Edit Penduduk',
      'data_penduduk'=>$this->Penduduk_model->getDataPendudukEdit($id),
  );
  $this->load->view('admin/edit_penduduk',$data);
}

function registrasi(){
    $data=array(
          'title'=>'Data Penduduk',
          'data_penduduk' =>$this->Penduduk_model->getAllDataPenduduk(),
    
      );
      $this->load->view('admin/registrasi',$data);
  }
  function daftarpenduduk(){
    $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

    if ($this->form_validation->run() == FALSE) {
      $this->load->view('admin/registrasi');
    } else {
      $data=array(
          'nik'=>$this->input->post('nik'),
          'nama'=>$this->input->post('nml'),
          'tempatLahir'=>$this->input->post('tmpt'),
          'tanggalLahir'=>$this->input->post('tgl'),
          'jenisKelamin'=>$this->input->post('jk'),
          'alamat'=>$this->input->post("alamt"),
          'rt'=>$this->input->post("rt"),
          'rw'=>$this->input->post("rw"),
          'kelurahan'=>$this->input->post("kel"),
          'kecamatan'=>$this->input->post("kec"),
          'kabupaten'=>$this->input->post("kab"),
          'provinsi'=>$this->input->post("prov"),
          'agama'=>$this->input->post("agm"),
          'pendidikan'=>$this->input->post("pddkn"),
          'statusPerkawinan'=>$this->input->post("kwn"),
          'pekerjaan'=>$this->input->post("pkjn"),  
        
      );

      $nik=$this->input->post("nik");
      $this->Penduduk_model->insertData('tb_penduduk',$data);
      $this->session->set_flashdata('notif','Registrasi Penduduk Berhasil');
      redirect("Data_Penduduk");
    }
  }
  function simpanedit($id){
    $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');
   
    if ($this->form_validation->run() == FALSE) {
      $this->load->view('admin/data_kelahiran');
    } else {

      $data=array(
        'nik'=>$this->input->post('nik'),
        'nama'=>$this->input->post('nml'),
        'tempatLahir'=>$this->input->post('tmpt'),
        'tanggalLahir'=>$this->input->post('tgl'),
        'jenisKelamin'=>$this->input->post('jk'),
        'alamat'=>$this->input->post("alamt"),
        'rt'=>$this->input->post("rt"),
        'rw'=>$this->input->post("rw"),
        'kelurahan'=>$this->input->post("kel"),
        'kecamatan'=>$this->input->post("kec"),
        'kabupaten'=>$this->input->post("kab"),
        'provinsi'=>$this->input->post("prov"),
        'agama'=>$this->input->post("agm"),
        'pendidikan'=>$this->input->post("pddkn"),
        'statusPerkawinan'=>$this->input->post("kwn"),
        'pekerjaan'=>$this->input->post("pkjn"),

      );
      
      $this->Penduduk_model->updateDatab('tb_penduduk',$data, $id);
      $this->session->set_flashdata('notif','Edit Berhasil');
      redirect("Data_Penduduk");
    }
  }
    function cari() {
        $data['model']=$this->Penduduk_model->caridata1();
        if($data['model']==null) {
           print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
           print br(2);
           print anchor('Data_Penduduk','kembali');
           }
           else {
              $this->load->view('admin/data_penduduk',$data); 
 
           }
     }
     function hapus(){
      $id['nik'] = $this->uri->segment(3);
      $this->Penduduk_model->deleteData('tb_penduduk',$id);

      $this->session->set_flashdata('notif','Hapus Data Berhasil');
      redirect("Data_Penduduk");
  }
}