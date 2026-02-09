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
                      <li><a href="<?php echo base_url()?>index.php/Pindahdomisili1">Data Tujuan</a></li>
                      <li class="active">Edit Data Tujuan</li>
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
      <h3>Edit Data Asal</h3>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="col-md-12">
          <div class="box box-primary">
            <div class="box-body pad table-responsive">
            <div  class="form-horizontal">

                                    <?php
                                            if(isset($data_pindahkeluar1)){
                                                foreach($data_pindahkeluar1 as $row){
                                                  $id = $row->id_tujuan;
                                            ?>
          <?php echo form_open_multipart('Pindahdomisili1/simpanedittambah/'.$id)?> 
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
                      <h4 class="box-title">Alasan</h4>
                    </div>
                    <div class="col-sm-3">
                    <input type="text" id="alsn" value="<?php echo $row->alasan; ?>" name="alsn" ><br>
                    <select name="alsn" id="alsn" class="form-control">
                    <option value="<?php echo $row->alasan; ?>">--Pilih--</option>
                    <option value="Pekerjaan">Pekerjaan</option>
                    <option value="Pendidikan">Pendidikan</option>
                    <option value="Keamanan">Keamanan</option>
                    <option value="Kesehatan">Kesehatan</option>
                    <option value="Perumahan">Perumahan</option>
                    <option value="Keluarga">Keluarga</option>
                    <option value="Lainnya">Lainnya</option>
                    </select >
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
                      <textarea id="almtt" name="almtt" rows="2" cols="130,9" value="<?php echo $row->almt_tjuan; ?>" required><?php echo $row->almt_tjuan; ?></textarea>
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
                      <textarea id="rtt" name="rtt" rows="2" cols="130,9" value="<?php echo $row->rtt; ?>" required><?php echo $row->rtt; ?></textarea>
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
                      <textarea id="rww" name="rww" rows="2" cols="130,9" value="<?php echo $row->rww; ?>" required><?php echo $row->rww; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Dusun</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="dsn" name="dsn" rows="2" cols="130,9" value="<?php echo $row->dusunn; ?>" required><?php echo $row->dusunn; ?></textarea>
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
                      <textarea id="prov" name="prov" rows="2" cols="130,9" value="<?php echo $row->provinsii; ?>" required><?php echo $row->provinsii; ?></textarea>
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
                      <textarea id="kabb" name="kabb" rows="2" cols="130,9" value="<?php echo $row->kabupatenn; ?>" required><?php echo $row->kabupatenn; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Kecematan</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="kecc" name="kecc" rows="2" cols="130,9" value="<?php echo $row->kecamatann; ?>" required><?php echo $row->kecamatann; ?></textarea>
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
                      <textarea id="kell" name="kell" rows="2" cols="130,9" value="<?php echo $row->kelurahann; ?>" required><?php echo $row->kelurahann; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Kode POS</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="ps" name="ps" rows="2" cols="130,9" value="<?php echo $row->kode_pos; ?>" required><?php echo $row->kode_pos; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Jenis Kepindahan</h4>
                    </div>
                    <div class="box-body pad">
                    <input type="text" id="jk" value="<?php echo $row->jenis_kep; ?>" name="jk" required><br>

                      <input type="radio" id="jk" value="Kep. Keluarga dan Seluruh Anggota" name="jk" ><label class="light">Kep. Keluarga dan Seluruh Anggota</label><br>
                      <input type="radio" id="jk" value="Kep. Keluarga" name="jk" ><label class="light">Kep. Keluarga</label><br>
                      <input type="radio" id="jk" value="Kep. Anggota Keluarga" name="jk" ><label class="light">Kep. Anggota Keluarga</label><br>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Status KK bagi Yang Tidak Pindah</h4>
                    </div>
                    <div class="box-body pad">
                    <input type="text" id="ytp" value="<?php echo $row->status_kktp; ?>" name="ytp" required><br>
                      <input type="radio" id="ytp" value="Numpang KK" name="ytp" ><label class="light">Numpang KK</label><br>
                      <input type="radio" id="ytp" value="Membuat KK Baru" name="ytp" ><label class="light">Membuat KK Baru</label><br>
                      <input type="radio" id="ytp" value="Nomor KK Tetap" name="ytp" ><label class="light">Nomor KK Tetap</label><br>

                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Status KK bagi Yang Pindah</h4>
                    </div>
                    <div class="box-body pad">
                    <input type="text" id="yp" value="<?php echo $row->jenis_kep; ?>" name="yp" required><br>
                      <input type="radio" id="yp" value="Numpang KK" name="yp" ><label class="light">Numpang KK</label><br>
                      <input type="radio" id="yp" value="Membuat KK Baru" name="yp" ><label class="light">Membuat KK Baru</label><br>
                      <input type="radio" id="yp" value="Nomor KK Tetap" name="yp" ><label class="light">Nomor KK Tetap</label><br>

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