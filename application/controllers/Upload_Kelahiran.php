<?php
ob_start();
class Upload_Kelahiran extends CI_Controller{
    function __construct(){
        parent::__construct();
        
        $this->load->model('Berkas_model');
       // $this->load->library('upload');
        $this->load->helper(array('form', 'url'));
        
        $this->load->library('upload');
    }

    function index(){
            $data=array(
            'title'=>'Data Berkas',
            'data_berkas' =>$this->Berkas_model->getAllDataBerkas(),
            
        );
        $this->load->view('web/upload_kelahiran',$data);
    }
    function index1(){
            $data=array(
            'title'=>'Data Berkas',
            'data_berkas' =>$this->Berkas_model->getAllDataBerkas(),
            
        );
        $this->load->view('admin/upload_kelahiran',$data);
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
               $gambar="";
               $gbkk="";
               $gban="";
               $gbktp="";
               $gbrw="";
               $gkk="";
               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gambar=$images[0];
        $gbkk=$images[1];
        $gban=$images[2];
        $gbktp=$images[3];
        $gbrw=$images[4];
        $gkk=$images[5];
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            //'nik'=>$this->input->post('nik'),
            'id_permohonanakta'=>$this->input->post('id'),
            'srt_ket_kelahiran'=>$gambar,
            'ftcopy_kk'=>$gbkk,
            'ftcop_aktanikah'=>$gban,
            'ktp'=>$gbktp,
            'srt_ket_rw'=>$gbrw,
            'kk'=>$gkk,
        );
        
        $this->Berkas_model->updateDatab('berkas',$data,$id);
        redirect("Aktakelahiran/berhasil");
    }

    function simpanedit1($id){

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
               $gambar="";
               $gbkk="";
               $gban="";
               $gbktp="";

               $gbrw="";
               $gkk="";
               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gambar=$images[0];
        $gbkk=$images[1];
        $gban=$images[2];
        $gbktp=$images[3];

        $gbrw=$images[4];
        $gkk=$images[5];        
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            //'nik'=>$this->input->post('nik'),
            'id_permohonanakta'=>$this->input->post('id'),
            'srt_ket_kelahiran'=>$gambar,
            'ftcopy_kk'=>$gbkk,
            'ftcop_aktanikah'=>$gban,
            'ktp'=>$gbktp,

            'srt_ket_rw'=>$gbrw,
            'kk'=>$gkk,
        );
        
        $this->Berkas_model->updateDatab('berkas',$data,$id);
        redirect("Aktakelahiran");
    }
}