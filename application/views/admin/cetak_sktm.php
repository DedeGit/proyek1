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
<p style="text-align:center;"><center><h2>Surat Pengantar SKTM</h2>
<b>No : <?php print $id_berkasssss; ?>/TP-TM/2021</b></center></p><br><br>


          <div align="center">
              <table id="example1" align="center" class="table table-bordered table-striped">
<thead>
            <tr>
              <th><div align="center">NIK</div></th>
              <th><div align="center">Nama Lengkap</div></th>
              <th><div align="center">Keterangan Tujuan SKTM</div></th>
              <th><div align="center">Tanggal Lahir</div></th>
              <th><div align="center">Tempat Lahir</div></th>
              <th><div align="center">Alamat</div></th>
            </tr>
          </thead>
              <tbody>
             <?php foreach($cetak_sktm  as $row) : 

        $nik=$row->nik;
				$nama_lengkap=$row->nama_lengkap;
				$jenis_sktm=$row->jenis_sktm;
				$tanggl_lahir=$row->tanggl_lahir;
				$tmpt_lahir=$row->tmpt_lahir;
				$alamt=$row->alamt;

				endforeach;
				?> 
                          <tr>
                            <td><div align="center"><?php print $nik; ?></div></td>
                            <td><div align="center"><?php print $nama_lengkap; ?></div></td>
                            <td><div align="center"><?php print $jenis_sktm; ?></div></td>
                            <td><div align="center"><?php print $tanggl_lahir; ?></div></td>
                            <td><div align="center"><?php print $tmpt_lahir; ?></div></td>
                            <td><div align="center"><?php print $alamt; ?></div></td>
                         </tr>
             </tbody>
         </table>

         <table id="example1" align="center" class="table table-bordered table-striped">
<thead>
            <tr>
              <th><div align="center">Surat Rekomendasi Dari Kelurahan/Kepenghuluan</div></th>
              <th><div align="center">Foto KTM</div></th>
              <th><div align="center">Foto KK</div></th>

            </tr>
          </thead>
              <tbody>
					              
					<?php foreach($cetak_berkassktm as $row) : 

					$srt_ket_rtw=$row->srt_ket_rtw;
					$gbr_ktp=$row->gbr_ktp;
					$gbr_kk=$row->gbr_kk;

					endforeach;
					?>   
                          <tr>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->srt_ket_rtw) ?>" width="200px" height="150px"></div></td>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->gbr_ktp) ?>" width="200px" height="150px"></div></td>
                            <td><div align="center"><img src="<?php echo base_url('uploads/'.$row->gbr_kk) ?>" width="200px" height="150px"></div></td>

             </tbody>
         </table>
<div id="footer">
</div>
  </div>

<p>Demikian Surat Keterangan SKTM ini dibuat untuk dapat dipergunakan sebelumnya.</p>
<p style="text-align:right;"><right>Tanah Putih, ....................</right></p>
</body>
</html>