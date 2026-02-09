<?php
ob_start();
class Upload_KK extends CI_Controller{
    function __construct(){
        parent::__construct();
        
        $this->load->model('Berkas1_model');
        // $this->load->library('upload');
        $this->load->helper(array('form', 'url'));
        
        $this->load->library('upload');
    }

    function index(){
            $data=array(
            'title'=>'Data Berkas1',
            'data_berkas1' =>$this->Berkas1_model->getAllDataBerkas1(),
            
        );
        $this->load->view('web/upload_kk_opsi',$data);
    }
    function indexbr(){
        $data=array(
        'title'=>'Data Berkas1',
        'data_berkas1' =>$this->Berkas1_model->getAllDataBerkas1(),
        
    );
    $this->load->view('web/upload_kk',$data);
}
function indexbr2(){
    $data=array(
    'title'=>'Data Berkas1',
    'data_berkas1' =>$this->Berkas1_model->getAllDataBerkas1(),
    
);
$this->load->view('web/upload_kk_juga',$data);
}
function indexbrA(){
    $data=array(
    'title'=>'Data Berkas1',
    'data_berkas1' =>$this->Berkas1_model->getAllDataBerkas1(),
    
);
$this->load->view('admin/upload_kk',$data);
}
function indexbr2A(){
$data=array(
'title'=>'Data Berkas1',
'data_berkas1' =>$this->Berkas1_model->getAllDataBerkas1(),

);
$this->load->view('admin/upload_kk_juga',$data);
}
function indexpa(){
    $data=array(
    'title'=>'Data Berkas1',
    'data_berkas1' =>$this->Berkas1_model->getAllDataBerkas1(),
    
);
$this->load->view('web/upload_kk1',$data);
}
function indexpaA(){
    $data=array(
    'title'=>'Data Berkas1',
    'data_berkas1' =>$this->Berkas1_model->getAllDataBerkas1(),
    
);
$this->load->view('admin/upload_kk1',$data);
}
function indexpk(){
    $data=array(
    'title'=>'Data Berkas1',
    'data_berkas1' =>$this->Berkas1_model->getAllDataBerkas1(),
    
);
$this->load->view('web/upload_kk2',$data);
}
function indexpkA(){
    $data=array(
    'title'=>'Data Berkas1',
    'data_berkas1' =>$this->Berkas1_model->getAllDataBerkas1(),
    
);
$this->load->view('admin/upload_kk2',$data);
}
    function index1(){
            $data=array(
            'title'=>'Data Berkas1',
            'data_berkas1' =>$this->Berkas1_model->getAllDataBerkas1(),
            
        );
        $this->load->view('admin/upload_kk_opsi',$data);
    }

     function simpanedit($id){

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
            'id_permohonankk'=>$this->input->post('id'),
            'srt_ket_rtw'=>$grtw,
            'ft_bk_nkh'=>$gnkh,
            'kk_lm'=>$glm,
            'srt_ket_lhr'=>$glhr,
            'srt_pgtn_an'=>$gpgtn,




        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Upload_KK/indexbr2");
    }
    function simpanedit2($id){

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
        redirect("Kartukeluarga/berhasil");
    }
    function simpaneditpa($id){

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
            'id_permohonankk'=>$this->input->post('id'),
            'srt_ket_rtw'=>$grtw,
            'srt_ket_mti'=>$gmti,
            'srt_ket_hlg'=>$gskh,
            'srt_ket_ppt'=>$gppt,


        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Kartukeluarga/berhasil");
    }

    function simpaneditpk($id){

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
            'id_permohonankk'=>$this->input->post('id'),
            'srt_ket_rtw'=>$grtw,          
            'kk_rsk'=>$gkkr,
            'srt_ket_ppt'=>$gppt,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Kartukeluarga/berhasil");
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
            'id_permohonankk'=>$this->input->post('id'),
            'srt_ket_rtw'=>$grtw,
            'ft_bk_nkh'=>$gnkh,
            'kk_lm'=>$glm,
            'srt_ket_lhr'=>$glhr,
            'srt_pgtn_an'=>$gpgtn,




        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Upload_KK/indexbr2A");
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
        redirect("Kartukeluarga");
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
            'id_permohonankk'=>$this->input->post('id'),
            'srt_ket_rtw'=>$grtw,
            'srt_ket_mti'=>$gmti,
            'srt_ket_hlg'=>$gskh,
            'srt_ket_ppt'=>$gppt,


        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Kartukeluarga");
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
            'id_permohonankk'=>$this->input->post('id'),
            'srt_ket_rtw'=>$grtw,          
            'kk_rsk'=>$gkkr,
            'srt_ket_ppt'=>$gppt,

        );
        
        $this->Berkas1_model->updateDatab('berkas_kk',$data,$id);
        redirect("Kartukeluarga");
    }
}