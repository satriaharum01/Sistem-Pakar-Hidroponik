<?php

error_reporting(0);
    if(!empty($_GET['download'] == 'doc')){
        header("Content-Type: application/vnd.ms-word");
        header("Expires: 0");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
        header("content-disposition: attachment;filename=".date('d-m-Y')."_laporan_hasil_akhir.doc");
    }
    if(!empty($_GET['download'] == 'xls')){
        header("Content-Type: application/force-download");
        header("Cache-Control: no-cache, must-revalidate");
        header("Expires: 0");
        header("content-disposition: attachment;filename=".date('d-m-Y')."_laporan_hasil_akhir.xls");
    }
?>
<?php
        $tgla = $user->tgl_bergabung;
        $tglk = $user->tgl_lahir;
        $bulan = array(
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        );
    
        $array1=explode("-",$tgla);
        $tahun=$array1[0];
        $bulan1=$array1[1];
        $hari=$array1[2];
        $bl1 = $bulan[$bulan1];
		$tgl1 = $hari.' '.$bl1.' '.$tahun;
		

        $array2=explode("-",$tglk);
        $tahun2=$array2[0];
        $bulan2=$array2[1];
        $hari2=$array2[2];
        $bl2 = $bulan[$bulan2];
        $tgl2 = $hari2.' '.$bl2.' '.$tahun2;
?>

<!DOCTYPE html>
<html>
	<head>
        <link rel="stylesheet" href="<?php echo base_url('assets/print/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css')?>">  
        <link rel="stylesheet" href="<?php echo base_url('assets/print/bower_components/bootstrap/dist/css/bootstrap.min.css')?>">
        <title> <?=$title?></title>
		<style>
            .login-form-title img {
            width: 100%;
            margin: auto;
            }
            .param > tr > td{
                font-weight: bold;
                padding: 2px;
            }
            th{
                text-align:justify;
            }
            .hr1{
                margin-left:auto;
                margin-top:0;
                margin-bottom:0;
                margin-right:auto;
                border: 2px solid black;
                width: 95%;
            }
            .hr2{
                margin-left:auto;
                margin-top:5px;
                margin-right:auto;
                border: 1px solid black;
                width: 95%;
            }
			body {
				background: rgba(0,0,0,0.2);
			}
            .tanda-tangan{
                float: right;
                margin-top: 50px;
                position: relative;
                right: 10px;
            }
			
            page[size="A4"] {
				background: white;
				
                width: 21cm;
                /*
				height: 29.7cm;
				*/
                display: block;
				margin: auto;
                margin-bottom: 2.54cm;
				box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
				padding-left:1cm;
				padding-right:1cm;
				padding-top:0.5cm;
				padding-bottom:1.5cm;
			}
			@media print {
				body, page[size="A4"] {
					margin: 0;
					box-shadow: 0;
                    margin-bottom: 2.54cm;
				}
			}
		</style>
	</head>
	<body>
        <div class="container">
            <br/> 
            <div class="pull-left">
                Cetak Hasil [ Size : A4 ]
            </div>
            <div class="pull-right"> 
            <button type="button" class="btn btn-success btn-md" onclick="printDiv('printableArea')">
                <i class="fa fa-print"> </i> Print File
            </button>
            </div>
        </div>
        <br/>
        <div id="printableArea">
            <page size="A4">
  <section class="content">
  <span class="login-form-title">
            <img src="">
            </span>
    <div class="row">
	    <div class="col-md-12">
            <center style="text-transform: uppercase;margin-bottom:5%;"> 
                <h2>Hasil Diagnosa Penyakit</h2>
            </center>
	        <div class="box box-primary">
				<!-- /.box-header -->
                <div class="box-body" style="display:flex;margin-bottom:5%;">
                    <div style="width:50%;">
                        <h4><?=$penyakit?></h4>
                        <br>
                        <h4>Kode Penyakit : <?=$kode?></h4>
                        <br>
                        <br>
                        
                    </div>
                    <img style="height: 30%; width: 50%;" src="<?php echo base_url('assets/img/')?>/<?=$foto?>">
                    </img>
                </div>
                <div>
                <table class="table">
                    <thead>
                        <tr>
                            <th  style="vertical-align:top;" width="15%">Solusi : </th>
                            <th  style="vertical-align:top;"><?=$solusi?></th>
                        </tr>
                        <tr>
                            <th  style="vertical-align:top;">Fungsi : </th>
                            <th  style="vertical-align:top;"><?=$fungsi?></th>
                            </tr>     
                    </thead>    
                </table>
                </div>
            </div>
        </div>
    </div>
</section>
            </page>
        </div>
  </body>
    <!-- Bootstrap core JavaScript-->
    <script src="<?php echo base_url('assets/vendor/jquery/jquery.min.js');?>"></script>
    <script src="<?php echo base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js');?>"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?php echo base_url('assets/vendor/jquery-easing/jquery.easing.min.js');?>"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?php echo base_url('assets/js/sb-admin-2.min.js');?>"></script>
    <!-- Page level plugins -->
    <script src="<?php echo base_url('assets/vendor/datatables/jquery.dataTables.min.js');?>"></script>
    <script src="<?php echo base_url('assets/vendor/datatables/dataTables.bootstrap4.min.js');?>"></script>
    <script>
    $(function() {
        
    });
    function printDiv(divName) {
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
  </script>
  
</html>