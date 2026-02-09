<?php
ob_start();
class Upload_Kritik extends CI_Controller{
    function __construct(){
        parent::__construct();
        
        $this->load->model('Berkas2_model');
        // $this->load->library('upload');
        $this->load->helper(array('form', 'url'));
        
        $this->load->library('upload');
    }

    function index(){
            $data=array(
            'title'=>'Data Berkas2',
            'data_berkas2' =>$this->Berkas2_model->getAllDataBerkas2(),
            
        );
        $this->load->view('web/upload_kritik',$data);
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
               $grktp="";
               $grbkt="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $grktp=$images[0];
        $grbkt=$images[1];
          
        $data=array(
            //'id_berkasss'=>$this->session->userdata('ID'),
            //'nik'=>$this->input->post('nik'),
            'gbr_ktp'=>$grktp,
            'gbr_bkt'=>$grbkt,

        );
        
        $this->Berkas2_model->updateDatab('berkas_kr',$data,$id);
        redirect("Kritik/berhasil");
    }
   }