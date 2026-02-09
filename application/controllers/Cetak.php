<?php
ob_start();
defined('BASEPATH') OR exit('No direct script access allowed');

class Cetak extends CI_Controller {
	public function index($offset = null)
	{
		$this->load->helper('url');
		$this->load->library('session');
		
		 $this->load->database();
		  $this->load->model('Pindahkeluar_model');
		  $this->load->model('Pindahkeluar1_model');

		 $id=$this->uri->segment(3);
		 $this->db->select('*');
         $this->db->from('data_daerah');
         $this->db->where('nik', $id );
	     $query = $this->db->get();
		 $data['cetak_keluar']=$query->result();

		 $nik=$this->uri->segment(4);
		 $this->db->select('*');
         $this->db->from('data_daerah_tujuan');
         $this->db->where('nik', $nik );
	     $query1 = $this->db->get();
		 $data1['cetak_tujuan']=$query1->result();
		 $this->load->view('web/cetak',array_merge($data,$data1));
		
		}

		public function cetak_kelahiran()
	{
		$this->load->helper('url');
		$this->load->library('session');
		
		 $this->load->database();
		  $this->load->model('Aktakelahiran_model');
		  $this->load->model('Berkas_model');

		 $nik=$this->uri->segment(3);
		 $this->db->select('*');
         $this->db->from('akta_kelahiran');
         $this->db->where('nik', $nik );
	     $query = $this->db->get();
		 $data['cetak_kelahiran']=$query->result();

		 $id=$this->uri->segment(4);
		 $this->db->select('*');
         $this->db->from('berkas');
         $this->db->where('id_berkas', $id );
	     $query1 = $this->db->get();
		 $data1['cetak_berkaslahir']=$query1->result();
		 $this->load->view('web/cetak_kelahiran',array_merge($data,$data1));
		
		}

		public function acetak_kelahiran()
	{
		$this->load->helper('url');
		$this->load->library('session');
		
		 $this->load->database();
		  $this->load->model('Aktakelahiran_model');
		  $this->load->model('Berkas_model');

		 $nik=$this->uri->segment(3);
		 $this->db->select('*');
         $this->db->from('akta_kelahiran');
         $this->db->where('nik', $nik );
	     $query = $this->db->get();
		 $data['cetak_kelahiran']=$query->result();

		 $id=$this->uri->segment(4);
		 $this->db->select('*');
         $this->db->from('berkas');
         $this->db->where('id_berkas', $id );
	     $query1 = $this->db->get();
		 $data1['cetak_berkaslahir']=$query1->result();
		 $this->load->view('admin/cetak_kelahiran',array_merge($data,$data1));
		
		}

		public function view_kelahiran()
	{
		$this->load->helper('url');
		$this->load->library('session');
		
		 $this->load->database();
		  $this->load->model('Aktakelahiran_model');
		  $this->load->model('Berkas_model');

		 $nik=$this->uri->segment(3);
		 $this->db->select('*');
         $this->db->from('akta_kelahiran');
         $this->db->where('nik', $nik );
	     $query = $this->db->get();
		 $data['cetak_kelahiran']=$query->result();

		 $id=$this->uri->segment(4);
		 $this->db->select('*');
         $this->db->from('berkas');
         $this->db->where('id_berkas', $id );
	     $query1 = $this->db->get();
		 $data1['cetak_berkaslahir']=$query1->result();
		 $this->load->view('web/view_kelahiran',array_merge($data,$data1));
		
		}

		public function cetak_kk()
	{
		$this->load->helper('url');
		$this->load->library('session');
		
		 $this->load->database();
		  $this->load->model('Kartukeluarga_model');
		  $this->load->model('Berkas1_model');

		 $nik=$this->uri->segment(3);
		 $this->db->select('*');
         $this->db->from('kartu_keluarga');
         $this->db->where('nik', $nik );
	     $query = $this->db->get();
		 $data['cetak_kk']=$query->result();

		 $id=$this->uri->segment(4);
		 $this->db->select('*');
         $this->db->from('berkas_kk');
         $this->db->where('id_berkass', $id );
	     $query1 = $this->db->get();
		 $data1['cetak_berkaskk']=$query1->result();
		 $this->load->view('web/cetak_kk',array_merge($data,$data1));
		
		}

		public function acetak_kk()
	{
		$this->load->helper('url');
		$this->load->library('session');
		
		 $this->load->database();
		  $this->load->model('Kartukeluarga_model');
		  $this->load->model('Berkas1_model');

		 $nik=$this->uri->segment(3);
		 $this->db->select('*');
         $this->db->from('kartu_keluarga');
         $this->db->where('nik', $nik );
	     $query = $this->db->get();
		 $data['cetak_kk']=$query->result();

		 $id=$this->uri->segment(4);
		 $this->db->select('*');
         $this->db->from('berkas_kk');
         $this->db->where('id_berkass', $id );
	     $query1 = $this->db->get();
		 $data1['cetak_berkaskk']=$query1->result();
		 $this->load->view('admin/cetak_kk',array_merge($data,$data1));
		
		}

		public function view_kk()
	{
		$this->load->helper('url');
		$this->load->library('session');
		
		 $this->load->database();
		  $this->load->model('Kartukeluarga_model');
		  $this->load->model('Berkas1_model');

		 $nik=$this->uri->segment(3);
		 $this->db->select('*');
         $this->db->from('kartu_keluarga');
         $this->db->where('nik', $nik );
	     $query = $this->db->get();
		 $data['cetak_kk']=$query->result();

		 $id=$this->uri->segment(4);
		 $this->db->select('*');
         $this->db->from('berkas_kk');
         $this->db->where('id_berkass', $id );
	     $query1 = $this->db->get();
		 $data1['cetak_berkaskk']=$query1->result();
		 $this->load->view('web/view_kk',array_merge($data,$data1));
		
		}

		public function view_kritik()
		{
			$this->load->helper('url');
			$this->load->library('session');
			
			 $this->load->database();
			  $this->load->model('Kritik_model');
			  $this->load->model('Berkas2_model');
	
			 $nik=$this->uri->segment(3);
			 $this->db->select('*');
			 $this->db->from('kritik');
			 $this->db->where('nik', $nik );
			 $query = $this->db->get();
			 $data['cetak_kr']=$query->result();
	
			 $id=$this->uri->segment(4);
			 $this->db->select('*');
			 $this->db->from('berkas_kr');
			 $this->db->where('id_berkasss', $id );
			 $query1 = $this->db->get();
			 $data1['cetak_berkaskr']=$query1->result();
			 $this->load->view('web/view_kr',array_merge($data,$data1));
			
			}
			public function view_saran()
			{
				$this->load->helper('url');
				$this->load->library('session');
				
				 $this->load->database();
				  $this->load->model('Saran_model');
				  $this->load->model('Berkas3_model');
		
				 $nik=$this->uri->segment(3);
				 $this->db->select('*');
				 $this->db->from('saran');
				 $this->db->where('nik', $nik );
				 $query = $this->db->get();
				 $data['cetak_sr']=$query->result();
		
				 $id=$this->uri->segment(4);
				 $this->db->select('*');
				 $this->db->from('berkas_sr');
				 $this->db->where('id_berkassss', $id );
				 $query1 = $this->db->get();
				 $data1['cetak_berkassr']=$query1->result();
				 $this->load->view('web/view_sr',array_merge($data,$data1));
				
				}
				public function cetak_sktm()
				{
					$this->load->helper('url');
					$this->load->library('session');
					
					 $this->load->database();
					  $this->load->model('Sktm_model');
					  $this->load->model('Berkas4_model');
			
					 $nik=$this->uri->segment(3);
					 $this->db->select('*');
					 $this->db->from('sktm');
					 $this->db->where('nik', $nik );
					 $query = $this->db->get();
					 $data['cetak_sktm']=$query->result();
			
					 $id=$this->uri->segment(4);
					 $this->db->select('*');
					 $this->db->from('berkas_sktm');
					 $this->db->where('id_berkasssss', $id );
					 $query1 = $this->db->get();
					 $data1['cetak_berkassktm']=$query1->result();
					 $this->load->view('web/cetak_sktm',array_merge($data,$data1));
					
					}
			
					public function acetak_sktm()
				{
					$this->load->helper('url');
					$this->load->library('session');
					
					 $this->load->database();
					  $this->load->model('Sktm_model');
					  $this->load->model('Berkas4_model');
			
					 $nik=$this->uri->segment(3);
					 $this->db->select('*');
					 $this->db->from('sktm');
					 $this->db->where('nik', $nik );
					 $query = $this->db->get();
					 $data['cetak_sktm']=$query->result();
			
					 $id=$this->uri->segment(4);
					 $this->db->select('*');
					 $this->db->from('berkas_sktm');
					 $this->db->where('id_berkasssss', $id );
					 $query1 = $this->db->get();
					 $data1['cetak_berkassktm']=$query1->result();
					 $this->load->view('admin/cetak_sktm',array_merge($data,$data1));
					
					}
			
					public function view_sktm()
				{
					$this->load->helper('url');
					$this->load->library('session');
					
					 $this->load->database();
					  $this->load->model('Sktm_model');
					  $this->load->model('Berkas4_model');
			
					 $nik=$this->uri->segment(3);
					 $this->db->select('*');
					 $this->db->from('sktm');
					 $this->db->where('nik', $nik );
					 $query = $this->db->get();
					 $data['cetak_sktm']=$query->result();
			
					 $id=$this->uri->segment(4);
					 $this->db->select('*');
					 $this->db->from('berkas_sktm');
					 $this->db->where('id_berkasssss', $id );
					 $query1 = $this->db->get();
					 $data1['cetak_berkassktm']=$query1->result();
					 $this->load->view('web/view_sktm',array_merge($data,$data1));
					
					}
					public function cetak_domisili()
					{
						$this->load->helper('url');
						$this->load->library('session');
						
						 $this->load->database();
						  $this->load->model('Pindahkeluar_model');
						  $this->load->model('Berkas5_model');
				
						 $nik=$this->uri->segment(3);
						 $this->db->select('*');
						 $this->db->from('data_daerah');
						 $this->db->where('nik', $nik );
						 $query = $this->db->get();
						 $data['cetak_domisili']=$query->result();
				
						 $id=$this->uri->segment(4);
						 $this->db->select('*');
						 $this->db->from('berkas_domisili');
						 $this->db->where('id_berkassssss', $id );
						 $query1 = $this->db->get();
						 $data1['cetak_berkasdomisili']=$query1->result();
						 $this->load->view('web/cetak',array_merge($data,$data1));
						
						}
				
						public function acetak_domisili()
					{
						$this->load->helper('url');
						$this->load->library('session');
						
						 $this->load->database();
						  $this->load->model('Pindahkeluar_model');
						  $this->load->model('Berkas5_model');
				
						 $nik=$this->uri->segment(3);
						 $this->db->select('*');
						 $this->db->from('data_daerah');
						 $this->db->where('nik', $nik );
						 $query = $this->db->get();
						 $data['cetak_domisili']=$query->result();
				
						 $id=$this->uri->segment(4);
						 $this->db->select('*');
						 $this->db->from('berkas_domisili');
						 $this->db->where('id_berkassssss', $id );
						 $query1 = $this->db->get();
						 $data1['cetak_berkasdomisili']=$query1->result();
						 $this->load->view('admin/cetak_domisili',array_merge($data,$data1));
						
						}
				
						public function view_domisili()
					{
						$this->load->helper('url');
						$this->load->library('session');
						
						 $this->load->database();
						  $this->load->model('Pindahkeluar_model');
						  $this->load->model('Berkas5_model');
				
						 $nik=$this->uri->segment(3);
						 $this->db->select('*');
						 $this->db->from('data_daerah');
						 $this->db->where('nik', $nik );
						 $query = $this->db->get();
						 $data['cetak_domisili']=$query->result();
				
						 $id=$this->uri->segment(4);
						 $this->db->select('*');
						 $this->db->from('berkas_domisili');
						 $this->db->where('id_berkassssss', $id );
						 $query1 = $this->db->get();
						 $data1['cetak_berkasdomisili']=$query1->result();
						 $this->load->view('web/view_domisili',array_merge($data,$data1));
						
						}
	}
