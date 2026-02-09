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
      <div class="main-row"><li style="float:right"><a href="<?php echo base_url()?>index.php/Pindahdomisili/indexdaftar">Kembali</a></li></div>
    </ul>


<?php
  $no=1;
    if(isset($data_pindahkeluar1)){
      foreach($data_pindahkeluar1 as $row){
                                                  $id = $row->id_tujuan;
    ?>
          <?php }
        }
          ?>

  <!-- main -->
  <div class="main">
    <h1>Form Permohonan Pindah Keluar</h1>
    <div class="main-row"> 

    <div><?= validation_errors() ?></div>
    <form action="<?php echo base_url()?>index.php/Pindahdomisili1/simpaneditdaftar/<?php echo $id; ?>" method="POST">
      <table>
      <input type="hidden" id="id" name="id" value="<?php echo $row->id_tujuan ?>" required><br>              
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
                      <h4 class="box-title">Alasan Pindah</h4>
                    </div>
                    <div class="box-body pad">

                      <input type="radio" id="alsn" value="Pekerjaan" name="alsn" ><label class="light">Pekerjaan</label><br>
                      <input type="radio" id="alsn" value="Pendidikan" name="alsn" ><label class="light">Pendidikan</label><br>
                      <input type="radio" id="alsn" value="Keamanan" name="alsn" ><label class="light">Keamanan</label><br>
                      <input type="radio" id="alsn" value="Kesehatan" name="alsn" ><label class="light">Kesehatan</label><br>
                      <input type="radio" id="alsn" value="Perumahan" name="alsn" ><label class="light">Perumahan</label><br>
                      <input type="radio" id="alsn" value="Keluarga" name="alsn" ><label class="light">Keluarga</label><br>
                      <input type="radio" id="alsn" value="Lainnya" name="alsn" ><label class="light">Lainnya</label><br>

                    </div>
                  </div>
                  </div>
                </div>

          <legend><span class="number"></span>Data Kepindahan</legend><br>
          <label>Alamat Tujuan Pindah :</label>
          <input type="text" id="almtt" name="almtt" required><br>
          <label>RT :</label>
          <input type="text" id="rtt" name="rtt" required><br>
          <label>RW :</label>
          <input type="text" id="rww" name="rww" required><br>
          <label>Dusun :</label>
          <input type="text" id="dsn" name="dsn" required><br>
          <label>Propinsi :</label>
          <input type="text" id="prov" name="prov" required><br>
          <label>Kabupaten :</label>
          <input type="text" id="kabb" name="kabb" required><br>
          <label>Kecamatan :</label>
          <input type="text" id="kecc" name="kecc" required><br>
          <label>Kelurahan :</label>
          <input type="text" id="kell" name="kell" required><br>
          <label>Kode Pos :</label>
          <input type="text" id="ps" name="ps" required><br><br>
          <div class="form-group form-group-sm">
                    <label class="control-label col-sm-3">Jenis Kepindahan</label>
                    <div class="col-sm-7">

                    <input type="radio"  name="jk" class="form control" id="jk" value="Kep. Keluarga dan Seluruh Anggota">Kep. Keluarga dan Seluruh Anggota
                    <input type="radio"  name="jk" class="form control" id="jk" value="Kep. Keluarga ">Kep. Keluarga 
                    <input type="radio"  name="jk" class="form control" id="jk" value="Kep. Anggota Keluarga">Kep. Anggota Keluarga
                </div><br>
                <div class="form-group form-group-sm">
                    <label class="control-label col-sm-3">Status KK bagi Yang Tidak Pindah</label>
                    <div class="col-sm-7">
                    <input type="radio"  name="ytp" class="form control" id="ytp" value="Numpang KK">Numpang KK
                    <input type="radio"  name="ytp" class="form control" id="ytp" value="Membuat KK Baru">Membuat KK Baru
                    <input type="radio"  name="ytp" class="form control" id="ytp" value="Nomor KK Tetap">Nomor KK Tetap
                </div><br>
                <div class="form-group form-group-sm">
                    <label class="control-label col-sm-3">Status KK bagi Yang Pindah</label>
                    <div class="col-sm-7">
                    <input type="radio"  name="yp" class="form control" id="yp" value="Numpang KK">Numpang KK
                    <input type="radio"  name="yp" class="form control" id="yp" value="Membuat KK Baru">Membuat KK Baru
                    <input type="radio"  name="yp" class="form control" id="yp" value="Nomor KK Tetap">Nomor KK Tetap
                </div><br>

          <div align="center"><button type="submit" value="Simpan" name="Simpan">Simpan</button></div>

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