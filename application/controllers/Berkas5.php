<?php
ob_start();
class Berkas5 extends CI_Controller{
    function __construct(){
        parent::__construct();
        
        $this->load->model('Berkas5_model');
       // $this->load->library('upload');
        $this->load->helper(array('form', 'url'));
        $this->load->library('pagination'); 
        $this->load->library('upload');
    }

    function index(){
        $data['model'] = $this->Berkas5_model->view(); // Panggil fungsi view() yang ada di model 
    
        $this->load->view('admin/berkas5', $data);
    }

     function tambah(){

      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/berkas5');
      } else {

        $config['upload_path'] = 'uploads/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']   = '10000';
        $config['max_width']  = '20000';
        $config['max_height']  = '20000';
        $config['remove_spaces']  = FALSE;
      
        $upload_error=array();
        $this->upload->initialize($config);
        for($i=0; $i<count($_FILES['gambar']['name']); $i++)
        {
            $_FILES['userfile']['name']= $_FILES['gambar']['name'][$i];
            $_FILES['userfile']['type']= $_FILES['gambar']['type'][$i];
            $_FILES['userfile']['tmp_name']= $_FILES['gambar']['tmp_name'][$i];
            $_FILES['userfile']['error']= $_FILES['gambar']['error'][$i];
            $_FILES['userfile']['size']= $_FILES['gambar']['size'][$i];
            
            if (!$this->upload->do_upload())
            {
                // fail
                $gbrtw="";
                $gbrktp="";
                $gbrkk="";
               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gbrtw=$images[0];
        $gbrktp=$images[1];
        $gbrkk=$images[2];
          
        $data=array(
            //'id_berkasssss'=>$this->session->userdata('ID'),
            'id_keluarga'=>$this->input->post('id'),
            'nik'=>$this->input->post('nik'),
            'srt_ket_rtw'=>$gbrtw,
            'gbr_ktp'=>$gbrktp,
            'gbr_kk'=>$gbrkk,
        );
        
        $this->Berkas5_model->insertData('berkas_domisili',$data,$id);
        redirect("Berkas5");
        }
    }

    function hapus(){
        $id['id_berkasss'] = $this->uri->segment(3);
        $this->Berkas5_model->deleteData('berkas_domisili',$id);

        $this->session->set_flashdata('notif','Hapus Berkas Berhasil');
        redirect("Berkas5");
    }

    function editberkas($id){
        $data=array(
        'title'=>'Edit Berkas5',
        'data_berkas5'=>$this->Berkas5_model->getDataBerkas5Edit($id),
    );
    $this->load->view('admin/edit_berkas5',$data);
} 
     function simpanedit($id){

        $config['upload_path'] = 'uploads/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']   = '10000';
        $config['max_width']  = '20000';
        $config['max_height']  = '20000';
        $config['remove_spaces']  = FALSE;
      
        $upload_error=array();
        $this->upload->initialize($config);
        for($i=0; $i<count($_FILES['gambar']['name']); $i++)
        {
            $_FILES['userfile']['name']= $_FILES['gambar']['name'][$i];
            $_FILES['userfile']['type']= $_FILES['gambar']['type'][$i];
            $_FILES['userfile']['tmp_name']= $_FILES['gambar']['tmp_name'][$i];
            $_FILES['userfile']['error']= $_FILES['gambar']['error'][$i];
            $_FILES['userfile']['size']= $_FILES['gambar']['size'][$i];
            
            if (!$this->upload->do_upload())
            {
                // fail
                $gbrtw="";
                $gbrktp="";
                $gbrkk="";
               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gbrtw=$images[0];
        $gbrktp=$images[1];
        $gbrkk=$images[2];
          
        $data=array(
            //'id_berkasssss'=>$this->session->userdata('ID'),
             //'nik'=>$this->input->post('nik'),

             'srt_ket_rtw'=>$gbrtw,
             'gbr_ktp'=>$gbrktp,
             'gbr_kk'=>$gbrkk,
        );
        
        $this->Berkas5_model->updateDatab('berkas_domisili',$data,$id);
        redirect("Berkas5");
    }

    function simpan1($id){

        $config['upload_path'] = 'uploads/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']   = '10000';
        $config['max_width']  = '20000';
        $config['max_height']  = '20000';
        $config['remove_spaces']  = FALSE;
      
        $upload_error=array();
        $this->upload->initialize($config);
        for($i=0; $i<count($_FILES['gambar']['name']); $i++)
        {
            $_FILES['userfile']['name']= $_FILES['gambar']['name'][$i];
            $_FILES['userfile']['type']= $_FILES['gambar']['type'][$i];
            $_FILES['userfile']['tmp_name']= $_FILES['gambar']['tmp_name'][$i];
            $_FILES['userfile']['error']= $_FILES['gambar']['error'][$i];
            $_FILES['userfile']['size']= $_FILES['gambar']['size'][$i];
            
            if (!$this->upload->do_upload())
            {
                // fail
                $gbrtw="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gbrtw=$images[0];

          
        $data=array(
            //'id_berkasssss'=>$this->session->userdata('ID'),
             //'nik'=>$this->input->post('nik'),
             'srt_ket_rtw'=>$gbrtw,

        );
        
        $this->Berkas5_model->updateDatab('berkas_domisili',$data,$id);
        redirect("Berkas5");
    }

    function simpan2($id){

        $config['upload_path'] = 'uploads/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']   = '10000';
        $config['max_width']  = '20000';
        $config['max_height']  = '20000';
        $config['remove_spaces']  = FALSE;
      
        $upload_error=array();
        $this->upload->initialize($config);
        for($i=0; $i<count($_FILES['gambar']['name']); $i++)
        {
            $_FILES['userfile']['name']= $_FILES['gambar']['name'][$i];
            $_FILES['userfile']['type']= $_FILES['gambar']['type'][$i];
            $_FILES['userfile']['tmp_name']= $_FILES['gambar']['tmp_name'][$i];
            $_FILES['userfile']['error']= $_FILES['gambar']['error'][$i];
            $_FILES['userfile']['size']= $_FILES['gambar']['size'][$i];
            
            if (!$this->upload->do_upload())
            {
                // fail
                $gbrktp="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gbrktp=$images[0];

          
        $data=array(
            //'id_berkasssss'=>$this->session->userdata('ID'),
             //'nik'=>$this->input->post('nik'),
             'gbr_ktp'=>$gbrktp,

        );
        
        $this->Berkas5_model->updateDatab('berkas_domisili',$data,$id);
        redirect("Berkas5");
    }

    function simpan3($id){

        $config['upload_path'] = 'uploads/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']   = '10000';
        $config['max_width']  = '20000';
        $config['max_height']  = '20000';
        $config['remove_spaces']  = FALSE;
      
        $upload_error=array();
        $this->upload->initialize($config);
        for($i=0; $i<count($_FILES['gambar']['name']); $i++)
        {
            $_FILES['userfile']['name']= $_FILES['gambar']['name'][$i];
            $_FILES['userfile']['type']= $_FILES['gambar']['type'][$i];
            $_FILES['userfile']['tmp_name']= $_FILES['gambar']['tmp_name'][$i];
            $_FILES['userfile']['error']= $_FILES['gambar']['error'][$i];
            $_FILES['userfile']['size']= $_FILES['gambar']['size'][$i];
            
            if (!$this->upload->do_upload())
            {
                // fail
                $gbrkk="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gbrkk=$images[0];

          
        $data=array(
            //'id_berkasssss'=>$this->session->userdata('ID'),
             //'nik'=>$this->input->post('nik'),
             'gbr_kk'=>$gbrkk,

        );
        
        $this->Berkas5_model->updateDatab('berkas_domisili',$data,$id);
        redirect("Berkas5");
    }
    
    function cari() {
       $data['model']=$this->Berkas5_model->caridata();
       if($data['model']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Berkas5','kembali');
          }
          else {
             $this->load->view('admin/berkas5',$data); 

          }
    }
}