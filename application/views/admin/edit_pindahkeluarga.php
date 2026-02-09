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
                                            if(isset($data_pindahkeluarga)){
                                                foreach($data_pindahkeluarga as $row){
                                                  $id = $row->id_keluarga;
                                            ?>
          <?php echo form_open_multipart('Pindahkeluarga/simpanedittambah/'.$id)?> 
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
                      <h4 class="box-title">Nama Keluarga 1</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="nm1" name="nm1" rows="2" cols="130,9" value="<?php echo $row->nama1; ?>" ><?php echo $row->nama1; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">NIK keluarga 1</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="nik1" name="nik1" rows="2" cols="130,9" value="<?php echo $row->nik1; ?>" ><?php echo $row->nik1; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Masa Berlaku KTP s/d Keluarga 1</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="mb1" name="mb1" rows="2" cols="130,9" value="<?php echo $row->mb1; ?>" ><?php echo $row->mb1; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">SHDK keluarga 1</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="sh1" name="sh1" rows="2" cols="130,9" value="<?php echo $row->sh1; ?>" ><?php echo $row->sh1; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Nama Keluarga 2</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="nm2" name="nm2" rows="2" cols="130,9" value="<?php echo $row->nama2; ?>" ><?php echo $row->nama2; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">NIK keluarga 2</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="nik2" name="nik2" rows="2" cols="130,9" value="<?php echo $row->nik2; ?>" ><?php echo $row->nik2; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Masa Berlaku KTP s/d Keluarga 2</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="mb2" name="mb2" rows="2" cols="130,9" value="<?php echo $row->mb2; ?>" ><?php echo $row->mb2; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">SHDK keluarga 2</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="sh2" name="sh2" rows="2" cols="130,9" value="<?php echo $row->sh2; ?>" ><?php echo $row->sh2; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>  

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Nama Keluarga 3</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="nm3" name="nm3" rows="2" cols="130,9" value="<?php echo $row->nama3; ?>" ><?php echo $row->nama3; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">NIK keluarga 3</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="nik3" name="nik3" rows="2" cols="130,9" value="<?php echo $row->nik3; ?>" ><?php echo $row->nik3; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Masa Berlaku KTP s/d Keluarga 3</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="mb3" name="mb3" rows="2" cols="130,9" value="<?php echo $row->mb3; ?>" ><?php echo $row->mb3; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">SHDK keluarga 3</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="sh3" name="sh3" rows="2" cols="130,9" value="<?php echo $row->sh3; ?>" ><?php echo $row->sh3; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Nama Keluarga 4</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="nm4" name="nm4" rows="2" cols="130,9" value="<?php echo $row->nama4; ?>" ><?php echo $row->nama4; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">NIK keluarga 4</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="nik4" name="nik4" rows="2" cols="130,9" value="<?php echo $row->nik4; ?>" ><?php echo $row->nik4; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Masa Berlaku KTP s/d Keluarga 4</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="mb4" name="mb4" rows="2" cols="130,9" value="<?php echo $row->mb4; ?>" ><?php echo $row->mb4; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">SHDK keluarga 4</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="sh4" name="sh4" rows="2" cols="130,9" value="<?php echo $row->sh4; ?>" ><?php echo $row->sh4; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Nama Keluarga 5</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="nm5" name="nm5" rows="2" cols="130,9" value="<?php echo $row->nama5; ?>" ><?php echo $row->nama5; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">NIK keluarga 5</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="nik5" name="nik5" rows="2" cols="130,9" value="<?php echo $row->nik5; ?>" ><?php echo $row->nik5; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Masa Berlaku KTP s/d Keluarga 5</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="mb5" name="mb5" rows="2" cols="130,9" value="<?php echo $row->mb5; ?>" ><?php echo $row->mb5; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">SHDK keluarga 5</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="sh5" name="sh5" rows="2" cols="130,9" value="<?php echo $row->sh5; ?>" ><?php echo $row->sh5; ?></textarea>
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