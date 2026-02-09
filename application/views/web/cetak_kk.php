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

<?php foreach($cetak_berkaskk as $row) : 
$id_berkass=$row->id_berkass;
endforeach;
?>


<h1>Nomor Bukti Pengurusan</h1>
<h1><?php print $id_berkass; ?></h1>

<?php foreach($cetak_kk as $row) : 

$nik=$row->nik;
$nama_lengkap=$row->nama_lengkap;
$tgl_daftar=$row->tgl_daftarr;
$tgl_ambil=$row->tgl_ambil;
$statuss=$row->statuss;
endforeach;
?>
<table>
<tr>
<td><h1>1. NIK </h1> </td> <td><h1>&emsp;:&emsp;</h1></td> <td><h1><?php print $nik; ?></h1></td>
</tr>
<tr>
<td><h1>2. Nama Lengkap</h1></td> <td><h1>&emsp;:&emsp;</h1></td> <td><h1><?php print $nama_lengkap; ?></h1></td>
</tr>
<tr>
<td><h1>3. Tanggal Pendaftaran </h1></td><td><h1>&emsp;:&emsp;</h1> </td> <td><h1><?php print $tgl_daftar; ?></h1></td>
</tr>
<tr>
<td><h1>4. Status </h1></td> <td><h1>&emsp;:&emsp; </h1> </td><td><h1><?php print $statuss; ?></h1></td>
</tr>
<tr>
<td><h1>5. Tanggal Pengambilan </h1></td><td><h1>&emsp;:&emsp;</h1> </td><td><h1><?php print $tgl_ambil; ?></h1></td>
</tr>
<tr>
<td><h1>6. Keterangan </h1></td> <td><h1>&emsp;:&emsp; </h1></td><td><h1>Pendaftaran Kartu Keluarga</h1> </td>
</tr>
</table>


</body>
</html>