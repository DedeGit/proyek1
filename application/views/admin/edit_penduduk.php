<!DOCTYPE HTML>
<html>
<head>
<title>PATIN ASMA</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Augment Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
 <!-- Bootstrap Core CSS -->
<link href="<?php echo base_url();?>/assets/admin/css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<!-- Custom CSS -->
<link href="<?php echo base_url();?>/assets/admin/css/style.css" rel='stylesheet' type='text/css' />
<!-- Graph CSS -->
<link href="<?php echo base_url();?>/assets/admin/css/font-awesome.css" rel="stylesheet"> 
<!-- jQuery -->
<link href='//fonts.googleapis.com/css?family=Roboto:700,500,300,100italic,100,400' rel='stylesheet' type='text/css'>
<!-- lined-icons -->
<link rel="stylesheet" href="<?php echo base_url();?>/assets/admin/css/icon-font.min.css" type='text/css' />
<!-- //lined-icons -->
<script src="<?php echo base_url();?>/assets/admin/js/jquery-1.10.2.min.js"></script>
<script src="<?php echo base_url();?>/assets/admin/js/amcharts.js"></script>  
<script src="<?php echo base_url();?>/assets/admin/js/serial.js"></script>  
<script src="<?php echo base_url();?>/assets/admin/js/light.js"></script> 
<script src="<?php echo base_url();?>/assets/admin/js/radar.js"></script> 
<link href="<?php echo base_url();?>/assets/admin/css/barChart.css" rel='stylesheet' type='text/css' />
<link href="<?php echo base_url();?>/assets/admin/css/fabochart.css" rel='stylesheet' type='text/css' />
<script src="https://cdn.ckeditor.com/4.5.7/standard/ckeditor.js"></script>
<!--clock init-->
<script src="<?php echo base_url();?>/assets/admin/js/css3clock.js"></script>
<!--Easy Pie Chart-->
<!--skycons-icons-->
<script src="<?php echo base_url();?>/assets/admin/js/skycons.js"></script>

<script src="<?php echo base_url();?>/assets/admin/js/jquery.easydropdown.js"></script>

<!--//skycons-icons-->
</head> 
<body>
   <div class="page-container">
   <!--/content-inner-->
  <div class="left-content">
     <div class="inner-content">
    <!-- header-starts -->
      <div class="header-section">
              <!--/profile_details-->
                <div class="profile_details_left">
                  <ul class="nofitications-dropdown">
                      <li class="dropdown note">
                      <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i></i> <span class="badge"></span></a>     
                    </li>
                                   
              <div class="clearfix"></div>  
                </ul>
              </div>
              <div class="clearfix"></div>  
              <!--//profile_details-->
            </div>
            <!--//menu-right-->
          <div class="clearfix"></div>
        </div>
          <!-- //header-ends -->
            <div class="outter-wp">
                  <div class="sub-heard-part">
                     <ol class="breadcrumb m-b-0">
                      <li><a href="<?php echo base_url()?>index.php/Data_Penduduk">Data Penduduk</a></li>
                      <li class="active">Edit Data Penduduk</li>
                    </ol>
                     </div>
                     
<?php
 $message = $this->session->flashdata('notif');
    if($message){
        echo '<div class="alert alert-warning">' .$message. '</div>';
    }?>
                              
  <!--<script>
    window.print();
</script>-->

    <section class="content-header">
      <h3>Edit Data Data Penduduk</h3>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="col-md-12">
          <div class="box box-primary">
            <div class="box-body pad table-responsive">
            <div  class="form-horizontal">

                                    <?php
                                            if(isset($data_penduduk)){
                                                foreach($data_penduduk as $row){
                                                  $id = $row->nik;
                                            ?>
          <?php echo form_open_multipart('Data_Penduduk/simpanedit/'.$id)?> 
                <br>
                    <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">NIK</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="nik" name="nik" rows="2" cols="130,9" value="<?php echo $row->nik; ?>" readonly><?php echo $row->nik; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>  

                 <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Nama Lengkap</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="nml" name="nml" rows="2" cols="130,9" value="<?php echo $row->nama; ?>" required><?php echo $row->nama; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>  

                 <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Tempat Lahir</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="tmpt" name="tmpt" rows="2" cols="130,9" value="<?php echo $row->tempatLahir; ?>" required><?php echo $row->tempatLahir; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>  

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Tanggal Lahir</h4>
                    </div>
                    <div class="box-body pad">
                      <input id="tgl" name="tgl" value="<?php echo $row->tanggalLahir; ?>" class="form-control" type="date" rows="1" cols="73" placeholder="Tanggal Lahir" required></input>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Jenis Kelamin</h4>
                    </div>
                    <div class="box-body pad">
                      <input type="text" id="jk" value="<?php echo $row->jenisKelamin; ?>" name="jk" required><br>
                      <input type="radio" id="jk" value="Laki - Laki" name="jk" ><label class="light">Laki - Laki</label><br>
                      <input type="radio" id="jk" value="Perempuan" name="jk" ><label class="light">Perempuan</label>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Alamat</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="alamt" name="alamt" rows="2" cols="130,9" value="<?php echo $row->alamat; ?>" required><?php echo $row->alamat; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">RT</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="rt" name="rt" rows="2" cols="130,9" value="<?php echo $row->rt; ?>" required><?php echo $row->rt; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">RW</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="rw" name="rw" rows="2" cols="130,9" value="<?php echo $row->rw; ?>" required><?php echo $row->rw; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Kelurahan</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="kel" name="kel" rows="2" cols="130,9" value="<?php echo $row->kelurahan; ?>" required><?php echo $row->kelurahan; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Kecamatan</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="kec" name="kec" rows="2" cols="130,9" value="<?php echo $row->kecamatan; ?>" required><?php echo $row->kecamatan; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Kabupaten</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="kab" name="kab" rows="2" cols="130,9" value="<?php echo $row->kabupaten; ?>" required><?php echo $row->kabupaten; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Provinsi</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="prov" name="prov" rows="2" cols="130,9" value="<?php echo $row->provinsi; ?>" required><?php echo $row->provinsi; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Agama</h4>
                    </div>
                    <div class="col-sm-3">
                    <input type="text" id="agm" value="<?php echo $row->agama; ?>" name="agm" required><br>
                    <select name="agm" id="agm" class="form-control">
                    <option value="<?php echo $row->agama; ?>">--Pilih--</option>
                    <option value="Islam">Islam</option>
                    <option value="Protestan">Protestan</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Buddha">Buddha</option>
                    <option value="Khonghucu">Khonghucu</option>
                    </select >
                  </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Pendidikan</h4>
                      </div>
                      <div class="col-sm-3">
                      <input type="text" id="pddkn" value="<?php echo $row->pendidikan; ?>" name="pddkn" required><br>
                    <select name="pddkn" id="pddkn" class="form-control" >
                    <option value="<?php echo $row->pendidikan; ?>">--Pilih--</option>
                    <option value="Tidak/Belum Sekolah">Tidak/Belum Sekolah</option>
                    <option value="Belum Tamat SD/Sederajat">Belum Tamat SD/Sederajat</option>
                    <option value="Tamat SD/Sederajat">Tamat SD/Sederajat</option>
                    <option value="SLTP/Sederajat">SLTP/Sederajat</option>
                    <option value="SLTA/Sederajat">SLTA/Sederajat</option>
                    <option value="Diploma I/II">Diploma I/II</option>
                    <option value="Akademi/Diploma III/S.Muda">Akademi/Diploma III/S.Muda</option>
                    <option value="Diploma IV/Strata I">Diploma IV/Strata I</option>
                    <option value="Strata II">Strata II</option>
                    <option value="Strata III">Strata III</option>
                    </select >
                  </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Status Perkawinan</h4>
                      </div>
                      <div class="col-sm-3">
                      <input type="text" id="kwn" value="<?php echo $row->statusPerkawinan; ?>" name="kwn" required><br>
                      <select name="kwn" class="form-control" id="kwn">
                    <option value="<?php echo $row->statusPerkawinan; ?>">--Pilih--</option>
                    <option value="Belum Kawin">Belum Kawin</option>
                    <option value="Kawin">Kawin</option>
                    <option value="Cerai Hidup">Cerai Hidup</option>
                    <option value="Cerai Mati">Cerai Mati</option> 
                    </select>
                  </div>
                  </div>
                  </div>
                </div>


                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Pekerjaan</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="pkjn" name="pkjn" rows="2" cols="130,9" value="<?php echo $row->pekerjaan; ?>" required><?php echo $row->pekerjaan; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

 
                                        
                  <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <!-- /. tools -->
                    </div>
                    <!-- /.box-header -->
                    <div align="center">
                      <button type="submit" class="btn btn-danger">Simpan</button>
                    </div>
                  </div>
                  </div>
          <!-- /.box -->
        </div>
                  <?php }
                                             }
                                                ?>
</div>
</div>
</div>
</section>

                </div>
              </div>
        <!--//content-inner-->
      <!--/sidebar-menu-->
        <div class="sidebar-menu">
          <header class="logo">
					<a href="#" class="sidebar-icon"> <span class="fa fa-bars"></span> </a><span id="logo"> <h1><?php echo $this->session->userdata('NAMA')?> </h1></span>
					<!--<img id="logo" src="" alt="Logo"/>--> 
				  </a> 
				</header>
			<div style="border-top:1px solid rgba(69, 74, 84, 0.7)"></div>
			<!--/down-->
							<div class="down">	
									<a href="<?php echo base_url('uploads/'.$this->session->userdata('FOTO'))?>"><img src="<?php echo base_url('uploads/'.$this->session->userdata('FOTO'))?>" width="70" height="70" alt="User profile picture"></a>
									  <a><span class=" name-caret"><h5 class="profile-username text-center"><?php echo $this->session->userdata('EMAIL')?> </h5></span></a>

									<ul>
									<li><a class="tooltips" href="<?php echo base_url()?>index.php/Data_User/profile"><span>Profile</span><i class="lnr lnr-user"></i></a></li>
										<li><a class="tooltips" href="<?php echo base_url()?>index.php/User/logout"><span>Log out</span><i class="lnr lnr-power-switch"></i></a></li>
										</ul>
							</div>

                 <!--//down-->
                           <div class="menu">
                           <ul id="menu" >
										<li><a href="<?php echo base_url()?>index.php/User"><i class="lnr lnr-apartment"></i> <span>Home</span></a></li>
										<li><a href="<?php echo base_url()?>index.php/Data_User"><i class="fa fa-file-text-o"></i> <span>Data Admin</span></a></li>		
                    <li><a href="<?php echo base_url()?>index.php/Data_Penduduk"><i class="fa fa-file-text-o"></i> <span>Data Penduduk</span></a></li>									
										<li id="menu-academico" ><a href=""><i class="fa fa-pencil-square-o"></i> <span>Kelola PATIN</span> <span class="fa fa-angle-right" style="float: right"></span></a>
										  <ul id="menu-academico-sub" >
										    <li id="menu-academico-boletim" ><a href="<?php echo base_url()?>index.php/Aktakelahiran">Akta Kelahiran</a></li>
										    <li id="menu-academico-boletim" ><a href="<?php echo base_url()?>index.php/Kartukeluarga">Kartu Keluarga</a></li>
											<li id="menu-academico-boletim" ><a href="<?php echo base_url()?>index.php/Pindahdomisili">Pindah Domisili</a></li>
											<li id="menu-academico-boletim" ><a href="<?php echo base_url()?>index.php/Sktm">SKTM</a></li>
										  </ul>
									 	</li>
										 <li id="menu-academico" ><a href=""><i class="fa fa-pencil-square-o"></i> <span>Kelola ASMA</span> <span class="fa fa-angle-right" style="float: right"></span></a>
										  <ul id="menu-academico-sub" >
										    <li id="menu-academico-boletim" ><a href="<?php echo base_url()?>index.php/Kritik">Kritik</a></li>
										    <li id="menu-academico-boletim" ><a href="<?php echo base_url()?>index.php/Saran">Saran</a></li>
										  </ul>
									 	</li>
										<li id="menu-academico" ><a href=""><i class="fa fa-pencil-square-o"></i> <span>Berkas PATIN</span> <span class="fa fa-angle-right" style="float: right"></span></a>
										  <ul id="menu-academico-sub" >
										    <li id="menu-academico-boletim" ><a href="<?php echo base_url()?>index.php/Berkas">Berkas Kelahiran</a></li>
										    <li id="menu-academico-boletim" ><a href="<?php echo base_url()?>index.php/Berkas1">Berkas Kartu Keluarga</a></li>
                        <li id="menu-academico-boletim" ><a href="<?php echo base_url()?>index.php/Berkas5">Berkas Pindah Domisili</a></li>
											<li id="menu-academico-boletim" ><a href="<?php echo base_url()?>index.php/Berkas4">Berkas SKTM</a></li>
										  </ul>
									 	</li>
										 <li id="menu-academico" ><a href=""><i class="fa fa-pencil-square-o"></i> <span>Berkas ASMA</span> <span class="fa fa-angle-right" style="float: right"></span></a>
										  <ul id="menu-academico-sub" >
										    <li id="menu-academico-boletim" ><a href="<?php echo base_url()?>index.php/Berkas2">Berkas Kritik</a></li>
										    <li id="menu-academico-boletim" ><a href="<?php echo base_url()?>index.php/Berkas3">Berkas Saran</a></li>
										  </ul>
									 	</li>
								  </ul>
                </div>
                </div>
                <div class="clearfix"></div>    
              </div>
              <script>
              var toggle = true;
                    
              $(".sidebar-icon").click(function() {                
                if (toggle)
                {
                $(".page-container").addClass("sidebar-collapsed").removeClass("sidebar-collapsed-back");
                $("#menu span").css({"position":"absolute"});
                }
                else
                {
                $(".page-container").removeClass("sidebar-collapsed").addClass("sidebar-collapsed-back");
                setTimeout(function() {
                  $("#menu span").css({"position":"relative"});
                }, 400);
                }
                      
                      toggle = !toggle;
                    });
               $(function () {
    // Replace the <textarea id="editor1"> with a CKEditor
    // instance, using default configuration.
    CKEDITOR.replace('editor1');
    //bootstrap WYSIHTML5 - text editor
    $(".textarea").wysihtml5();
  });
              </script>
<!--js -->
<link rel="stylesheet" href="<?php echo base_url();?>/assets/admin/css/vroom.css">
<script type="text/javascript" src="<?php echo base_url();?>/assets/admin/js/vroom.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/admin/js/TweenLite.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>/assets/admin/js/CSSPlugin.min.js"></script>
<script src="<?php echo base_url();?>/assets/admin/js/jquery.nicescroll.js"></script>
<script src="<?php echo base_url();?>/assets/admin/js/scripts.js"></script>

<!-- Bootstrap Core JavaScript -->
   <script src="<?php echo base_url();?>/assets/admin/js/bootstrap.min.js"></script>
</body>
</html>