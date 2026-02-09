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
<?php foreach($cetak_berkaskk as $row) : 

        $id_berkass=$row->id_berkass;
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
          <div align="center">
              <table id="example1" align="center" class="table table-bordered table-striped">
<thead>
            <tr>
              <th><div align="center">NIK</div></th>
              <th><div align="center">Nama Lengkap</div></th>
              <th><div align="center">Jenis Permohonan</div></th>
              <th><div align="center">Tanggal Lahir</div></th>
              <th><div align="center">Tempat Lahir</div></th>
              <th><div align="center">Alamat</div></th>
            </tr>
          </thead>
              <tbody>
             <?php foreach($cetak_kk as $row) : 

$nik=$row->nik;
				$nama_lengkap=$row->nama_lengkap;
				$jenis_pm=$row->jenis_pm;
				$tanggl_lahir=$row->tanggl_lahir;
				$tmpt_lahir=$row->tmpt_lahir;
				$alamt=$row->alamt;

				endforeach;
				?> 
                          <tr>
                            <td><div align="center"><?php print $nik; ?></div></td>
                            <td><div align="center"><?php print $nama_lengkap; ?></div></td>
                            <td><div align="center"><?php print $jenis_pm; ?></div></td>
                            <td><div align="center"><?php print $tanggl_lahir; ?></div></td>
                            <td><div align="center"><?php print $tmpt_lahir; ?></div></td>
                            <td><div align="center"><?php print $alamt; ?></div></td>
                         </tr>
             </tbody>
         </table>

       
<div id="footer">
</div>
  </div>

  <p>Demikian disampaikan, untuk dapat menjadi pertimbangan seperlunya.</p>
<p style="text-align:right;"><right><b>CAMAT TANAH PUTIH TANJUNG MELAWAN</b></right></p><br><br>
<p style="text-align:right;"><br><br>

  <U>ROBBY KURNIAWAN,S.STP.M.SI</U>&emsp;&emsp;<br>
  PEMBINA&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<br>
  NIP. 19840222 200212 1 001&emsp;&emsp;&emsp;<br>
</p>
</body>
</html>