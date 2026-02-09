<?php
ob_start();
class Berkas2 extends CI_Controller{
    function __construct(){
        parent::__construct();
        
        $this->load->model('Berkas2_model');
       // $this->load->library('upload');
        $this->load->helper(array('form', 'url'));
        $this->load->library('pagination'); 
        $this->load->library('upload');
    }

    function index(){
        $data['model'] = $this->Berkas2_model->view(); // Panggil fungsi view() yang ada di model 
    
        $this->load->view('admin/berkas2', $data);
    }

     function tambah(){

      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/berkas2');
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
            'nik'=>$this->input->post('nik'),
            'gbr_ktp'=>$grktp,
            'gbr_bkt'=>$grbkt,

        );
        
        $this->Berkas2_model->insertData('berkas_kr',$data,$id);
        redirect("Berkas2");
        }
    }

    function hapus(){
        $id['id_berkasss'] = $this->uri->segment(3);
        $this->Berkas2_model->deleteData('berkas_kr',$id);

        $this->session->set_flashdata('notif','Hapus Berkas Berhasil');
        redirect("Berkas2");
    }

    function editberkas($id){
        $data=array(
        'title'=>'Edit Berkas2',
        'data_berkas2'=>$this->Berkas2_model->getDataBerkas2Edit($id),
    );
    $this->load->view('admin/edit_berkas2',$data);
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
            'gbr_ktp'=>$grktp,
            'gbr_bkt'=>$grbkt,
        );
        
        $this->Berkas2_model->updateDatab('berkas_kr',$data,$id);
        redirect("Berkas2");
    }
    
    function cari() {
       $data['model']=$this->Berkas2_model->caridata();
       if($data['model']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Berkas2','kembali');
          }
          else {
             $this->load->view('admin/berkas2',$data); 

          }
    }
}