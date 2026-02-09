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

      <div class="main-row"><li style="float:right"><a href="<?php echo base_url()?>index.php/Data_Penduduk/index">Kembali</a></li></div>
    </ul>

<?php
  $no=1;
    if(isset($data_kelahiran)){
      foreach($data_kelahiran as $row){
    ?>
          <?php }
        }
          ?>

  <!-- main -->
  <div class="main">
    <h1>Form <br>Registrasi Penduduk Online</h1>
    <div class="main-row"> 
    <div><?= validation_errors() ?></div>

    <form action="<?php echo base_url()?>index.php/Data_Penduduk/daftarpenduduk" method="POST">
      <table>
          <legend><span class="number">1</span>Data Diri</legend><br>
          <label>NIK :</label>
          <input type="text" name="nik" required><br>
          <label>Nama Lengkap :</label>
          <input type="text" name="nml" ><br>
          <label>Tempat Lahir :</label>
          <input type="text" id="tmpt" name="tmpt" ><br>      
          <label>Tanggal Lahir :</label>
          <input type="date" id="tgl" name="tgl" ><br>
          <div class="form-group form-group-sm">
                    <label class="control-label col-sm-3">Jenis Kelamin</label>
                    <div class="col-sm-7">
                    <input type="radio"  name="jk" class="form control" id="laki" value="Laki-Laki">Laki-Laki
                    <input type="radio"  name="jk" class="form control" id="perempuan" value="Perempuan">Perempuan
                </div><br>
          <label>Alamat :</label>
          <input type="text" id="alamt" name="alamt" ><br>
          <label>RT :</label>
          <input type="text" id="rt" name="rt" ><br>
          <label>RW :</label>
          <input type="text" id="rw" name="rw" ><br>
          <label>Kelurahan :</label>
          <input type="text" id="kel" name="kel" ><br>
          <label>Kecamatan :</label>
          <input type="text" id="kec" name="kec" ><br>
          <label>Kabupaten :</label>
          <input type="text" id="kab" name="kab" ><br>
          <label>Provinsi :</label>
          <input type="text" id="prov" name="prov" ><br>
          <div class="form-group form-group-sm">
                  <label class=" control-label col-sm-3" for="agm">Agama</label>
                   <div class="col-sm-3">
                    <select name="agm" class="form-control" id="agm">
                    <option value="">--Pilih--</option>
                    <option value="Islam">Islam</option>
                    <option value="Protestan">Protestan</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Buddha">Buddha</option>
                    <option value="Khonghucu">Khonghucu</option>
                    </select >
                  </div>
                  <div class="form-group form-group-sm">
                  <label class=" control-label col-sm-3" for="pddkn">Pendidikan</label>
                   <div class="col-sm-3">
                    <select name="pddkn" class="form-control" id="pddkn">
                    <option value="">--Pilih--</option>
                    <option value="Tidak/Belum Sekolah">Tidak/Belum Sekolah</option>
                    <option value="Belum Tamat SD/Sederajat">Belum Tamat SD/Sederajat</option>
                    <option value="Tamat SD/Sederajat">Tamat SD/Sederajat</option>
                    <option value="SLTP/Sederajat">SLTP/Sederajat</option>
                    <option value="SLTA/Sederajat">SLTA/Sederajat</option>
                    <option value="Diploma I/II">Diploma I/II</option>
                    <option value="Akademi/Diploma III/S.Muda">Akademi/Diploma III/S.Muda</option>
                    <option value="Diploma IV/Strata I">Diploma IV/Strata I</option>
                    <option value="Strata II">Strata II</option>
                    <option value="Strata III">Strata III</option>
                    </select >
                  </div>
                 </div>
                 <div class="form-group form-group-sm">
                  <label class=" control-label col-sm-3" for="kwn">Status Perkawinan</label>
                   <div class="col-sm-3">
                    <select name="kwn" class="form-control" id="kwn">
                    <option value="">--Pilih--</option>
                    <option value="Belum Kawin">Belum Kawin</option>
                    <option value="Kawin">Kawin</option>
                    <option value="Cerai Hidup">Cerai Hidup</option>
                    <option value="Cerai Mati">Cerai Mati</option> 
                    </select>
                  </div>
                 </div>
          <label>Pekerjaan :</label>
          <input type="text" id="pkjn" name="pkjn" ><br>


                    
          <div align="center"><button type="submit" value="Simpan">Simpan</button></div>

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