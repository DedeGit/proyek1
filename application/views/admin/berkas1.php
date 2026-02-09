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
											<li><a href="<?php echo base_url()?>index.php/User">Home</a></li>
											<li class="active">KK Baru</li>
											<li><a href="<?php echo base_url()?>index.php/Berkas1/indexAA">KK Penambahan Anak</a></li>
					  						<li><a href="<?php echo base_url()?>index.php/Berkas1/indexBB">Perbaikan KK</a></li>
										</ol>
									</div>

             <?php
                            $message = $this->session->flashdata('notif');
                                if($message){
                             echo '<div class="alert alert-success">' .$message. '</div>';
                                }?>
<section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Data Berkas Kartu Keluarga</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body"style="overflow-x: auto">

            <form action="<?php print site_url();?>/Berkas1/cari" method=POST>
                <input type=submit value="Cari NIK Anda">
                <input type="text" name=cari> 
            </form><br>
			<?php
  // Tampilkan link-link paginationnya
  echo $model['pagination'];
  ?>
              <table id="example1" align="center" class="table table-bordered table-striped" >
                <thead>
                                        <tr>
                                            <th><div align="center">No</div></th>
                                            <th><div align="center">NIK</div></th>
                                            <th><div align="center">Foto KTP </div></th>
											<th><div align="center">Formulir F3.01 dari Kelurahan/Kepenghuluan</div></th>
                                            <th><div align="center">Foto Buku Nikah</div></th>                                           
                                            <th><div align="center">Surat Keterangan Domisili</div></th>
                                            <th><div align="center">Formulir Permohonan KK Baru WNI F1.15 dari Kelurahan/Kepenghuluan</div></th>
                                            <th><div align="center">Foto Kartu Keluarga Kedua Orang Tua</div></th>
                                            <th><div align="center">Surat Bidan/Akte (bagi yang belum sekolah)/Rapor/Ijazah (bagi yang sudah sekolah)</div></th>
                                            <th><div align="center">Lampiran Surat Pindah Dari Tempat Asal</div></th>
                                         
                                            <th><div align="center">Aksi</div></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    $no=1;
                                          if(isset($model['berkas_kk'])){
                                                foreach($model['berkas_kk'] as $row){
                                            ?>
                                        <tr>
                                            <td><div align="center"><?php echo $no++; ?></div></td>
                                            <td><div align="center"><?php echo $row->nik; ?></div></td>
											<?php
									if($row->srt_ket_rtw=="")
									{ ?>     
										<td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Tambah Foto</a>
									</div></td>
										<?php									 
               						 }else{
                						?>
                                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_rtw) ?>" width="150px" height="100px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_ket_rtw); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Ubah Foto</a>
									</div></td>
							<?php }
                                             
                                                ?>
												<?php
									if($row->srt_ket_ppt=="")
									{ 		?>     
										<td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal1" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Tambah Foto</a>
									</div></td>
										<?php							 
               						 }else{
                						?>
                                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_ppt) ?>" width="150px" height="100px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_ket_ppt); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal1" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Ubah Foto</a>
									</div></td>
							<?php }
                                             
                                                ?>
<?php
									if($row->ft_bk_nkh=="")
									{ ?>     
										<td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal2" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Tambah Foto</a>
									</div></td>
										<?php									 
               						 }else{
                						?>
                                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->ft_bk_nkh) ?>" width="150px" height="100px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->ft_bk_nkh); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal2" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Ubah Foto</a>
									</div></td>
							<?php }
                                             
                                                ?>
												
<?php
									if($row->kk_lm=="")
									{ 	?>     
										<td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal3" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Tambah Foto</a>
									</div></td>
										<?php								 
               						 }else{
                						?>
                                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->kk_lm) ?>" width="150px" height="100px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->kk_lm); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal3" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Ubah Foto</a>
									</div></td>
							<?php }
                                             
                                                ?>
<?php
									if($row->srt_ket_lhr=="")
									{ ?>     
										<td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal4" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Tambah Foto</a>
									</div></td>
										<?php									 
               						 }else{
                						?>
                                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_lhr) ?>" width="150px" height="100px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_ket_lhr); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal4" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Ubah Foto</a>
									</div></td>
							<?php }
                                             
                                                ?>
<?php
									if($row->srt_pgtn_an=="")
									{ 	?>     
										<td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal5" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Tambah Foto</a>
									</div></td>
										<?php								 
               						 }else{
                						?>
                                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_pgtn_an) ?>" width="150px" height="100px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_pgtn_an); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal5" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Ubah Foto</a>
									</div></td>
							<?php }
                                             
                                                ?>

<?php
									if($row->srt_ket_ppb=="")
									{ 	?>     
										<td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal6" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Tambah Foto</a>
									</div></td>
										<?php								 
               						 }else{
                						?>
                                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_ppb) ?>" width="150px" height="100px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_ket_ppb); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal6" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Ubah Foto</a>
									</div></td>
							<?php }
                                             
                                                ?>
<?php
									if($row->srt_ket_pdh=="")
									{ 	?>     
										<td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal7" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Tambah Foto</a>
									</div></td>
										<?php								 
               						 }else{
                						?>
                                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_pdh) ?>" width="150px" height="100px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_ket_pdh); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a><br>
										<a class="preview" href="#" data-toggle="modal" data-target="#myModal7" data-toggle="tooltip" data-placement="top"><i class="lnr lnr-picture"></i>Tambah Foto</a>
									</div></td>
							<?php }
                                             
                                                ?>




												<td class="center"><div align="center">
                            <a href="<?php echo site_url('Berkas1/indexbrA/'.$row->id_berkass)?>" type="button" class="btn btn-warning btn-circle" data-toggle="tooltip" data-placement="top" title="Edit Semua"><i class="fa fa-edit"></i></a></div></td>
                                        </tr>
                                    <?php }
                                             }
                                                ?>
                                    </tbody>
              </table>
			  
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Picture</h4>
                                        </div>
										<?php
                                            if(isset($model['berkas_kk'])){
                                                foreach($model['berkas_kk'] as $row){
                                                  $id = $row->id_berkass;
                                            ?>
										<?php echo form_open_multipart('Berkas1/simpan1/'.$id)?> 
										<table>
										<div class="modal-body">
										<div class="down">	
										<a><img src="<?php echo base_url('uploads/'.$row->srt_ket_rtw) ?>" width="150" height="150" alt="User profile picture"></a>
										</div>

				  					
										<div class="form-group">
                    					<input type="hidden" class="form-control" name="id_berkass" value="<?php echo $row->id_berkass; ?>" required>
										</div>

										<div class="form-group">
 										<input type="text" class="form-control" name="nik" value="<?php echo $row->nik; ?>" required>
  										</div>
										
                                        <div class="form-group">
                                            <label>Foto</label>
                                            <div>
											<input type="file" class="form-control" name="gambar[]" value="<?php echo base_url('uploads/'.$row->srt_ket_rtw) ?>">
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
									<?php }
                                             }
                                                ?>
									</div></div></div>

									<div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Picture</h4>
                                        </div>
										<?php
                                            if(isset($model['berkas_kk'])){
                                                foreach($model['berkas_kk'] as $row){
                                                  $id = $row->id_berkass;
                                            ?>
										<?php echo form_open_multipart('Berkas1/simpan2/'.$id)?> 
										<table>
										<div class="modal-body">
										<div class="down">	
										<a><img src="<?php echo base_url('uploads/'.$row->srt_ket_ppt) ?>" width="150" height="150" alt="User profile picture"></a>
										</div>

				  					
										<div class="form-group">
                    					<input type="hidden" class="form-control" name="id_berkass" value="<?php echo $row->id_berkass; ?>" required>
										</div>

										<div class="form-group">
 										<input type="text" class="form-control" name="nik" value="<?php echo $row->nik; ?>" required>
  										</div>
										
                                        <div class="form-group">
                                            <label>Foto</label>
                                            <div>
											<input type="file" class="form-control" name="gambar[]" value="<?php echo base_url('uploads/'.$row->srt_ket_ppt) ?>">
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
									<?php }
                                             }
                                                ?>
									</div></div></div>

									<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Picture</h4>
                                        </div>
										<?php
                                            if(isset($model['berkas_kk'])){
                                                foreach($model['berkas_kk'] as $row){
                                                  $id = $row->id_berkass;
                                            ?>
										<?php echo form_open_multipart('Berkas1/simpan3/'.$id)?> 
										<table>
										<div class="modal-body">
										<div class="down">	
										<a><img src="<?php echo base_url('uploads/'.$row->ft_bk_nkh) ?>" width="150" height="150" alt="User profile picture"></a>
										</div>

				  					
										<div class="form-group">
                    					<input type="hidden" class="form-control" name="id_berkass" value="<?php echo $row->id_berkass; ?>" required>
										</div>

										<div class="form-group">
 										<input type="text" class="form-control" name="nik" value="<?php echo $row->nik; ?>" required>
  										</div>
										
                                        <div class="form-group">
                                            <label>Foto</label>
                                            <div>
											<input type="file" class="form-control" name="gambar[]" value="<?php echo base_url('uploads/'.$row->ft_bk_nkh) ?>">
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
									<?php }
                                             }
                                                ?>
									</div></div></div>

									<div class="modal fade" id="myModal3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Picture</h4>
                                        </div>
										<?php
                                            if(isset($model['berkas_kk'])){
                                                foreach($model['berkas_kk'] as $row){
                                                  $id = $row->id_berkass;
                                            ?>
										<?php echo form_open_multipart('Berkas1/simpan4/'.$id)?> 
										<table>
										<div class="modal-body">
										<div class="down">	
										<a><img src="<?php echo base_url('uploads/'.$row->kk_lm) ?>" width="150" height="150" alt="User profile picture"></a>
										</div>

				  					
										<div class="form-group">
                    					<input type="hidden" class="form-control" name="id_berkass" value="<?php echo $row->id_berkass; ?>" required>
										</div>

										<div class="form-group">
 										<input type="text" class="form-control" name="nik" value="<?php echo $row->nik; ?>" required>
  										</div>
										
                                        <div class="form-group">
                                            <label>Foto</label>
                                            <div>
											<input type="file" class="form-control" name="gambar[]" value="<?php echo base_url('uploads/'.$row->kk_lm) ?>">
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
									<?php }
                                             }
                                                ?>
									</div></div></div>

									<div class="modal fade" id="myModal4" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Picture</h4>
                                        </div>
										<?php
                                            if(isset($model['berkas_kk'])){
                                                foreach($model['berkas_kk'] as $row){
                                                  $id = $row->id_berkass;
                                            ?>
										<?php echo form_open_multipart('Berkas1/simpan5/'.$id)?> 
										<table>
										<div class="modal-body">
										<div class="down">	
										<a><img src="<?php echo base_url('uploads/'.$row->srt_ket_lhr) ?>" width="150" height="150" alt="User profile picture"></a>
										</div>

				  					
										<div class="form-group">
                    					<input type="hidden" class="form-control" name="id_berkass" value="<?php echo $row->id_berkass; ?>" required>
										</div>

										<div class="form-group">
 										<input type="text" class="form-control" name="nik" value="<?php echo $row->nik; ?>" required>
  										</div>
										
                                        <div class="form-group">
                                            <label>Foto</label>
                                            <div>
											<input type="file" class="form-control" name="gambar[]" value="<?php echo base_url('uploads/'.$row->srt_ket_lhr) ?>">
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
									<?php }
                                             }
                                                ?>
									</div></div></div>

									<div class="modal fade" id="myModal5" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Picture</h4>
                                        </div>
										<?php
                                            if(isset($model['berkas_kk'])){
                                                foreach($model['berkas_kk'] as $row){
                                                  $id = $row->id_berkass;
                                            ?>
										<?php echo form_open_multipart('Berkas1/simpan6/'.$id)?> 
										<table>
										<div class="modal-body">
										<div class="down">	
										<a><img src="<?php echo base_url('uploads/'.$row->srt_pgtn_an) ?>" width="150" height="150" alt="User profile picture"></a>
										</div>

				  					
										<div class="form-group">
                    					<input type="hidden" class="form-control" name="id_berkass" value="<?php echo $row->id_berkass; ?>" required>
										</div>

										<div class="form-group">
 										<input type="text" class="form-control" name="nik" value="<?php echo $row->nik; ?>" required>
  										</div>
										
                                        <div class="form-group">
                                            <label>Foto</label>
                                            <div>
											<input type="file" class="form-control" name="gambar[]" value="<?php echo base_url('uploads/'.$row->srt_pgtn_an) ?>">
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
									<?php }
                                             }
                                                ?>
									</div></div></div>

									<div class="modal fade" id="myModal6" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Picture</h4>
                                        </div>
										<?php
                                            if(isset($model['berkas_kk'])){
                                                foreach($model['berkas_kk'] as $row){
                                                  $id = $row->id_berkass;
                                            ?>
										<?php echo form_open_multipart('Berkas1/simpan7/'.$id)?> 
										<table>
										<div class="modal-body">
										<div class="down">	
										<a><img src="<?php echo base_url('uploads/'.$row->srt_ket_ppb) ?>" width="150" height="150" alt="User profile picture"></a>
										</div>

				  					
										<div class="form-group">
                    					<input type="hidden" class="form-control" name="id_berkass" value="<?php echo $row->id_berkass; ?>" required>
										</div>

										<div class="form-group">
 										<input type="text" class="form-control" name="nik" value="<?php echo $row->nik; ?>" required>
  										</div>
										
                                        <div class="form-group">
                                            <label>Foto</label>
                                            <div>
											<input type="file" class="form-control" name="gambar[]" value="<?php echo base_url('uploads/'.$row->srt_ket_ppb) ?>">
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
									<?php }
                                             }
                                                ?>
									</div></div></div>

									<div class="modal fade" id="myModal7" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Picture</h4>
                                        </div>
										<?php
                                            if(isset($model['berkas_kk'])){
                                                foreach($model['berkas_kk'] as $row){
                                                  $id = $row->id_berkass;
                                            ?>
										<?php echo form_open_multipart('Berkas1/simpan8/'.$id)?> 
										<table>
										<div class="modal-body">
										<div class="down">	
										<a><img src="<?php echo base_url('uploads/'.$row->srt_ket_pdh) ?>" width="150" height="150" alt="User profile picture"></a>
										</div>

				  					
										<div class="form-group">
                    					<input type="hidden" class="form-control" name="id_berkass" value="<?php echo $row->id_berkass; ?>" required>
										</div>

										<div class="form-group">
 										<input type="text" class="form-control" name="nik" value="<?php echo $row->nik; ?>" required>
  										</div>
										
                                        <div class="form-group">
                                            <label>Foto</label>
                                            <div>
											<input type="file" class="form-control" name="gambar[]" value="<?php echo base_url('uploads/'.$row->srt_ket_pdh) ?>">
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
									<?php }
                                             }
                                                ?>
									</div></div></div>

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