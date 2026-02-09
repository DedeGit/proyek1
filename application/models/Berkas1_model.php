<?php

class Berkas1_model extends CI_Model{
    function __construct(){
        parent::__construct();
    }

    public function view(){
        $this->load->library('pagination'); // Load librari paginationnya
        
        $query = "SELECT * FROM berkas_kk"; // Query untuk menampilkan semua data siswa
        
        $config['base_url'] = base_url('index.php/Berkas1/index');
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
        $data['berkas_kk'] = $this->db->query($query)->result();
        
        return $data;
      }
      
      public function view1(){
        $this->load->library('pagination'); // Load librari paginationnya
        
        $query = "SELECT * FROM berkas_kk"; // Query untuk menampilkan semua data siswa
        
        $config['base_url'] = base_url('index.php/Berkas1/indexAA');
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
        $data['berkas_kk'] = $this->db->query($query)->result();
        
        return $data;
      }

      public function view2(){
        $this->load->library('pagination'); // Load librari paginationnya
        
        $query = "SELECT * FROM berkas_kk"; // Query untuk menampilkan semua data siswa
        
        $config['base_url'] = base_url('index.php/Berkas1/indexBB');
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
        $data['berkas_kk'] = $this->db->query($query)->result();
        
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
        $this->db->where('id_berkass',$id)->update($table,$data);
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
    public function getAllDataBerkas1()
    {
        $this->db->order_by('id_berkass', 'ASC');
        $query = $this->db->get('berkas_kk');
        return $query->result();
    }
    function getDataBerkas1Edit($id){
        return $this->db->query("SELECT * from berkas_kk where id_berkass = '$id' ")->result();
    }
    function caridata(){
    $c = $this->input->POST ('cari');
    $this->load->library('pagination'); // Load librari paginationnya
        
    $query = "SELECT * FROM berkas_kk WHERE nik LIKE '%$c%'"; // Query untuk menampilkan semua data siswa
    
    $config['base_url'] = base_url('index.php/Berkas1/cari');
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
    $data['berkas_kk'] = $this->db->query($query)->result();
    
    return $data;
    }
    function caridata1(){
        $c = $this->input->POST ('cari');
        $this->load->library('pagination'); // Load librari paginationnya
            
        $query = "SELECT * FROM berkas_kk WHERE nik LIKE '%$c%'"; // Query untuk menampilkan semua data siswa
        
        $config['base_url'] = base_url('index.php/Berkas1/cari1');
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
        $data['berkas_kk'] = $this->db->query($query)->result();
        
        return $data;
        }
        function caridata2(){
            $c = $this->input->POST ('cari');
            $this->load->library('pagination'); // Load librari paginationnya
                
            $query = "SELECT * FROM berkas_kk WHERE nik LIKE '%$c%'"; // Query untuk menampilkan semua data siswa
            
            $config['base_url'] = base_url('index.php/Berkas1/cari2');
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
            $data['berkas_kk'] = $this->db->query($query)->result();
            
            return $data;
            }
}