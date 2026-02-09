<?php

class Pindahkeluar_model extends CI_Model{
    function __construct(){
        parent::__construct();
    }

    public function view1(){
        $this->load->library('pagination'); // Load librari paginationnya
        
        $query = "SELECT * FROM data_daerah"; // Query untuk menampilkan semua data siswa
        
        $config['base_url'] = base_url('index.php/Pindahdomisili/indexmonitoringadmin');
        $config['total_rows'] = $this->db->query($query)->num_rows();
        $config['per_page'] = 5;
        $config['uri_segment'] = 3;
        $config['num_links'] = 3;

           // Style Pagination
    // Agar bisa mengganti stylenya sesuai class2 yg ada di bootstrap
    $config['full_tag_open']   = '<ul class="pagination pagination-sm m-t-xs m-b-xs">';
    $config['full_tag_close']  = '</ul>';
    
    $config['first_link']      = 'First'; 
    $config['first_tag_open']  = '<li>';
    $config['first_tag_close'] = '</li>';
    
    $config['last_link']       = 'Last'; 
    $config['last_tag_open']   = '<li>';
    $config['last_tag_close']  = '</li>';
    
    $config['next_link']       = ' <i class="glyphicon glyphicon-menu-right"></i> '; 
    $config['next_tag_open']   = '<li>';
    $config['next_tag_close']  = '</li>';
    
    $config['prev_link']       = ' <i class="glyphicon glyphicon-menu-left"></i> '; 
    $config['prev_tag_open']   = '<li>';
    $config['prev_tag_close']  = '</li>';
    
    $config['cur_tag_open']    = '<li class="active"><a href="#">';
    $config['cur_tag_close']   = '</a></li>';
     
    $config['num_tag_open']    = '<li>';
    $config['num_tag_close']   = '</li>';
    // End style pagination
                
        $this->pagination->initialize($config); // Set konfigurasi paginationnya
        
        $page = ($this->uri->segment($config['uri_segment'])) ? $this->uri->segment($config['uri_segment']) : 0;
        $query .= " LIMIT ".$page.", ".$config['per_page'];
        
        $data['limit'] = $config['per_page'];
        $data['total_rows'] = $config['total_rows'];
        $data['pagination'] = $this->pagination->create_links(); // Generate link pagination nya sesuai config diatas
        $data['data_daerah'] = $this->db->query($query)->result();
        
        return $data;
      }
      public function view(){
        $this->load->library('pagination'); // Load librari paginationnya
        
        $query = "SELECT * FROM data_daerah"; // Query untuk menampilkan semua data siswa
        
        $config['base_url'] = base_url('index.php/Pindahdomisili/index');
        $config['total_rows'] = $this->db->query($query)->num_rows();
        $config['per_page'] = 5;
        $config['uri_segment'] = 3;
        $config['num_links'] = 3;

           // Style Pagination
    // Agar bisa mengganti stylenya sesuai class2 yg ada di bootstrap
    $config['full_tag_open']   = '<ul class="pagination pagination-sm m-t-xs m-b-xs">';
    $config['full_tag_close']  = '</ul>';
    
    $config['first_link']      = 'First'; 
    $config['first_tag_open']  = '<li>';
    $config['first_tag_close'] = '</li>';
    
    $config['last_link']       = 'Last'; 
    $config['last_tag_open']   = '<li>';
    $config['last_tag_close']  = '</li>';
    
    $config['next_link']       = ' <i class="glyphicon glyphicon-menu-right"></i> '; 
    $config['next_tag_open']   = '<li>';
    $config['next_tag_close']  = '</li>';
    
    $config['prev_link']       = ' <i class="glyphicon glyphicon-menu-left"></i> '; 
    $config['prev_tag_open']   = '<li>';
    $config['prev_tag_close']  = '</li>';
    
    $config['cur_tag_open']    = '<li class="active"><a href="#">';
    $config['cur_tag_close']   = '</a></li>';
     
    $config['num_tag_open']    = '<li>';
    $config['num_tag_close']   = '</li>';
    // End style pagination
                
        $this->pagination->initialize($config); // Set konfigurasi paginationnya
        
        $page = ($this->uri->segment($config['uri_segment'])) ? $this->uri->segment($config['uri_segment']) : 0;
        $query .= " LIMIT ".$page.", ".$config['per_page'];
        
        $data['limit'] = $config['per_page'];
        $data['total_rows'] = $config['total_rows'];
        $data['pagination'] = $this->pagination->create_links(); // Generate link pagination nya sesuai config diatas
        $data['data_daerah'] = $this->db->query($query)->result();
        
        return $data;
      }
    public function getAllData($table)
    {
        return $this->db->get($table)->result();
    }
    public function getSelectedData($table,$data)
    {
        return $this->db->get_where($table, $data);
    }
    function updateData($table,$data,$field_key)
    {
        $this->db->update($table,$data,$field_key);
    }
    function updateDatab($table,$data,$id)
    {
        $this->db->where('nik',$id)->update($table,$data);
    }
    function deleteData($table,$id)
    {
        $this->db->delete($table,$id);
    }
    function insertData($table,$data)
    {
        $this->db->insert($table,$data);
    }
    function manualQuery($q)
    {
        return $this->db->query($q);
    }
    public function getAllDataPindahkeluar()
    {
        $this->db->select('*');
        $this->db->from('data_daerah');
        $this->db->join('berkas_domisili', 'data_daerah.nik = berkas_domisili.nik');
        $query = $this->db->get();
        return $query->result();
    }
    function getDataPindahkeluarEdit($id){
        return $this->db->query("SELECT * from data_daerah where nik = '$id' ")->result();
    }

    function caridata1(){
    $c = $this->input->POST ('cari');
    $this->load->library('pagination'); // Load librari paginationnya
        
    $query = "SELECT * FROM data_daerah WHERE nik LIKE '%$c%' OR statussssss LIKE '%$c%'"; // Query untuk menampilkan semua data siswa
    
    $config['base_url'] = base_url('index.php/Pindahdomisili/cariadmin');
    $config['total_rows'] = $this->db->query($query)->num_rows();
    $config['per_page'] = 5;
    $config['uri_segment'] = 3;
    $config['num_links'] = 3;

       // Style Pagination
// Agar bisa mengganti stylenya sesuai class2 yg ada di bootstrap
$config['full_tag_open']   = '<ul class="pagination pagination-sm m-t-xs m-b-xs">';
$config['full_tag_close']  = '</ul>';

$config['first_link']      = 'First'; 
$config['first_tag_open']  = '<li>';
$config['first_tag_close'] = '</li>';

$config['last_link']       = 'Last'; 
$config['last_tag_open']   = '<li>';
$config['last_tag_close']  = '</li>';

$config['next_link']       = ' <i class="glyphicon glyphicon-menu-right"></i> '; 
$config['next_tag_open']   = '<li>';
$config['next_tag_close']  = '</li>';

$config['prev_link']       = ' <i class="glyphicon glyphicon-menu-left"></i> '; 
$config['prev_tag_open']   = '<li>';
$config['prev_tag_close']  = '</li>';

$config['cur_tag_open']    = '<li class="active"><a href="#">';
$config['cur_tag_close']   = '</a></li>';
 
$config['num_tag_open']    = '<li>';
$config['num_tag_close']   = '</li>';
// End style pagination
            
    $this->pagination->initialize($config); // Set konfigurasi paginationnya
    
    $page = ($this->uri->segment($config['uri_segment'])) ? $this->uri->segment($config['uri_segment']) : 0;
    $query .= " LIMIT ".$page.", ".$config['per_page'];
    
    $data['limit'] = $config['per_page'];
    $data['total_rows'] = $config['total_rows'];
    $data['pagination'] = $this->pagination->create_links(); // Generate link pagination nya sesuai config diatas
    $data['data_daerah'] = $this->db->query($query)->result();
    
    return $data;
    }
    function caridata(){
        $c = $this->input->POST ('cari');
        $this->load->library('pagination'); // Load librari paginationnya
            
        $query = "SELECT * FROM data_daerah WHERE nik LIKE '%$c%' OR nm_lengkap LIKE '%$c%' OR no_kk LIKE '%$c%' OR nm_kpl_keluarga LIKE '%$c%'"; // Query untuk menampilkan semua data siswa
        
        $config['base_url'] = base_url('index.php/Pindahdomisili/cari');
        $config['total_rows'] = $this->db->query($query)->num_rows();
        $config['per_page'] = 5;
        $config['uri_segment'] = 3;
        $config['num_links'] = 3;
    
           // Style Pagination
    // Agar bisa mengganti stylenya sesuai class2 yg ada di bootstrap
    $config['full_tag_open']   = '<ul class="pagination pagination-sm m-t-xs m-b-xs">';
    $config['full_tag_close']  = '</ul>';
    
    $config['first_link']      = 'First'; 
    $config['first_tag_open']  = '<li>';
    $config['first_tag_close'] = '</li>';
    
    $config['last_link']       = 'Last'; 
    $config['last_tag_open']   = '<li>';
    $config['last_tag_close']  = '</li>';
    
    $config['next_link']       = ' <i class="glyphicon glyphicon-menu-right"></i> '; 
    $config['next_tag_open']   = '<li>';
    $config['next_tag_close']  = '</li>';
    
    $config['prev_link']       = ' <i class="glyphicon glyphicon-menu-left"></i> '; 
    $config['prev_tag_open']   = '<li>';
    $config['prev_tag_close']  = '</li>';
    
    $config['cur_tag_open']    = '<li class="active"><a href="#">';
    $config['cur_tag_close']   = '</a></li>';
     
    $config['num_tag_open']    = '<li>';
    $config['num_tag_close']   = '</li>';
    // End style pagination
                
        $this->pagination->initialize($config); // Set konfigurasi paginationnya
        
        $page = ($this->uri->segment($config['uri_segment'])) ? $this->uri->segment($config['uri_segment']) : 0;
        $query .= " LIMIT ".$page.", ".$config['per_page'];
        
        $data['limit'] = $config['per_page'];
        $data['total_rows'] = $config['total_rows'];
        $data['pagination'] = $this->pagination->create_links(); // Generate link pagination nya sesuai config diatas
        $data['data_daerah'] = $this->db->query($query)->result();
        
        return $data;
        }
        function caridatatabel(){
            $c = $this->input->POST ('cari');
            $this->db->select('*');
            $this->db->from('data_daerah');
            $this->db->join('berkas_domisili', 'data_daerah.nik = berkas_domisili.nik');
            $this->db->like('berkas_domisili.nik', $c);
            $query = $this->db->get();
            return $query->result(); 
            }
}