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
    <div class="main-row"><li><a href="<?php echo base_url()?>index.php/Index2/indexweb">Beranda</a></li></div>
      <div class="main-row"><li><a class="active" href="<?php echo base_url()?>index.php/Kritik/indexweb">Kritik</a></li></div>
      <div class="main-row"><li><a href="<?php echo base_url()?>index.php/Saran/indexweb">Saran</a></li></div>
  <div class="main-row"><li style="float:right"><a href="<?php echo base_url()?>index.php/Kritik/bantuankritik">Bantuan</a></li></div>
      <div class="main-row"><li style="float:right"><a href="<?php echo base_url()?>index.php/Kritik/indexweb">Kembali</a></li></div>
    </ul>

<?php
  $no=1;
    if(isset($data_kr)){
      foreach($data_kr as $row){
    ?>
          <?php }
        }
          ?>

  <!-- main -->
  <div class="main">
    <h1>Form <br>Kritik Online</h1>
    <div class="main-row"> 
    <div><?= validation_errors() ?></div>

    <form action="<?php echo base_url()?>index.php/Kritik/daftarkritik" method="POST">
      <table>
          <legend><span class="number">1</span>Data Diri</legend><br>
          <label>NIK :</label>
          <input type="text" name="nik" required><br>
      
          <label>Isi Kritik Anda :</label>
          <textarea rows="5" cols="50" id="ktrng" name="ktrng" required></textarea><br/>  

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