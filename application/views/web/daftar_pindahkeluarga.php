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
    if(isset($data_pindahkeluarga)){
      foreach($data_pindahkeluarga as $row){
                                                  $id = $row->id_keluarga;
    ?>
          <?php }
        }
          ?>

  <!-- main -->
  <div class="main">
    <h1>Form Permohonan Pindah Keluar</h1>
    <div class="main-row"> 

    <div><?= validation_errors() ?></div>
    <form action="<?php echo base_url()?>index.php/Pindahkeluarga/simpaneditdaftar/<?php echo $id; ?>" method="POST">
      <table>
      <input type="hidden" id="id" name="id" value="<?php echo $row->id_keluarga ?>" required><br>              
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
                <legend><span class="number">1</span>Data Keluarga Yang Ikut Pindah</legend><br>
          <label>Nama Lengkap :</label>
          <input type="text" name="nm1" ><br>
          <label>NIK :</label>
          <input type="text" id="nik1" name="nik1" ><br>
          <label>Masa Berlaku KTP s/d :</label>
          <input type="text" id="mb1" name="mb1" ><br>      
          <label>SHDK :</label>
          <input type="text" id="sh1" name="sh1" ><br>

          <legend><span class="number">2</span>Data Keluarga Yang Ikut Pindah</legend><br>
          <label>Nama Lengkap :</label>
          <input type="text" name="nm2" ><br>
          <label>NIK :</label>
          <input type="text" id="nik2" name="nik2" ><br>
          <label>Masa Berlaku KTP s/d :</label>
          <input type="text" id="mb2" name="mb2" ><br>      
          <label>SHDK :</label>
          <input type="text" id="sh2" name="sh2" ><br>

          <legend><span class="number">3</span>Data Keluarga Yang Ikut Pindah</legend><br>
          <label>Nama Lengkap :</label>
          <input type="text" name="nm3" ><br>
          <label>NIK :</label>
          <input type="text" id="nik3" name="nik3" ><br>
          <label>Masa Berlaku KTP s/d :</label>
          <input type="text" id="mb3" name="mb3" ><br>      
          <label>SHDK :</label>
          <input type="text" id="sh3" name="sh3" ><br>

          <legend><span class="number">4</span>Data Keluarga Yang Ikut Pindah</legend><br>
          <label>Nama Lengkap :</label>
          <input type="text" name="nm4" ><br>
          <label>NIK :</label>
          <input type="text" id="nik4" name="nik4" ><br>
          <label>Masa Berlaku KTP s/d :</label>
          <input type="text" id="mb4" name="mb4" ><br>      
          <label>SHDK :</label>
          <input type="text" id="sh4" name="sh4" ><br>

          <legend><span class="number">5</span>Data Keluarga Yang Ikut Pindah</legend><br>
          <label>Nama Lengkap :</label>
          <input type="text" name="nm5" ><br>
          <label>NIK :</label>
          <input type="text" id="nik5" name="nik5" ><br>
          <label>Masa Berlaku KTP s/d :</label>
          <input type="text" id="mb5" name="mb5" ><br>      
          <label>SHDK :</label>
          <input type="text" id="sh5" name="sh5" ><br>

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