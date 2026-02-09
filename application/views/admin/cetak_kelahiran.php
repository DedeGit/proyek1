<!DOCTYPE html>
<html>
<head>
<title>PATIN ASMA</title>

<link href="<?php echo base_url();?>/assets/admin/css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<style>

.garis{
	border-bottom:1px solid #000;	
	width:975px;
	margin:0 auto;
	margin-bottom:15px;
	clear:both;
}
.kolom {
    -webkit-column-count: 2;
    -moz-column-count: 2;
    column-count: 2;
  }
</style>
</head>

<body onload="window.print()">
<?php foreach($cetak_kelahiran as $row) : 

        $id_permohonanakta=$row->id_permohonanakta;
        endforeach;
        ?>    
<p style="text-align:center;"><img src="<?php echo base_url()?>/assets/web/images/logo.png" width="115" height="115" style="float:left;" />
<center>
  <h2>
  <strong>PEMERINTAHAN KABUPATEN ROKAN HILIR<br/>
KECAMATAN TANAH PUTIH TANJUNG MELAWAN<br/>
Alamat : Jl. Tugu - Melayu Besar (28983)<br/></strong>
  </h2>
  </center></p>
  <br>
  <div class="garis"></div>
  <div class="kolom">
  <p style="text-align:left;"><br><br>
  No : <?php print $id_permohonanakta; ?>/Peny/TP-TM/2021<br>
  No : <?php print $id_permohonanakta; ?>/Peny/TP-TM/2021<br>
  Perihal: <U>Rekomendasi Akte Kelahiran</U><br><br><br><br><br></p>
  <p style="text-align:right;"><br>
  Melayu Besar, <?php echo date("d-m-Y") ?>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<br>
  K e p a d a :&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<br>
  Yth. Kepala Dinas Kependudukan&emsp;&emsp;&emsp;&emsp;&emsp;&ensp;<br>
  dan Transmigrasi Kabupaten&emsp;&emsp;&emsp;&emsp;&emsp;&ensp;<br>
  Rokan Hilir&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&ensp;<br>
  di-&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&ensp;&ensp;&nbsp;<br>
  <U>BAGANSIAPIAPI</U>&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<br></p>
  </div>
  <p style="text-align:center;">
  Terlampir bersama ini dikirimkan permohonan akte kelahiran atas nama :
</p>
          <div align="center">
              <table id="example1" align="center" class="table table-bordered table-striped">
<thead>
            <tr>
            <th><div align="center">No</div></th>
              <th><div align="center">Nama Lengkap</div></th>
              <th><div align="center">Jenis Kelamin</div></th>
              <th><div align="center">Tempat Dilahirkan</div></th>
           
              <th><div align="center">Tanggal Lahir</div></th>
            </tr>
          </thead>
              <tbody>
                
              <?php 
              $no=1;
              foreach($cetak_kelahiran as $row) : 


				$nama_bayi=$row->nama_bayi;
				$jk=$row->jk;
				$tmpt_dilahirkan=$row->tmpt_dilahirkan;
				$tanggal_lahir_bayi=$row->tanggal_lahir_bayi;
				endforeach;
				?>    
                          <tr>
                          <td><div align="center"><?php echo $no++; ?></div></td>
                            <td><div align="center"><?php print $nama_bayi; ?></div></td>
                            <td><div align="center"><?php print $jk; ?></div></td>
                            <td><div align="center"><?php print $tmpt_dilahirkan; ?></div></td>

                            <td><div align="center"><?php print $tanggal_lahir_bayi; ?></div></td>
                         </tr>
             </tbody>
         </table>

       
<div id="footer">
</div>
  </div>
  <?php 

              foreach($cetak_kelahiran as $row) : 
				$nama_ayah=$row->nama_ayah;
				$nama_ibu=$row->nama_ibu;
        $tempat_lahir_ayah=$row->tempat_lahir_ayah;
        $tempat_lahir_ibu=$row->tempat_lahir_ibu;
        $tanggal_lahir_ayah=$row->tanggal_lahir_ayah;
        $tanggal_lahir_ibu=$row->tanggal_lahir_ibu;
        $agama_ayah=$row->agama_ayah;
        $agama_ibu=$row->agama_ibu;
        $alamat_ayah=$row->alamat_ayah;
        $alamat_ibu=$row->alamat_ibu;
				endforeach;
				?>  
  <p>Adalah  kandung, dari: </p>
  <p style="text-align:left;">

1. Ayah<br>
Nama&emsp;&emsp;&emsp;&emsp;&emsp;&ensp;: <?php print $nama_ayah; ?><br>
Tempat/Tgl.Lahir&ensp;: <?php print $tempat_lahir_ayah; ?>,<?php print $tanggal_lahir_ayah; ?><br>
Agama&emsp;&emsp;&emsp;&emsp;&emsp;: <?php print $agama_ayah; ?><br>
Alamat&emsp;&emsp;&emsp;&emsp;&emsp;: <?php print $alamat_ayah; ?><br>
</p>
<p style="text-align:left;">

2. Ibu<br>
Nama&emsp;&emsp;&emsp;&emsp;&emsp;&ensp;: <?php print $nama_ibu; ?><br>
Tempat/Tgl.Lahir&ensp;: <?php print $tempat_lahir_ibu; ?>,<?php print  $tanggal_lahir_ibu; ?><br>
Agama&emsp;&emsp;&emsp;&emsp;&emsp;: <?php print $agama_ibu; ?><br>
Alamat&emsp;&emsp;&emsp;&emsp;&emsp;: <?php print $alamat_ibu; ?><br>
</p>
<p> &emsp;&emsp;&emsp;&emsp;Kepada yang bersangkutan kiranya dapat diberikan persetujuan penerbitan akte kelahiran dan sebagai kelengkapan Dokumen untuk mengurus Pendaftaran Akta Kelahiran Online</p>
			</div>
            <div class="main-row" align="justify">
                <li> Surat Keterangan Kelahiran dari dokter/bidan/penolong kelahiran</li>
                <li> Foto KTP kedua orang tua bayi</li>
                <li> Fotocopy Akta Perkawinan/Akta Nikah orang tua yang dilegalisir</li>
                <li> Fotocopy KTP 2 (dua) orang saksi yang mengetahui peristiwa</li>                
                <li> Formulir F2.01 dari Kelurahan / Kepenghuluan atau Pengantar dari Kelurahan / Kepenghuluan</li>
                <li> Foto Kartu Keluarga</li><br>
<p>Demikian disampaikan, untuk dapat menjadi pertimbangan seperlunya.</p>
<p style="text-align:right;"><right><b>CAMAT TANAH PUTIH TANJUNG MELAWAN</b></right></p><br><br>
<p style="text-align:right;"><br><br>

  <U>ROBBY KURNIAWAN,S.STP.M.SI</U>&emsp;&emsp;<br>
  PEMBINA&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<br>
  NIP. 19840222 200212 1 001&emsp;&emsp;&emsp;<br>
</p>

</body>
</html>