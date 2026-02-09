<?php
ob_start();
class Berkas1 extends CI_Controller{
    function __construct(){
        parent::__construct();
        
        $this->load->model('Berkas1_model');
       // $this->load->library('upload');
        $this->load->helper(array('form', 'url'));
        $this->load->library('pagination');       
        $this->load->library('upload');
    }

    function index(){
        $data['model'] = $this->Berkas1_model->view(); // Panggil fungsi view() yang ada di model 
    
        $this->load->view('admin/berkas1', $data);
    }
    function indexAA(){
        $data['model'] = $this->Berkas1_model->view1(); // Panggil fungsi view() yang ada di model 
    
        $this->load->view('admin/berkas1pa', $data);
}
function indexBB(){
    $data['model'] = $this->Berkas1_model->view2(); // Panggil fungsi view() yang ada di model 
    
    $this->load->view('admin/berkas1pk', $data);
}

function indexbrA(){
    $data=array(
    'title'=>'Data Berkas1',
    'data_berkas1' =>$this->Berkas1_model->getAllDataBerkas1(),
    
);
$this->load->view('admin/edit_berkas1',$data);
}
function indexbr2A(){
$data=array(
'title'=>'Data Berkas1',
'data_berkas1' =>$this->Berkas1_model->getAllDataBerkas1(),

);
$this->load->view('admin/edit_berkas1_juga',$data);
}

function indexpaA(){
    $data=array(
    'title'=>'Data Berkas1',
    'data_berkas1' =>$this->Berkas1_model->getAllDataBerkas1(),
    
);
$this->load->view('admin/edit_berkas1_pa',$data);
}

function indexpkA(){
    $data=array(
    'title'=>'Data Berkas1',
    'data_berkas1' =>$this->Berkas1_model->getAllDataBerkas1(),
    
);
$this->load->view('admin/edit_berkas1_pk',$data);
}
     function tambah(){

      $this->form_validation->set_rules('nikk', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/berkas1');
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
                $grtw="";
                $gnkh="";
                $glm="";
                $glhr="";
                $gpgtn="";
                $gppt="";
                $gppb="";
                $gpdh="";
                $gmti="";
                $gskh="";
                $gkkr="";
                $gdkmn="";
               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $grtw=$images[0];
        $gnkh=$images[1];
        $glm=$images[2];
        $glhr=$images[3];
        $gpgtn=$images[4] ;
        $gppt=$images[5];
        $gppb=$images[6];
        $gpdh=$images[7];
        $gmti=$images[8];
        $gskh=$images[9];
        $gkkr=$images[10];
        $gdkmn=$images[11];
          
        $data=array(
            //'id_berkass'=>$this->session->userdata('ID'),
            'id_permohonankk'=>$this->input->post('id'),
            'nik'=>$this->input->post('nikk'),
            'srt_ket_rtw'=>$grtw,
            'ft_bk_nkh'=>$gnkh,
            'kk_lm'=>$glm,
            'srt_ket_lhr'=>$glhr,
            'srt_pgtn_an'=>$gpgtn,
            'srt_ket_ppt'=>$gppt,
            'srt_ket_ppb'=>$gppb,
            'srt_ket_pdh'=>$gpdh,
            'srt_ket_mti'=>$gmti,
            'srt_ket_hlg'=>$gskh,
            'kk_rsk'=>$gkkr,
            'srt_dkmn'=>$gdkmn,
        );
        
        $this->Berkas1_model->insertData('berkas_kk',$data,$id);
        redirect("Berkas1");
        }
    }

    function hapus(){
        $id['id_berkass'] = $this->uri->segment(3);
        $this->Berkas1_model->deleteData('berkas_kk',$id);

        $this->session->set_flashdata('notif','Hapus Berkas Berhasil');
        redirect("Berkas1");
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
                $grtw="";
                $gnkh="";
                $glm="";
                $glhr="";
                $gpgtn="";
                $gppt="";
                $gppb="";
                $gpdh="";
                $gmti="";
                $gskh="";
                $gkkr="";
                $gdkmn="";
               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $grtw=$images[0];
        $gnkh=$images[1];
        $glm=$images[2];
        $glhr=$images[3];
        $gpgtn=$images[4] ;
        $gppt=$images[5];
        $gppb=$images[6];
        $gpdh=$images[7];
        $gmti=$images[8];
        $gskh=$images[9];
        $gkkr=$images[10];
        $gdkmn=$images[11];
          
        $data=array(
            //'id_berkass'=>$this->session->userdata('ID'),
            
            'srt_ket_rtw'=>$grtw,
            'ft_bk_nkh'=>$gnkh,
            'kk_lm'=>$glm,
            'srt_ket_lhr'=>$glhr,
            'srt_pgtn_an'=>$gpgtn,
            'srt_ket_ppt'=>$gppt,
            'srt_ket_ppb'=>$gppb,
            'srt_ket_pdh'=>$gpdh,
            'srt_ket_mti'=>$gmti,
            'srt_ket_hlg'=>$gskh,
            'kk_rsk'=>$gkkr,
            'srt_dkmn'=>$gdkmn,
        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1");
    }
   
    function simpaneditA($id){

        $config['upload_path'] = 'uploads/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']   = '100000';
        $config['max_width']  = '200000';
        $config['max_height']  = '200000';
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
               $grtw="";
               $gnkh="";
               $glm="";
               $glhr="";
               $gpgtn="";



               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        
        $grtw=$images[0];
        $gnkh=$images[1];
        $glm=$images[2];
        $glhr=$images[3];
        $gpgtn=$images[4] ;



          
        $data=array(
            //'id_berkass'=>$this->session->userdata('ID'),
            //'nik'=>$this->input->post('nikk'),
            'srt_ket_rtw'=>$grtw,
            'ft_bk_nkh'=>$gnkh,
            'kk_lm'=>$glm,
            'srt_ket_lhr'=>$glhr,
            'srt_pgtn_an'=>$gpgtn,




        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1/indexbr2A");
    }
    function simpanedit2A($id){

        $config['upload_path'] = 'uploads/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size']   = '100000';
        $config['max_width']  = '200000';
        $config['max_height']  = '200000';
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

               $gppt="";
               $gppb="";
               $gpdh="";


               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        

        $gppt=$images[0];
        $gppb=$images[1];
        $gpdh=$images[2];


          
        $data=array(
            //'id_berkass'=>$this->session->userdata('ID'),
            //'nik'=>$this->input->post('nikk'),

            'srt_ket_ppt'=>$gppt,
            'srt_ket_ppb'=>$gppb,
            'srt_ket_pdh'=>$gpdh,



        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1");
    }  
    function simpaneditpaA($id){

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
               $grtw="";
               $gmti="";
               $gskh="";
               $gppt="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        
        $grtw=$images[0];
        $gmti=$images[1];
        $gskh=$images[2];
        $gppt=$images[3];

          
        $data=array(
            //'id_berkass'=>$this->session->userdata('ID'),
            //'nik'=>$this->input->post('nikk'),
            'srt_ket_rtw'=>$grtw,
            'srt_ket_mti'=>$gmti,
            'srt_ket_hlg'=>$gskh,
            'srt_ket_ppt'=>$gppt,


        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1/indexAA");
    }

    function simpaneditpkA($id){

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
               $grtw="";         
               $gkkr="";
               $gppt="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        
        $grtw=$images[0];
        $gkkr=$images[1];
        $gppt=$images[2];
          
        $data=array(
            //'id_berkass'=>$this->session->userdata('ID'),
            //'nik'=>$this->input->post('nikk'),
            'srt_ket_rtw'=>$grtw,          
            'kk_rsk'=>$gkkr,
            'srt_ket_ppt'=>$gppt,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1/indexBB");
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
               $grtw="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $grtw=$images[0];

          
        $data=array(
            //'id_berkass'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'srt_ket_rtw'=>$grtw,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1");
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
                $gnkh="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gnkh=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'ft_bk_nkh'=>$gnkh,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1");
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
                $glm="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $glm=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'kk_lm'=>$glm,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1");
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
                $glhr="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $glhr=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'srt_ket_lhr'=>$glhr,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1");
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
                $gpgtn="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gpgtn=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'srt_pgtn_an'=>$gpgtn,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1");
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
                $gppt="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gppt=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'srt_ket_ppt'=>$gppt,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1");
    }

    function simpan7($id){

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
                $gppb="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gppb=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'srt_ket_ppb'=>$gppb,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1");
    }

    function simpan8($id){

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
                $gpdh="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gpdh=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'srt_ket_pdh'=>$gpdh,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1");
    }

    function simpan1A($id){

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
               $grtw="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $grtw=$images[0];

          
        $data=array(
            //'id_berkass'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'srt_ket_rtw'=>$grtw,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1/indexAA");
    }

    function simpan2A($id){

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
                $gppt="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gppt=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'srt_ket_ppt'=>$gppt,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1/indexAA");
    }

    function simpan9($id){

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
                $gmti="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gmti=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'srt_ket_mti'=>$gmti,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1/indexAA");
    }

    function simpan10($id){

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
                $gskh="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gskh=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'srt_ket_hlg'=>$gskh,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1/indexAA");
    }

    function simpan1AB($id){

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
               $grtw="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $grtw=$images[0];

          
        $data=array(
            //'id_berkass'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'srt_ket_rtw'=>$grtw,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1/indexBB");
    }

    function simpan2AB($id){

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
                $gppt="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gppt=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'srt_ket_ppt'=>$gppt,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1/indexBB");
    }

    function simpan11($id){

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
                $gkkr="";

               echo $this->upload->display_errors();
              
            }
            else {
              echo $fileName = $_FILES['gambar']['name'][$i];
               $images[$i] = $fileName;
            }
        }
       
        $gkkr=$images[0];

          
        $data=array(
            //'id_berkas'=>$this->session->userdata('ID'),
            'nik'=>$this->input->post('nik'),
            'kk_rsk'=>$gkkr,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Berkas1/indexBB");
    }


    function cari() {
       $data['model']=$this->Berkas1_model->caridata();
       if($data['model']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Berkas1','kembali');
          }
          else {
             $this->load->view('admin/berkas1',$data); 

          }
    }
    function cari1() {
        $data['model']=$this->Berkas1_model->caridata1();
        if($data['model']==null) {
           print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
           print br(2);
           print anchor('Berkas1','kembali');
           }
           else {
              $this->load->view('admin/berkas1pa',$data); 
 
           }
     }
     function cari2() {
        $data['model']=$this->Berkas1_model->caridata2();
        if($data['model']==null) {
           print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
           print br(2);
           print anchor('Berkas1','kembali');
           }
           else {
              $this->load->view('admin/berkas1pk',$data); 
 
           }
     }
}