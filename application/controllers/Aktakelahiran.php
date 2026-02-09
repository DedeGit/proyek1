<?php
class Aktakelahiran extends CI_Controller{
    function __construct(){
        parent::__construct();
                
        $this->load->model('Aktakelahiran_model');
        $this->load->model('Penduduk_model');
       // $this->load->library('upload');
        $this->load->helper(array('form', 'url', 'html'));
        $this->load->library('pagination');
        $this->load->library('upload','table');

    }

    function index(){
      
      $data['model'] = $this->Aktakelahiran_model->view(); // Panggil fungsi view() yang ada di model 
    
    $this->load->view('admin/aktakelahiran', $data);
    }
    

    function editkelahiran($id){
            $data=array(
            'title'=>'Edit Kelahiran',
            'data_kelahiran'=>$this->Aktakelahiran_model->getDataKelahiranEdit($id),
        );
        $this->load->view('admin/edit_kelahiran',$data);
    }
    function inputnik(){
      $data['data_penduduk']=$this->Penduduk_model->caridata();
        if($data['data_penduduk']==null) {
           print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
           print br(2);
           print anchor('Aktakelahiran/indexdaftar','kembali');
           }
           else {
              $this->load->view('web/daftar_kelahiran',$data); 
 
           }
}
function inputnik1(){
  $data['data_penduduk']=$this->Penduduk_model->caridata();
    if($data['data_penduduk']==null) {
       print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
       print br(2);
       print anchor('Aktakelahiran/indexdaftar1','kembali');
       }
       else {
          $this->load->view('admin/daftar_kelahiran',$data); 

       }
}

    function updatekelahiran($id){
            $data=array(
            'title'=>'Edit Kelahiran',
            'data_kelahiran'=>$this->Aktakelahiran_model->getDataKelahiranEdit($id),
        );
        $this->load->view('admin/update_kelahiran',$data);
    }     
 

    function simpanedit($id){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/aktakelahiran');
      } else {

        $data=array(
          'nik'=>$this->input->post('nik'),//pendaftar
          'nm_lengkap'=>$this->input->post('nm'),//pendaftar

          'nama_ayah'=>$this->input->post("nmay"),
          'nik_ayah'=>$this->input->post("nikay"),
          'tempat_lahir_ayah'=>$this->input->post('tmptay'),
          'tanggal_lahir_ayah'=>$this->input->post('tglay'),
          'agama_ayah'=>$this->input->post("agmay"),
          'alamat_ayah'=>$this->input->post("alamtay"),
          'pekerjaan_ayah'=>$this->input->post("pkay"),
          'nomor_telepon_ayah'=>$this->input->post("telpay"),

          'nama_ibu'=>$this->input->post("nmib"),
          'nik_ibu'=>$this->input->post("nikib"),
          'tempat_lahir_ibu'=>$this->input->post('tmptib'),
          'tanggal_lahir_ibu'=>$this->input->post('tglib'),
          'agama_ibu'=>$this->input->post("agmib"),
          'alamat_ibu'=>$this->input->post("alamtib"),
          'pekerjaan_ibu'=>$this->input->post("pkib"),
          'nomor_telepon_ibu'=>$this->input->post("telpib"),

          'nama_bayi'=>$this->input->post("nmbay"),
          'tempat_lahir_bayi'=>$this->input->post('tmptbay'),
          'tanggal_lahir_bayi'=>$this->input->post('tglbay'),
          'jk'=>$this->input->post('jk'),//bayi
          'tmpt_dilahirkan'=>$this->input->post("ttl"),//bayi
          'anak_ke'=>$this->input->post("ank"),//bayi
            'tgl_ambil'=>$this->input->post("tgll"),
            'status'=>$this->input->post("status"),
        );
        
        $this->Aktakelahiran_model->updateDatab('akta_kelahiran',$data, $id);
        $this->session->set_flashdata('notif','Edit Berhasil');
        redirect("Aktakelahiran");
      }
    }
    function simpanupdate($id){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');

      if ($this->form_validation->run() == FALSE) {
        $this->load->view('admin/aktakelahiran');
      } else {

        $data=array(
            'nik'=>$this->input->post('nik'),

            'nm_lengkap'=>$this->input->post('nm'),

            'tgl_ambil'=>$this->input->post("tgll"),
            'status'=>$this->input->post("status"),
        );
        
        $this->Aktakelahiran_model->updateDatab('akta_kelahiran',$data, $id);
        $this->session->set_flashdata('notif','Edit Berhasil');
        redirect("Aktakelahiran");
      }
    }

    function hapus(){
        $id['id_permohonanakta'] = $this->uri->segment(3);
        $this->Aktakelahiran_model->deleteData('akta_kelahiran',$id);

        $this->session->set_flashdata('notif','Hapus Data Berhasil');
        redirect("Aktakelahiran");
    }
    
    

    function cari() {

       $data['model']=$this->Aktakelahiran_model->caridata();
       if($data['model']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Aktakelahiran','kembali');
          }
          else {
             $this->load->view('admin/aktakelahiran',$data); 

          }
    }

    function indexdaftar(){
      $data=array(
            'title'=>'Data Kelahiran',
            'data_kelahiran' =>$this->Aktakelahiran_model->getAllDataKelahiran(),
      
        );
        $this->load->view('web/nikkelahiran',$data);
    }

    function indexdaftar1(){
      $data=array(
            'title'=>'Data Kelahiran',
            'data_kelahiran' =>$this->Aktakelahiran_model->getAllDataKelahiran(),
      
        );
        $this->load->view('admin/nikkelahiran',$data);
    }

    function daftarkelahiran(){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');


      if ($this->form_validation->run() == FALSE) {
        $this->load->view('web/daftar_kelahiran');
      } else {
        $data=array(

            'nik'=>$this->input->post('nik'),//pendaftar
            'nm_lengkap'=>$this->input->post('nm'),//pendaftar

            'nama_ayah'=>$this->input->post("nmay"),
            'nik_ayah'=>$this->input->post("nikay"),
            'tempat_lahir_ayah'=>$this->input->post('tmptay'),
            'tanggal_lahir_ayah'=>$this->input->post('tglay'),
            'agama_ayah'=>$this->input->post("agmay"),
            'alamat_ayah'=>$this->input->post("alamtay"),
            'pekerjaan_ayah'=>$this->input->post("pkay"),
            'nomor_telepon_ayah'=>$this->input->post("telpay"),

            'nama_ibu'=>$this->input->post("nmib"),
            'nik_ibu'=>$this->input->post("nikib"),
            'tempat_lahir_ibu'=>$this->input->post('tmptib'),
            'tanggal_lahir_ibu'=>$this->input->post('tglib'),
            'agama_ibu'=>$this->input->post("agmib"),
            'alamat_ibu'=>$this->input->post("alamtib"),
            'pekerjaan_ibu'=>$this->input->post("pkib"),
            'nomor_telepon_ibu'=>$this->input->post("telpib"),

            'nama_bayi'=>$this->input->post("nmbay"),
            'tempat_lahir_bayi'=>$this->input->post('tmptbay'),
            'tanggal_lahir_bayi'=>$this->input->post('tglbay'),
            'jk'=>$this->input->post('jk'),//bayi
            'tmpt_dilahirkan'=>$this->input->post("ttl"),//bayi
            'anak_ke'=>$this->input->post("ank"),//bayi
            'tgl_daftar'=>date("Y-m-d H:i:s"),
            'status'=>$this->input->post("status"),
        );

        $nik=$this->input->post("nik");
        $this->Aktakelahiran_model->insertData('akta_kelahiran',$data);
        $sql="insert berkas(nik) values (?)";
        $this->db->query($sql,array($nik));
        redirect("Upload_Kelahiran");
      }
    }

    function daftarkelahiran1(){
      $this->form_validation->set_rules('nik', 'NIK', 'required|numeric');


      if ($this->form_validation->run() == FALSE) {
        $this->load->view('web/daftar_kelahiran');
      } else {
        $data=array(
          'nik'=>$this->input->post('nik'),//pendaftar
          'nm_lengkap'=>$this->input->post('nm'),//pendaftar

          'nama_ayah'=>$this->input->post("nmay"),
          'nik_ayah'=>$this->input->post("nikay"),
          'tempat_lahir_ayah'=>$this->input->post('tmptay'),
          'tanggal_lahir_ayah'=>$this->input->post('tglay'),
          'agama_ayah'=>$this->input->post("agmay"),
          'alamat_ayah'=>$this->input->post("alamtay"),
          'pekerjaan_ayah'=>$this->input->post("pkay"),
          'nomor_telepon_ayah'=>$this->input->post("telpay"),

          'nama_ibu'=>$this->input->post("nmib"),
          'nik_ibu'=>$this->input->post("nikib"),
          'tempat_lahir_ibu'=>$this->input->post('tmptib'),
          'tanggal_lahir_ibu'=>$this->input->post('tglib'),
          'agama_ibu'=>$this->input->post("agmib"),
          'alamat_ibu'=>$this->input->post("alamtib"),
          'pekerjaan_ibu'=>$this->input->post("pkib"),
          'nomor_telepon_ibu'=>$this->input->post("telpib"),

          'nama_bayi'=>$this->input->post("nmbay"),
          'tempat_lahir_bayi'=>$this->input->post('tmptbay'),
          'tanggal_lahir_bayi'=>$this->input->post('tglbay'),
          'jk'=>$this->input->post('jk'),//bayi
          'tmpt_dilahirkan'=>$this->input->post("ttl"),//bayi
          'anak_ke'=>$this->input->post("ank"),//bayi
          'tgl_daftar'=>date("Y-m-d H:i:s"),
          'status'=>$this->input->post("status"),
        );

        $nik=$this->input->post("nik");
        $this->Aktakelahiran_model->insertData('akta_kelahiran',$data);
        $sql="insert berkas(nik) values (?)";
        $this->db->query($sql,array($nik));
        redirect("Upload_Kelahiran/index1");
      }
    }

    function cariweb() {
       $data['monitoring_kelahiran']=$this->Aktakelahiran_model->caridatatabel();
       if($data['monitoring_kelahiran']==null) {
          print 'Maaf data yang anda cari tidak ada atau keywordnya salah';
          print br(2);
          print anchor('Aktakelahiran/indexmonitoring','kembali');
          }
          else {
             $this->load->view('web/carimonitoring_kelahiran',$data); 

          }
    }

    function bantuankelahiran()
    {
    $this->load->helper('url');
    $this->load->library('session');
    $this->load->view('/web/bantuan_kelahiran');
    }

    function indexweb()
    {
      $this->load->helper('url');
      $this->load->library('session');
      $this->load->view('/web/kelahiran');
    }
    function berhasil()
    {
      $this->load->helper('url');
      $this->load->library('session');
      $this->load->view('/web/berhasil');
    }
    function indexmonitoring() {
        $data['monitoring_kelahiran'] = $this->Aktakelahiran_model->getAllDataKelahiran();
        $this->load->view('web/monitoring_kelahiran',$data);
  
    }
}