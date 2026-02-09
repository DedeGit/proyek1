<?php
ob_start();
class Berkas3 extends CI_Controller{
    function __construct(){
        parent::__construct();
        
        $this->load->model('Berkas3_model');
       // $this->load->library('upload');
        $this->load->helper(array('form', 'url'));
        $this->load->library('pagination');    
        $this->load->library('upload');
    }

    function index(){
        $data['model'] = $this->Berkas3_model->view(); // Panggil fungsi view() yang ada di model 
    
        $this->load->view('admin/berkas3', $data);
    }

     function tambah(){

      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/berkas3');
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
                $grktp="";
                $grcth="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $grktp=$images[0];
        $grcth=$images[1];

          
        $data=array(
            //'id_berkassss'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'gbr_ktp'=>$grktp,
            'gbr_cth'=>$grcth,

        );
        
        $this->Berkas3_model->insertData('berkas_sr',$data,$id);
        redirect("Berkas3");
        }
    }

    function hapus(){
        $id['id_berkassss'] = $this->uri->segment(3);
        $this->Berkas3_model->deleteData('berkas_sr',$id);

        $this->session->set_flashdata('notif','Hapus Berkas Berhasil');
        redirect("Berkas3");
    }

    function editberkas($id){
            $data=array(
            'title'=>'Edit Berkas3',
            'data_berkas3'=>$this->Berkas3_model->getDataBerkas3Edit($id),
        );
        $this->load->view('admin/edit_berkas3',$data);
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
                $grcth="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $grktp=$images[0];
        $grcth=$images[1];
          
        $data=array(
            //'id_berkassss'=>$this->session->userdata('ID'),
            'gbr_ktp'=>$grktp,
            'gbr_cth'=>$grcth,
        );
        
        $this->Berkas3_model->updateDatab('berkas_sr',$data,$id);
        redirect("Berkas3");
    }
    
    function cari() {
       $data['model']=$this->Berkas3_model->caridata();
       if($data['model']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Berkas3','kembali');
          }
          else {
             $this->load->view('admin/berkas3',$data); 

          }
    }
}