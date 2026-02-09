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
      <div class="main-row"><li><a class="active" href="<?php echo base_url()?>index.php/Aktakelahiran/indexweb">Akta Kelahiran</a></li></div>
      <div class="main-row"><li><a href="<?php echo base_url()?>index.php/Kartukeluarga/indexweb">Kartu Keluarga</a></li></div>
      <div class="main-row"><li><a href="<?php echo base_url()?>index.php/Pindahdomisili/indexweb">Pindah Domisili</a></li></div>
      <div class="main-row"><li><a href="<?php echo base_url()?>index.php/Sktm/indexweb">SKTM</a></li></div>
      <div class="main-row"><li style="float:right"><a href="<?php echo base_url()?>index.php/Aktakelahiran/bantuankelahiran">Bantuan</a></li></div>
      <div class="main-row"><li style="float:right"><a href="<?php echo base_url()?>index.php/Aktakelahiran/indexdaftar">Kembali</a></li></div>
    </ul>



 <!-- Main content -->
 <section class="content">
         <div class="main">
    <h1>Form Pendaftaran <br>Akta Kelahiran Online</h1>
    <div class="main-row"> 
    <div><?= validation_errors() ?></div>

         <form action="<?php echo base_url()?>index.php/Aktakelahiran/daftarkelahiran" method="POST">
      <table>

      <?php
                                            if(isset($data_penduduk)){
                                                foreach($data_penduduk as $row2){
                                                  $id = $row2->nik;
                                            ?>
                                            <?php
  $no=1;
    if(isset($data_kelahiran)){
      foreach($data_kelahiran as $row){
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
                      <h4 class="box-title">Nama Pendaftar</h4>
                    </div>
                    <div class="box-body pad">
                      <textarea id="nm" name="nm" rows="2" cols="130,9" value="<?php echo $row2->nama; ?>" readonly ><?php echo $row2->nama; ?></textarea>
                    </div>
                  </div>
                  </div>
                </div>
                <legend><span class="number">1</span>Data Ayah</legend><br>
                <label>Nama Lengkap :</label>
          <input type="text" name="nmay" ><br>
          <label>NIK :</label>
          <input type="text" id="nikay" name="nikay" ><br>
          <label>Tempat Lahir :</label>
          <input type="text" id="tmptay" name="tmptay" ><br>      
          <label>Tanggal Lahir :</label>
          <input type="date" id="tglay" name="tglay" ><br>
          <div class="form-group form-group-sm">
                  <label class=" control-label col-sm-3" for="agmay">Agama</label>
                   <div class="col-sm-3">
                    <select name="agmay" class="form-control" id="agmay">
                    <option value="">--Pilih--</option>
                    <option value="Islam">Islam</option>
                    <option value="Protestan">Protestan</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Buddha">Buddha</option>
                    <option value="Khonghucu">Khonghucu</option>
                    </select >
                  </div>
                  <label>Alamat :</label>
          <input type="text" id="alamtay" name="alamtay" ><br>
          <label>Pekerjaan :</label>
          <input type="text" id="pkay" name="pkay" ><br>
          <label>Nomor Telepon :</label>
          <input type="text" id="telpay" name="telpay" ><br>

          <legend><span class="number">2</span>Data Ibu</legend><br>
                <label>Nama Lengkap :</label>
          <input type="text" name="nmib" ><br>
          <label>NIK :</label>
          <input type="text" id="nikib" name="nikib" ><br>
          <label>Tempat Lahir :</label>
          <input type="text" id="tmptib" name="tmptib" ><br>      
          <label>Tanggal Lahir :</label>
          <input type="date" id="tglib" name="tglib" ><br>
          <div class="form-group form-group-sm">
                  <label class=" control-label col-sm-3" for="agmib">Agama</label>
                   <div class="col-sm-3">
                    <select name="agmib" class="form-control" id="agmib">
                    <option value="">--Pilih--</option>
                    <option value="Islam">Islam</option>
                    <option value="Protestan">Protestan</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Buddha">Buddha</option>
                    <option value="Khonghucu">Khonghucu</option>
                    </select >
                  </div>
                  <label>Alamat :</label>
          <input type="text" id="alamtib" name="alamtib" ><br>
          <label>Pekerjaan :</label>
          <input type="text" id="pkib" name="pkib" ><br>
 <label>Nomor Telepon :</label>
          <input type="text" id="telpib" name="telpib" ><br>

          <legend><span class="number">3</span>Data Bayi</legend><br>
          <label>Nama Lengkap :</label>
          <input type="text" name="nmbay" ><br>
          <label>Tempat Lahir :</label>
          <input type="text" id="tmptbay" name="tmptbay" ><br>      
          <label>Tanggal Lahir :</label>
          <input type="date" id="tglbay" name="tglbay" ><br>
          <div class="form-group form-group-sm">
                    <label class="control-label col-sm-3">Jenis Kelamin</label>
                    <div class="col-sm-7">
                    <input type="radio"  name="jk" class="form control" id="laki" value="Laki-Laki">Laki-Laki
                    <input type="radio"  name="jk" class="form control" id="perempuan" value="Perempuan">Perempuan
                </div><br>

                <div class="form-group">
                  <div class="col-md-12">
                  <div class="box box-info">
                    <div class="box-header">
                      <h4 class="box-title">Tempat Dilahirkan</h4>
                    </div>
                    <div class="box-body pad">

                      <input type="radio" id="ttl" value="Rumah Sakit" name="ttl" ><label class="light">Rumah Sakit</label><br>
                      <input type="radio" id="ttl" value="Puskesmas" name="ttl" ><label class="light">Puskesmas</label><br>
                      <input type="radio" id="ttl" value="Poliklinik" name="ttl" ><label class="light">Poliklinik</label><br>
                      <input type="radio" id="ttl" value="Rumah" name="ttl" ><label class="light">Rumah</label><br>
                      <input type="radio" id="ttl" value="Lainnya" name="ttl" ><label class="light">Lainnya</label>
                    </div>
                  </div>
                  </div>
                </div>
          <label>Anak Ke :</label>
          <input type="text" id="ank" name="ank" ><br>



                <input type="hidden" id="status" name="status" value="Belum Selesai" required><br>              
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
        </table>
    </form>
             
    </div>
  </div>
<div id="footer">
</div>
</section>
  <!-- copyright -->
  <div class="copyright">
    <p>PERHATIAN !!!</p>
    <p>"Barang siapa dengan sengaja melakukan pemalsuan identitas diri atau dokumen terhadap instansi pelaksana,</p>
    <p>maka dapat terancam hukuman pidana 6 tahun atau denda sebesar 50 Juta Rupiah"</p>
    <p>Undang-Undang No.23 Tahun 2006 Bab 12</p>
  </div>

</body>
</html>