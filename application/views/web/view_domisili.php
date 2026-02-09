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
      <div class="main-row"><li><a href="<?php echo base_url()?>index.php/Kartukeluarga/indexweb">Kartu Keluarga</a></li></div>
      <div class="main-row"><li><a class="active" href="<?php echo base_url()?>index.php/Pindahdomisili/indexweb">Pindah Domisili</a></li></div>
      <div class="main-row"><li><a href="<?php echo base_url()?>index.php/Sktm/indexweb">SKTM</a></li></div>
      <div class="main-row"><li style="float:right"><a href="<?php echo base_url()?>index.php/Pindahdomisili/bantuanpindahkeluar">Bantuan</a></li></div>
      <div class="main-row"><li style="float:right"><a href="<?php echo base_url()?>index.php/Pindahdomisili/indexmonitoring">Kembali</a></li></div>
    </ul>

  <!-- main -->
  <div class="main">
    <h1>Monitoring Pendaftaran <br>Pindah Domisili Online</h1>
    <div class="main-row"> 
          <div align="center">
              <table id="example1" align="center" class="table table-bordered table-striped">
<thead>
            <tr>
              <th><div align="center">NIK</div></th>
              <th><div align="center">Nama</div></th>

             
            </tr>
          </thead>
              <tbody>
             <?php foreach($cetak_domisili as $row) : 

				$nik=$row->nik;
				
				$nama_lengkap=$row->nm_lengkap;
			

				endforeach;
				?> 
                          <tr>
                            <td><div align="center"><?php print $nik; ?></div></td>
                           
                            <td><div align="center"><?php print $nama_lengkap; ?></div></td>
                           
                         </tr>
             </tbody>
         </table>

         <table id="example1" align="center" class="table table-bordered table-striped">
<thead>
            <tr>
              
              <th><div align="center">Surat Keterangan Pindah(lampiran f1.30) dari Kepenghuluan/Kelurahan</div></th>
              <th><div align="center">Foto KTP</div></th>
              <th><div align="center">Foto KK</div></th>

            </tr>
          </thead>
              <tbody>
					              
					<?php foreach($cetak_berkasdomisili as $row) : 

					$srt_ket_rtw=$row->srt_ket_rtw;
					$gbr_ktp=$row->gbr_ktp;
					$gbr_kk=$row->gbr_kk;

					endforeach;
					?>   
                          <tr>
                          <?php
									if($row->srt_ket_rtw=="")
 									 {	?>     
										<td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
										<?php
               						 }else{
                						?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_rtw) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_ket_rtw); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>
                                         <?php
               if($row->gbr_ktp=="")
                 {	?>     
                 <td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
                 <?php
                         }else{
                         ?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->gbr_ktp) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->gbr_ktp); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>
                 <?php
               if($row->gbr_kk=="")
                 {?>     
                 <td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
                 <?php
                         }else{
                         ?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->gbr_kk) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->gbr_kk); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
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