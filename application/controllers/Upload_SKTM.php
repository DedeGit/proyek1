<?php
ob_start();
class Upload_SKTM extends CI_Controller{
    function __construct(){
        parent::__construct();
        
        $this->load->model('Berkas4_model');
       // $this->load->library('upload');
        $this->load->helper(array('form', 'url'));
        
        $this->load->library('upload');
    }

    function index(){
            $data=array(
            'title'=>'Data Berkas4',
            'data_berkas4' =>$this->Berkas4_model->getAllDataBerkas4(),
            
        );
        $this->load->view('web/upload_sktm',$data);
    }
    function index1(){
            $data=array(
            'title'=>'Data Berkas4',
            'data_berkas4' =>$this->Berkas4_model->getAllDataBerkas4(),
            
        );
        $this->load->view('admin/upload_sktm',$data);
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
            'id_permohonansktm'=>$this->input->post('id'),
            'srt_ket_rtw'=>$gbrtw,
            'gbr_ktp'=>$gbrktp,
            'gbr_kk'=>$gbrkk,
        );
        
        $this->Berkas4_model->updateDatab('berkas_sktm',$data,$id);
        redirect("Sktm/berhasil");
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
                'id_permohonansktm'=>$this->input->post('id'),
                'srt_ket_rtw'=>$gbrtw,
                'gbr_ktp'=>$gbrktp,
                'gbr_kk'=>$gbrkk,
        );
        
        $this->Berkas4_model->updateDatab('berkas_sktm',$data,$id);
        redirect("Sktm");
    }
}