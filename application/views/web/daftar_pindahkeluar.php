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
<!-- Custom Theme files -->
<link href="<?php echo base_url();?>/assets/web/css/stylew.css" rel="stylesheet" type="text/css" media="all" />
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
      <div class="main-row"><li style="float:right"><a href="<?php echo base_url()?>index.php/Pindahdomisili/indexweb">Kembali</a></li></div>
    </ul>


  <!-- main -->
  <div class="main">
    <h1>Form Permohonan Pindah Keluar</h1>
    <div class="main-row"> 

    <div><?= validation_errors() ?></div>
    <form action="<?php echo base_url()?>index.php/Pindahdomisili/daftarpindahkeluar" method="POST">
      <table>
      <?php
                                            if(isset($data_penduduk)){
                                                foreach($data_penduduk as $row2){
                                                  $id = $row2->nik;
                                            ?>
                                            <?php
  $no=1;
    if(isset($data_pindahkeluar)){
      foreach($data_pindahkeluar as $row){
    ?>
          <?php }
        }
          ?>
         <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">NIK</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="nik" name="nik" rows="2" cols="130,9" value="<?php echo $row2->nik; ?>" readonly><?php echo $row2->nik; ?></textarea>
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
                      <textarea id="nm" name="nm" rows="2" cols="130,9" value="<?php echo $row2->nama; ?>" readonly ><?php echo $row2->nama; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <label>Nomor Kartu Keluarga :</label>
          <input type="text" id="kk" name="kk" required><br>                  
          <label>Nama Kepala Keluarga :</label>
          <input type="text" id="nmkpl" name="nmkpl" required><br>
          
          <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Alamat</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="almt" name="almt" rows="2" cols="130,9" value="<?php echo $row2->alamat; ?>" required><?php echo $row2->alamat; ?></textarea>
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
                      <textarea id="rt" name="rt" rows="2" cols="130,9" value="<?php echo $row2->rt; ?>" required><?php echo $row2->rt; ?></textarea>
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
                      <textarea id="rw" name="rw" rows="2" cols="130,9" value="<?php echo $row2->rw; ?>" required><?php echo $row2->rw; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

                <label>Dusun :</label>
          <input type="text" id="dsn" name="dsn" required><br>

          <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Provinsi</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="prop" name="prop" rows="2" cols="130,9" value="<?php echo $row2->provinsi; ?>" required><?php echo $row2->provinsi; ?></textarea>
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
                      <textarea id="kab" name="kab" rows="2" cols="130,9" value="<?php echo $row2->kabupaten; ?>" required><?php echo $row2->kabupaten; ?></textarea>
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
                      <textarea id="kec" name="kec" rows="2" cols="130,9" value="<?php echo $row2->kecamatan; ?>" required><?php echo $row2->kecamatan; ?></textarea>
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
                      <textarea id="kel" name="kel" rows="2" cols="130,9" value="<?php echo $row2->kelurahan; ?>" required><?php echo $row2->kelurahan; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>

          <label>Kode Pos :</label>
          <input type="text" id="pos" name="pos" required><br>
          <label>Telp :</label>
          <input type="text" id="telp" name="telp" required><br><br>

          <input type="hidden" id="status" name="status" value="Belum Selesai" required><br>

          <div align="center"><button type="submit" value="Simpan" name="Simpan">Simpan</button></div>
          <?php }
                                             }
                                                ?>
      </table>
    </form>
    </div>
  </div>
<div id="footer">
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