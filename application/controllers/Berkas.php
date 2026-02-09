<?php
ob_start();
class Berkas extends CI_Controller{
    function __construct(){
        parent::__construct();
        
        $this->load->model('Berkas_model');
       // $this->load->library('upload');
        $this->load->helper(array('form', 'url'));
        $this->load->library('pagination');       
        $this->load->library('upload');
    }

    function index(){
        $data['model'] = $this->Berkas_model->view(); // Panggil fungsi view() yang ada di model 
    
        $this->load->view('admin/berkas', $data);
    }

    function tambah(){

      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/berkas');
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
            'nik'=>$this->input->post('nik'),
            'srt_ket_kelahiran'=>$gambar,
            'ftcopy_kk'=>$gbkk,
            'ftcop_aktanikah'=>$gban,
            'ktp'=>$gbktp,

            'srt_ket_rw'=>$gbrw,
            'kk'=>$gkk,
        );
        
        $this->Berkas_model->insertData('berkas',$data,$id);
        redirect("Berkas");
        }
    }

    function hapus(){
        $id['id_berkas'] = $this->uri->segment(3);
        $this->Berkas_model->deleteData('berkas',$id);

        $this->session->set_flashdata('notif','Hapus Berkas Berhasil');
        redirect("Berkas");
    }

    function editberkas($id){
            $data=array(
            'title'=>'Edit Berkas',
            'data_berkas'=>$this->Berkas_model->getDataBerkasEdit($id),
        );
        $this->load->view('admin/edit_berkas',$data);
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
            'nik'=>$this->input->post('nik'),
            'srt_ket_kelahiran'=>$gambar,
            'ftcopy_kk'=>$gbkk,
            'ftcop_aktanikah'=>$gban,
            'ktp'=>$gbktp,
            'srt_ket_rw'=>$gbrw,
            'kk'=>$gkk,
        );
        
        $this->Berkas_model->updateDatab('berkas',$data,$id);
        redirect("Berkas");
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
               $gambar="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gambar=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'srt_ket_kelahiran'=>$gambar,

        );
        
        $this->Berkas_model->updateDatab('berkas',$data,$id);
        redirect("Berkas");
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
                $gbkk="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gbkk=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'ftcopy_kk'=>$gbkk,

        );
        
        $this->Berkas_model->updateDatab('berkas',$data,$id);
        redirect("Berkas");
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
                $gban="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gban=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'ftcop_aktanikah'=>$gban,

        );
        
        $this->Berkas_model->updateDatab('berkas',$data,$id);
        redirect("Berkas");
    }

    function simpan4($id){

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
                $gbktp="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gbktp=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'ktp'=>$gbktp,

        );
        
        $this->Berkas_model->updateDatab('berkas',$data,$id);
        redirect("Berkas");
    }

    function simpan5($id){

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
                $gbrw="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gbrw=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'srt_ket_rw'=>$gbrw,

        );
        
        $this->Berkas_model->updateDatab('berkas',$data,$id);
        redirect("Berkas");
    }

    function simpan6($id){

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
                $gkk="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gkk=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'kk'=>$gkk,

        );
        
        $this->Berkas_model->updateDatab('berkas',$data,$id);
        redirect("Berkas");
    }

    function cari() {
       $data['model']=$this->Berkas_model->caridata();
       if($data['model']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Berkas','kembali');
          }
          else {
             $this->load->view('admin/berkas',$data); 

          }
    }
}