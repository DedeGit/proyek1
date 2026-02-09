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
      <div class="main-row"><li><a class="active" href="<?php echo base_url()?>index.php/Aktakelahiran/indexweb">Akta Kelahiran</a></li></div>
      <div class="main-row"><li><a href="<?php echo base_url()?>index.php/Kartukeluarga/indexweb">Kartu Keluarga</a></li></div>
      <div class="main-row"><li><a href="<?php echo base_url()?>index.php/Pindahdomisili/indexweb">Pindah Domisili</a></li></div>
      <div class="main-row"><li><a href="<?php echo base_url()?>index.php/Sktm/indexweb">SKTM</a></li></div>
      <div class="main-row"><li style="float:right"><a href="<?php echo base_url()?>index.php/AKtakelahiran/bantuankelahiran">Bantuan</a></li></div>
      <div class="main-row"><li style="float:right"><a href="<?php echo base_url()?>index.php/Aktakelahiran/indexmonitoring">Kembali</a></li></div>
    </ul>

  <!-- main -->
  <div class="main">
    <h1>Monitoring Pendaftaran <br>Akta Kelahiran Online</h1>
    <div class="main-row"> 
          <div align="center">
              <table id="example1" align="center" class="table table-bordered table-striped">
<thead>
            <tr>
              <th><div align="center">NIK Pendaftar</div></th>
              <th><div align="center">Nama Pendaftar</div></th>

            </tr>
          </thead>
              <tbody>
              <?php foreach($cetak_kelahiran as $row) : 

				$nik=$row->nik;
				$nm_lengkap=$row->nm_lengkap;

				endforeach;
				?>    
                          <tr>
                            <td><div align="center"><?php print $nik; ?></div></td>
                            <td><div align="center"><?php print $nm_lengkap; ?></div></td>
                          
                         </tr>
             </tbody>

         </table>

         <table id="example1" align="center" class="table table-bordered table-striped">
<thead>
            <tr>

              <th><div align="center">Nama Ayah</div></th>
              <th><div align="center">NIK Ayah</div></th>
              <th><div align="center">Tempat Lahir Ayah</div></th>
              <th><div align="center">Tanggal Lahir Ayah</div></th>
							<th><div align="center">Agama Ayah</div></th>
							<th><div align="center">Alamat Ayah</div></th>
              <th><div align="center">Pekerjaan Ayah</div></th>
              <th><div align="center">Nomor Telepon Ayah</div></th>
            </tr>
          </thead>
              <tbody>
              <?php foreach($cetak_kelahiran as $row) : 
				$nama_ayah=$row->nama_ayah;
				$nik_ayah=$row->nik_ayah;
        $tempat_lahir_ayah=$row->tempat_lahir_ayah;
        $tanggal_lahir_ayah=$row->tanggal_lahir_ayah;
				$agama_ayah=$row->agama_ayah;
        $alamat_ayah=$row->alamat_ayah;
        $pekerjaan_ayah=$row->pekerjaan_ayah;
        $nomor_telepon_ayah=$row->nomor_telepon_ayah;

				endforeach;
				?>    
                          <tr>
                            <td><div align="center"><?php print $nik_ayah; ?></div></td>
                            <td><div align="center"><?php print $nama_ayah; ?></div></td>
                            <td><div align="center"><?php print $tempat_lahir_ayah; ?></div></td>
                            <td><div align="center"><?php print $tanggal_lahir_ayah; ?></div></td>
                            <td><div align="center"><?php print $agama_ayah; ?></div></td>
                            <td><div align="center"><?php print $alamat_ayah; ?></div></td>
                            <td><div align="center"><?php print $pekerjaan_ayah; ?></div></td>
                            <td><div align="center"><?php print $nomor_telepon_ayah; ?></div></td>
                            
                         </tr>
             </tbody>
             
         </table>

         <table id="example1" align="center" class="table table-bordered table-striped">
<thead>
            <tr>

              <th><div align="center">Nama Ibu</div></th>
              <th><div align="center">NIK Ibu</div></th>
              <th><div align="center">Tempat Lahir Ibu</div></th>
              <th><div align="center">Tanggal Lahir Ibu</div></th>
							<th><div align="center">Agama Ibu</div></th>
							<th><div align="center">Alamat Ibu</div></th>
              <th><div align="center">Pekerjaan Ibu</div></th>
              <th><div align="center">Nomor Telepon Ibu</div></th>
            </tr>
          </thead>
              <tbody>
              <?php foreach($cetak_kelahiran as $row) : 
				$nama_ibu=$row->nama_ibu;
				$nik_ibu=$row->nik_ibu;
        $tempat_lahir_ibu=$row->tempat_lahir_ibu;
        $tanggal_lahir_ibu=$row->tanggal_lahir_ibu;
				$agama_ibu=$row->agama_ibu;
        $alamat_ibu=$row->alamat_ibu;
        $pekerjaan_ibu=$row->pekerjaan_ibu;
        $nomor_telepon_ibu=$row->nomor_telepon_ibu;

				endforeach;
				?>    
                          <tr>
                            <td><div align="center"><?php print $nik_ibu; ?></div></td>
                            <td><div align="center"><?php print $nama_ibu; ?></div></td>
                            <td><div align="center"><?php print $tempat_lahir_ibu; ?></div></td>
                            <td><div align="center"><?php print $tanggal_lahir_ibu; ?></div></td>
                            <td><div align="center"><?php print $agama_ibu; ?></div></td>
                            <td><div align="center"><?php print $alamat_ibu; ?></div></td>
                            <td><div align="center"><?php print $pekerjaan_ibu; ?></div></td>
                            <td><div align="center"><?php print $nomor_telepon_ibu; ?></div></td>
                            
                         </tr>
             </tbody>
             
         </table>


         <table id="example1" align="center" class="table table-bordered table-striped">
<thead>
            <tr>

            <th><div align="center">Nama Bayi</div></th>
						<th><div align="center">Tempat Lahir Bayi</div></th>
            <th><div align="center">Tanggal Lahir Bayi</div></th>
            <th><div align="center">Jenis Kelamin Bayi</div></th>
            <th><div align="center">Tempat Dilahirkan</div></th>
            <th><div align="center">Anak Ke</div></th>
            </tr>
          </thead>
              <tbody>
              <?php foreach($cetak_kelahiran as $row) : 
				$nama_bayi=$row->nama_bayi;
        $tempat_lahir_bayi=$row->tempat_lahir_bayi;
        $tanggal_lahir_bayi=$row->tanggal_lahir_bayi;
				$jk=$row->jk;
				$tmpt_dilahirkan=$row->tmpt_dilahirkan;
				$anak_ke=$row->anak_ke;
				endforeach;
				?>    
                          <tr>                          
                            <td><div align="center"><?php print $nama_bayi; ?></div></td>
                            <td><div align="center"><?php print $tempat_lahir_bayi; ?></div></td>
                            <td><div align="center"><?php print $tanggal_lahir_bayi; ?></div></td>
                            <td><div align="center"><?php print $jk; ?></div></td>
                            <td><div align="center"><?php print $tmpt_dilahirkan; ?></div></td>
                            <td><div align="center"><?php print $anak_ke; ?></div></td>
                         </tr>
             </tbody>
             
         </table>

         <table id="example1" align="center" class="table table-bordered table-striped">
<thead>
            <tr>
              <th><div align="center">Foto Surat Keterangan Kelahiran</div></th>
              <th><div align="center">Foto KTP Kedua Orang Tua (dijadikan 1 foto)</div></th>
              <th><div align="center">Foto Surat Nikah /  Akta Nikah Orang Tua</div></th>
              <th><div align="center">Foto KTP 2 orang saksi (dijadikan 1 foto)</div></th>

              <th><div align="center">Formulir F2.01 dari Kelurahan / Kepenghuluan (Pengantar)</div></th>
              <th><div align="center">Foto Kartu Keluarga</div></th>
            </tr>
          </thead>
              <tbody>
              <?php foreach($cetak_berkaslahir as $row) : 

				$srt_ket_kelahiran=$row->srt_ket_kelahiran;
				$ftcopy_kk=$row->ftcopy_kk;
				$ftcop_aktanikah=$row->ftcop_aktanikah;
				$ktp=$row->ktp;

        $srt_ket_rw=$row->srt_ket_rw;
        $kk=$row->kk;
				endforeach;
				?>    
                          <tr>
                          <?php
									if($row->srt_ket_kelahiran=="")
									{ 	?>     
										<td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
										<?php								 
               						 }else{
                						?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_kelahiran) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_ket_kelahiran); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                                ?>
                                                <?php
									if($row->ftcopy_kk=="")
									{ ?>     
										<td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
										<?php									 
               						 }else{
                						?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->ftcopy_kk) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->ftcopy_kk); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>
           <?php
               if($row->ftcop_aktanikah=="")
               { 	?>     
                 <td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
                 <?php								 
                         }else{
                         ?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->ftcop_aktanikah) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->ftcop_aktanikah); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>
           <?php
               if($row->ktp=="")
               { 	?>     
                 <td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
                 <?php								 
                         }else{
                         ?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->ktp) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->ktp); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>

           <?php
               if($row->srt_ket_rw=="")
               { 	?>     
                 <td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
                 <?php								 
                         }else{
                         ?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_rw) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->srt_ket_rw); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
                            <?php }
                                             
                                             ?>
                                               <?php
									if($row->kk=="")
									{ ?>     
										<td><div align="center"><img src="<?php echo base_url();?>/assets/web/images/ts.png"  width="150px" height="100px"class="preview"><br></div></td>
										<?php									 
               						 }else{
                						?>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->kk) ?>" width="200px" height="150px"><br>
                            <a class="preview" href="<?php echo base_url ('uploads/'.$row->kk); ?>" rel="prettyPhoto"><i class="fa fa-eye"></i> View</a></div></td>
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