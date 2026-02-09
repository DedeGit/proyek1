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

</style>
</head>
<body onload="window.print()">
<center>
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

<?php foreach($cetak_berkassktm as $row) : 
$id_berkasssss=$row->id_berkasssss;
endforeach;
?>


<h1>Nomor Bukti Pengurusan</h1>
<h1><?php print $id_berkasssss; ?></h1>

<?php foreach($cetak_sktm as $row) : 

$nik=$row->nik;
$nama_lengkap=$row->nama_lengkap;
$tgl_daftarrrr=$row->tgl_daftarrrrr;
$tgl_ambil=$row->tgl_ambil;
$statusssss=$row->statusssss;
endforeach;
?>

<table>
<tr>
<td><h2>2. NIK </h2> </td> <td><h2>&emsp;:&emsp;</h2></td> <td><h2><?php print $nik; ?></h2></td>
</tr>
<tr>
<td><h2>2. Nama Lengkap</h2></td> <td><h2>&emsp;:&emsp;</h2></td> <td><h2><?php print $nama_lengkap; ?></h2></td>
</tr>
<tr>
<td><h2>3. Tanggal Pendaftaran </h2></td><td><h2>&emsp;:&emsp;</h2> </td> <td><h2><?php print $tgl_daftarrrr; ?></h2></td>
</tr>
<tr>
<td><h2>4. Status </h2></td> <td><h2>&emsp;:&emsp; </h2> </td><td><h2><?php print $statusssss; ?></h2></td>
</tr>
<tr>
<td><h2>5. Tanggal Pengambilan </h2></td><td><h2>&emsp;:&emsp;</h2> </td><td><h2><?php print $tgl_ambil; ?></h2></td>
</tr>
<tr>
<td><h2>6. Keterangan </h2></td> <td><h2>&emsp;:&emsp; </h2></td><td><h2>Pendaftaran Surat Keterangan Tidak Mampu</h2> </td>
</tr>
</table>

</body>
</html>