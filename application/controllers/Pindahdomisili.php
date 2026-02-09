<?php
class Pindahdomisili extends CI_Controller{
    function __construct(){
        parent::__construct();
        
         $this->load->database();
        $this->load->model('Pindahkeluar_model');
        $this->load->model('Pindahkeluar1_model');
        $this->load->model('Penduduk_model');
        $this->load->helper(array('form', 'url', 'html'));
        $this->load->library('pagination');
        $this->load->library('upload','table');
    }

    function index(){
      
      $data['model'] = $this->Pindahkeluar_model->view(); // Panggil fungsi view() yang ada di model 
    
    $this->load->view('admin/pindahdomisili', $data);
    }
    function inputnik(){
      $data['data_penduduk']=$this->Penduduk_model->caridata();
        if($data['data_penduduk']==null) {
           print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
           print br(2);
           print anchor('Pindahdomisili/indexdaftar','kembali');
           }
           else {
              $this->load->view('web/daftar_pindahkeluar',$data); 
 
           }
}
function inputnik1(){
  $data['data_penduduk']=$this->Penduduk_model->caridata();
    if($data['data_penduduk']==null) {
       print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
       print br(2);
       print anchor('Pindahdomisili/indexdaftar1','kembali');
       }
       else {
          $this->load->view('admin/daftar_pindahkeluar',$data); 

       }
}
    function editpindah($id){
            $data=array(
            'title'=>'Edit Pindahkeluar',
            'data_pindahkeluar'=>$this->Pindahkeluar_model->getDataPindahkeluarEdit($id),
        );
        $this->load->view('admin/edit_pindahdomisili',$data);
    } 
    function updatepindah($id){
      $data=array(
      'title'=>'Edit Pindahkeluar',
      'data_pindahkeluar'=>$this->Pindahkeluar_model->getDataPindahkeluarEdit($id),
  );
  $this->load->view('admin/update_pindahkeluar',$data);
} 
    
    function tambah($id){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/edit_pindahdomisili');
      } else {

        $data=array(
            'nik'=>$this->input->post('nik'),
            'nm_lengkap'=>$this->input->post('nm'),
            'no_kk'=>$this->input->post('kk'),
            'nm_kpl_keluarga'=>$this->input->post("nmkpl"),
            
            'alamat'=>$this->input->post("almt"),
            'rt'=>$this->input->post("rt"),
            'rw'=>$this->input->post("rw"),
            
            'dusun'=>$this->input->post("dsn"),

            'propinsi'=>$this->input->post("prop"),
            'kabupaten'=>$this->input->post("kab"),
            'kecematan'=>$this->input->post("kec"),
            'kelurahan'=>$this->input->post("kel"),
            'kd_pos'=>$this->input->post("pos"),
            'telp'=>$this->input->post("telp"),
            'tgl_daftar'=>date("Y-m-d H:i:s"),
            'statussssss'=>$this->input->post("status"),
        );

        $this->Pindahkeluar_model->updateDatab('data_daerah',$data,$id);
  

        $this->session->set_flashdata('notif','Update Berhasil');
        redirect("Pindahdomisili");
        }
    }
    
    function simpanedit($id){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');


      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/Pindahdomisili');
      } else {


        $data=array(
            'nik'=>$this->input->post('nik'),
           
            'tgl_ambil'=>$this->input->post("tgll"),
            'statussssss'=>$this->input->post("status"),
        );

        $this->Pindahkeluar_model->updateDatab('data_daerah',$data,$id);
  

        $this->session->set_flashdata('notif','Update Berhasil');
        redirect("Pindahdomisili/indexmonitoringadmin");
      }
    }

    function hapus(){
        $id['id_permohonanpp'] = $this->uri->segment(3);
        $this->Pindahkeluar_model->deleteData('data_daerah',$id);

        $this->session->set_flashdata('notif','Hapus Data Berhasil');
        redirect("Pindahdomisili");
    }

    function cari() {
       $data['model']=$this->Pindahkeluar_model->caridata();
       if($data['model']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Pindahdomisili','kembali');
          }
          else {
             $this->load->view('admin/Pindahdomisili',$data); 

          }
    }

    function indexdaftar(){
        $id= $this->uri->segment(3);
        $data=array(
            'title'=>'Data Pindahkeluar',
            'data_pindahkeluar' =>$this->Pindahkeluar_model->getAllDataPindahkeluar(),
            'data_pindahkeluar1' =>$this->Pindahkeluar1_model->getAllDataTujuan(),
      
        );
        $this->load->view('web/nikpd',$data);
    }
    function indexweb()
    {
      $this->load->helper('url');
      $this->load->library('session');
      $this->load->view('/web/pindahkeluar');
    }

    function daftarpindahkeluar(){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');
    
      if ($this->form_validation->run() == FALSE) {
        $this->load->view('web/daftar_pindahkeluar');
      } else {

        $data=array(
            'nik'=>$this->input->post('nik'),
            'nm_lengkap'=>$this->input->post('nm'),
            'no_kk'=>$this->input->post('kk'),
            'nm_kpl_keluarga'=>$this->input->post("nmkpl"),
            'alamat'=>$this->input->post("almt"),
            'rt'=>$this->input->post("rt"),
            'rw'=>$this->input->post("rw"),
            'dusun'=>$this->input->post("dsn"),
            'propinsi'=>$this->input->post("prop"),
            'kabupaten'=>$this->input->post("kab"),
            'kecematan'=>$this->input->post("kec"),
            'kelurahan'=>$this->input->post("kel"),
            'kd_pos'=>$this->input->post("pos"),
            'telp'=>$this->input->post("telp"),
            'tgl_daftar'=>date("Y-m-d H:i:s"),
            'statussssss'=>$this->input->post("status"),
        );

        $nik=$this->input->post("nik");
        $this->Pindahkeluar_model->insertData('data_daerah',$data);
        $sql="insert data_daerah_tujuan(nik) values (?)";
        $this->db->query($sql,array($nik));
        redirect("Pindahdomisili1/indexdaftar");
        }
    }
    function daftarpindahkeluar1(){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');
    
      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/daftar_pindahkeluar');
      } else {

        $data=array(
            'nik'=>$this->input->post('nik'),
            'nm_lengkap'=>$this->input->post('nm'),
            'no_kk'=>$this->input->post('kk'),
            'nm_kpl_keluarga'=>$this->input->post("nmkpl"),
            'alamat'=>$this->input->post("almt"),
            'rt'=>$this->input->post("rt"),
            'rw'=>$this->input->post("rw"),
            'dusun'=>$this->input->post("dsn"),
            'propinsi'=>$this->input->post("prop"),
            'kabupaten'=>$this->input->post("kab"),
            'kecematan'=>$this->input->post("kec"),
            'kelurahan'=>$this->input->post("kel"),
            'kd_pos'=>$this->input->post("pos"),
            'telp'=>$this->input->post("telp"),
            'tgl_daftar'=>date("Y-m-d H:i:s"),
            'statussssss'=>$this->input->post("status"),
        );

        $nik=$this->input->post("nik");
        $this->Pindahkeluar_model->insertData('data_daerah',$data);
        $sql="insert data_daerah_tujuan(nik) values (?)";
        $this->db->query($sql,array($nik));
        redirect("Pindahdomisili1/indexdaftar1");
        }
    }

    function cariweb() {
       $data['cetak_domisili']=$this->Pindahkeluar_model->caridatatabel();
       if($data['cetak_domisili']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Pindahdomisili/indexmonitoring','kembali');
          }
          else {
             $this->load->view('web/caricetak_pindahkeluar',$data); 

          }
    }

    function bantuanpindahkeluar()
      {
      $this->load->helper('url');
      $this->load->library('session');
      $this->load->view('/web/bantuan_pindahkeluar');
      }

    function indextambah()
      {
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->view('/admin/nikpd');

      }
      function berhasil()
      {
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->view('/web/berhasil3');
      }
      function indexmonitoring() {
        $data['cetak_pindahkeluar'] = $this->Pindahkeluar_model->getAllDataPindahkeluar();
        $this->load->view('web/cetak_pindahkeluar',$data);
  
    }
    function indexmonitoringadmin() {
        // $data['cetak_pindahkeluar'] = $this->Pindahkeluar_model->getAllDataPindahkeluar();
        $data['model'] = $this->Pindahkeluar_model->view1(); // Panggil fungsi view() yang ada di model 
      
        $this->load->view('admin/cetak_pindahkeluar',$data);
  
    }
    function cariadmin() {
       $data['model']=$this->Pindahkeluar_model->caridata1();
       if($data['model']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Pindahdomisili/cariadmin','kembali');
          }
          else {
             $this->load->view('admin/cetak_pindahkeluar',$data); 

          }
    }

}