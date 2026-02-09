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
						<!--menu-right-->
						<div class="top_menu">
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
						<!--outter-wp-->
							<div class="outter-wp">
									<!--sub-heard-part-->
									  <div class="sub-heard-part">
									   <ol class="breadcrumb m-b-0">
											<li><a href="<?php echo base_url()?>index.php/User">Home</a></li>
											<li class="active">Profile</li>
										</ol>
									   </div>
									   <?php
 $message = $this->session->flashdata('notif');
    if($message){
        echo '<div class="alert alert-warning">' .$message.  ' </div>';
    }?>
								    <!--//sub-heard-part-->
										<!--/profile-->
										<h3 class="sub-tittle pro">Profile</h3>
									       <div class="profile-widget">
												<div class="down">	
									  				<a href="<?php echo base_url('uploads/'.$this->session->userdata('FOTO'))?>"><img src="<?php echo base_url('uploads/'.$this->session->userdata('FOTO'))?>" width="150" height="150" alt="User profile picture"></a>
													 <ul>
													<li><a class="tooltips" href="#" data-toggle="modal" data-target="#myModal" data-toggle="tooltip" data-placement="top"><span>Ubah Foto</span><i class="lnr lnr-picture"></i></a></li>
													
													</ul>
													<a><span class=" name-caret"><h3 class="profile-username text-center"><?php echo $this->session->userdata('NAMA')?> </h3></span></a>
									  				<p class="text-muted text-center"><?php echo $this->session->userdata('EMAIL')?></p>
												<ul>
													<li><a class="tooltips" href="#" data-toggle="modal" data-target="#myModal1" data-toggle="tooltip" data-placement="top"><span>Ubah Pass</span><i class="lnr lnr-lock"></i></a></li>													
													<li><a class="tooltips" href="<?php echo base_url('index.php/Data_User/edituser/'. $this->session->userdata('ID'))?>"><span>Edit Profile</span><i class="lnr lnr-pencil"></i></a></li>
												</ul>
												</div>
													</div>
														<!--/profile-inner-->
														 <div class="profile-section-inner">
																	<h3 class="profile-username text-center">Personal Information </h3>
																	<div class="main-grid3">
																     <div align="center"  class="p-20">

																		<div class="about-info-p">
																			<strong>ID Admin</strong>
																			<br>
																			<p><span class=" name-caret"><h6 class="profile-username text-center"><?php echo $this->session->userdata('ID')?> </h6></span></p>
																	
																		</div>
																		<div class="about-info-p">
																			<strong>Full Name</strong>
																			<br>
																			<p><span class=" name-caret"><h5 class="profile-username text-center"><?php echo $this->session->userdata('NAMA')?> </h5></span></p>
																		
																		</div>
																		<div class="about-info-p">
																			<strong>Username</strong>
																			<br>
																			<p><span class=" name-caret"><h5 class="profile-username text-center"><?php echo $this->session->userdata('USERNAME')?> </h5></span></p>
																		</div>
																		<div class="about-info-p">
																			<strong>Password</strong><a class="tooltips" href="#" data-toggle="modal" data-target="#myModal2" data-toggle="tooltip" data-placement="top"><span>Cek Pass</span><i class="fa fa-eye"></i></a>
																			
																			<br>
																			<p><span class=" name-caret"><h5 class="profile-username text-center"><?php echo $this->session->userdata('PSWD')?> </h5></span></p>
																		</div>
																		<div class="about-info-p">
																			<strong>Email</strong>
																			<br>
																			<p><span class=" name-caret"><h5 class="profile-username text-center"><?php echo $this->session->userdata('EMAIL')?> </h5></span></p>
																		</div>
																 </div>
																
															  </div>														
																<div class="clearfix"></div>
															</div>
															
											 	<!--//profile-inner-->
												<!--//profile-->


												<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Edit Picture</h4>
                                        </div>
                                        <form action=" <?php echo base_url('Data_User/simpaneditpict/'. $this->session->userdata('ID'))?> method="POST">
                                        <table>
										<div class="modal-body">
										<div class="down">	
										<a><img src="<?php echo base_url('uploads/'.$this->session->userdata('FOTO'))?>" width="150" height="150" alt="User profile picture"></a>
										</div>

				  					
                                            <input name="ID" type="hidden" id="ID" value="<?php echo $this->session->userdata('ID') ?>"></input>
                                  
                                        <div class="form-group">
                                            <label>Foto</label>
                                            <div>
                                            <input type="file" class="form-control" name="gambar" type="text" id="foto" required ></input>
                                            </div>
                                        </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </div>
                                    </div>
									</div>
									</table>
    								</form>
									</div>

									</div>
									</div>


									<div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Edit Password</h4>
                                        </div>
                                        <?php echo form_open_multipart('Data_User/simpaneditpass/'. $this->session->userdata('ID'))?>
                                        <div class="modal-body">
				  					
                                            <input name="ID" type="hidden" id="ID" value="<?php echo $this->session->userdata('ID') ?>"></input>
                                  
                                        <div class="form-group">
                                            <label>Username</label>
                                            <div>
                                            <input type="text" class="form-control" name="username"  placeholder="username" value="<?php echo $this->session->userdata('USERNAME')?>" required ></input>
                                            </div>
                                        </div>
										<div class="form-group">
                                            <label>Password Baru</label>
                                            <div>
                                            <input type="text" class="form-control" name="passwd"  placeholder="password"  required ></input>
                                            </div>
                                        </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </div>
                                    </div>
									</div>
									</div>

                                    </div>
                                    </div>

									<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Cek Password</h4>
                                        </div>
                                    
                                        <div class="modal-body">
				  					

                                  
                                        <div class="form-group">
                                            <label>Password</label>
                                            <div>
                                            <input type="text" class="form-control" name="pw"  placeholder="pw" value="<?php echo $this->session->userdata('PW')?>" readonly required ></input>
                                            </div>
                                        </div>


                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                                        </div>
                                    </div>
									
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>


									</div><!-- //header-ends -->
						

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