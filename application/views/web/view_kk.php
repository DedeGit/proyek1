<!DOCTYPE html>
<html>
<head>
<title>PATIN ASMA</title>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="<?php echo base_url();?>/assets/web/css/form.css">
        <link href='http://fonts.googleapis.com/css?family=Nunito:400,300' rel='stylesheet' type='text/css'>

<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Colored Pricing Table template Responsive, Login form web template,Flat Pricing tables,Flat Drop downs  Sign up Web Templates, Flat Web Templates, Login sign up Responsive web template, SmartPhone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<link href="<?php echo base_url();?>/assets/admin/css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<link href="<?php echo base_url();?>/assets/admin/css/font-awesome.css" rel="stylesheet"> 
<!-- Custom Theme files -->
<link href="<?php echo base_url();?>/assets/web/css/stylex.css" rel="stylesheet" type="text/css" media="all" />
<!-- //Custom Theme files -->
<!-- web font -->
<link href='//fonts.googleapis.com/css?family=Open+Sans:400,300,600,700,800' rel='stylesheet' type='text/css'><!--web font-->

<style>
ul {
    list-style-type: none;
    margin: 0;
    padding: 0;
    overflow: hidden;
    background-color: #333;
}

li {
    float: left;
    border-right:1px solid #bbb;
}

li:last-child {
    border-right: none;
}

li a {
    display: block;
    color: white;
    text-align: center;
    padding: 14px 16px;
    text-decoration: none;
}

li a:hover:not(.active) {
    background-color: #111;
}

.active {
    background-color: #4CAF50;
}
</style>

</head>

<body>

    <ul>
      <div class="main-row"><li><a href="<?php echo base_url()?>index.php/Index1/indexweb">Beranda</a></li></div>
      <div class="main-row"><li><a href="<?php echo base_url()?>index.php/Aktakelahiran/indexweb">Akta Kelahiran</a></li></div>
      <div class="main-row"><li><a class="active" href="<?php echo base_url()?>index.php/Kartukeluarga/indexweb">Kartu Keluarga</a></li></div>
      <div class="main-row"><li><a href="<?php echo base_url()?>index.php/Pindahdomisili/indexweb">Pindah Domisili</a></li></div>
      <div class="main-row"><li><a href="<?php echo base_url()?>index.php/Sktm/indexweb">SKTM</a></li></div>
      <div class="main-row"><li style="float:right"><a href="<?php echo base_url()?>index.php/Kartukeluarga//bantuankk">Bantuan</a></li></div>
      <div class="main-row"><li style="float:right"><a href="<?php echo base_url()?>index.php/Kartukeluarga/indexmonitoring">Kembali</a></li></div>
    </ul>

  <!-- main -->
  <div class="main">
    <h1>Monitoring Pendaftaran <br>KK Online</h1>
    <div class="main-row"> 
          <div align="center">
              <table id="example1" align="center" class="table table-bordered table-striped">
<thead>
            <tr>
              <th><div align="center">NIK</div></th>

              <th><div align="center">Jenis Permohonan</div></th>
             
            </tr>
          </thead>
              <tbody>
             <?php foreach($cetak_kk as $row) : 

				$nik=$row->nik;

				$jenis_pm=$row->jenis_pm;
		
				endforeach;
				?> 
                          <tr>
                            <td><div align="center"><?php print $nik; ?></div></td>

                            <td><div align="center"><?php print $jenis_pm; ?></div></td>

                         </tr>
             </tbody>
         </table>

         <table  id="example1" align="center" class="table table-bordered table-striped" >
<thead>
            <tr>
              <th><div align="center">Foto KTP</div></th>
              <th><div align="center">Formulir F3.01 dari Kelurahan/Kepenghuluan</div></th>
              <th><div align="center">Foto Buku Nikah</div></th>
              <th><div align="center">Kartu Keluarga Lama</div></th>
              <th><div align="center">Surat Keterangan Lahir</div></th>             
              <th><div align="center">Dasar Surat Yang Mau Diperbaiki (contoh:Ijazah/Surat Nikah)</div></th>
              <th><div align="center">Surat Keterangan Domisili</div></th>
              <th><div align="center">Formulir Permohonan KK Baru WNI F1.15 dari Kelurahan/Kepenghuluan</div></th>
              <th><div align="center">Foto Kartu Keluarga Kedua Orang Tua</div></th>
              <th><div align="center">Surat Bidan/Akte (bagi yang belum sekolah)/Rapor/Ijazah (bagi yang sudah sekolah)</div></th>
              <th><div align="center">Lampiran Surat Pindah Dari Tempat Asal</div></th>
           
            </tr>
          </thead>
              <tbody>
					              
					<?php foreach($cetak_berkaskk as $row) : 

					$srt_ket_rtw=$row->srt_ket_rtw;
          $srt_ket_ppt=$row->srt_ket_ppt;
					$ft_bk_nkh=$row->ft_bk_nkh;
          $srt_ket_mti=$row->srt_ket_mti;
          $srt_ket_hlg=$row->srt_ket_hlg;
          $kk_rsk=$row->kk_rsk;
					$kk_lm=$row->kk_lm;
          $srt_ket_lhr=$row->srt_ket_lhr;
          $srt_pgtn_an=$row->srt_pgtn_an;
          $srt_ket_ppb=$row->srt_ket_ppb;
          $srt_ket_pdh=$row->srt_ket_pdh;

					endforeach;
					?>   
                          <tr>
                          <?php
									if($row->srt_ket_rtw=="")
									{ ?>     
										<td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
										<?php									 
               						 }else{
                						?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_rtw) ?>" width="200px" height="150px">
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_ket_rtw); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>
 <?php
               if($row->srt_ket_ppt=="")
               { 		?>     
                 <td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
                 <?php							 
                         }else{
                         ?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_ppt) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_ket_ppt); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }           
                                             ?>
<?php
               if($row->ft_bk_nkh=="")
               { ?>     
                 <td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
                 <?php									 
                         }else{
                         ?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->ft_bk_nkh) ?>" width="200px" height="150px">
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->ft_bk_nkh); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>
<?php
               if($row->srt_ket_mti=="")
               { 	?>     
                 <td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
                 <?php								 
                         }else{
                         ?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_mti) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_ket_mti); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>
                                             <?php
               if($row->srt_ket_hlg=="")
               { 	?>     
                 <td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
                 <?php								 
                         }else{
                         ?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_hlg) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_ket_hlg); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>
                                             <?php
               if($row->kk_rsk=="")
               { 	?>     
                 <td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
                 <?php								 
                         }else{
                         ?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->kk_rsk) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->kk_rsk); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>
<?php
               if($row->kk_lm=="")
               { 	?>     
                 <td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
                 <?php								 
                         }else{
                         ?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->kk_lm) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->kk_lm); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>
<?php
               if($row->srt_ket_lhr=="")
               { ?>     
                 <td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
                 <?php									 
                         }else{
                         ?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_lhr) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_ket_lhr); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>
<?php
               if($row->srt_pgtn_an=="")
               { 	?>     
                 <td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
                 <?php								 
                         }else{
                         ?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_pgtn_an) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_pgtn_an); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>

<?php
               if($row->srt_ket_ppb=="")
               { 	?>     
                 <td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
                 <?php								 
                         }else{
                         ?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_ppb) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_ket_ppb); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>
<?php
               if($row->srt_ket_pdh=="")
               { 	?>     
                 <td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
                 <?php								 
                         }else{
                         ?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_pdh) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_ket_pdh); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>

                         </tr>
             </tbody>
         </table>
<div id="footer">
</div>
  </div>
  </div>
  </div>

  <!-- //main --> 
  <!-- copyright -->
  <div class="copyright">
    <p>PERHATIAN !!!</p>
    <p>"Barang siapa dengan sengaja melakukan pemalsuan identitas diri atau dokumen terhadap instansi pelaksana,</p>
    <p>maka dapat terancam hukuman pidana 6 tahun atau denda sebesar 50 Juta Rupiah"</p>
    <p>Undang-Undang No.23 Tahun 2006 Bab 12</p>
  </div>

</body>
</html>