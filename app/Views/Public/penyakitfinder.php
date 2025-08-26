<?= $this->extend('theme/public'); ?>
<?= $this->section('content') ?>
<style>
    .invalid {
        position: absolute;
        width:  100%;
        top:0;
        margin-top:25%;
        margin-left:auto;
        margin-right:auto;
    }
</style>
  <!-- about section -->
<section class="invalid about_section layout_padding">
    <div class="about_container">
        <h1 class="custom_heading" style="margin-left:5%;">
                Diagnosis Penyakit Hidroponik
        </h1>
        <div class="container">
        
            <div class="table-responsive">
            <form action="">
                <div class="modal-body"> 
                    <div class="form-group">
                        <label>Gejala 1</label>
                        <select id="List1" class="form-control" onchange="filter1()">
                            
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Gejala 2</label>
                        <select id="List2" class="form-control" onchange="filter2()">
                            
                        </select>
                    </div>
                    <div class="form-group" >
                        <label>Gejala 3</label>
                        <select id="List3" class="form-control" onchange="filter3()">
                            
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Gejala 4</label>
                        <select id="List4" class="form-control" onchange="filter4()">
                            
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Gejala 5</label>
                        <select id="List5" class="form-control" onchange="filter5()">
                            
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Gejala 6</label>
                        <select id="List6" class="form-control" onchange="filter6()">
                            
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Gejala 7</label>
                        <select id="List7" class="form-control">
                            
                        </select>
                    </div>
                    <button type="reset" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Tutup</button>
                    <button type="button" class="btn btn-primary btn-simpan"> Proses</button>
                    <a id="cetak" class="btn btn-danger disabled" href="#"><i class="fa fa-print"></i> cetak</a>
                </div>
                <div class="modal-body">
                    <textarea disabled class="form-control" name="" id="hasil" cols="30" rows="10"></textarea>
                </div>
            </form>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
<?= $this->section('custom_script') ?>
<script>
    $(function() {
        $('#List1').append('<option value="0" disabled selected>---- Pilih Gejala -----</option>');
        $('#List2').prop('disabled', true);
        $('#List3').prop('disabled', true);
        $('#List4').prop('disabled', true);
        $('#List5').prop('disabled', true);
        $('#List6').prop('disabled', true);
        $('#List7').prop('disabled', true);
        $('.btn-simpan').prop('disabled', true);
        $.ajax({
            url: "<?=base_url('gejala');?>/getJson",
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                $('#List1').append('<option value="' + row.id + '">' + row.kode + ' - '  + row.nama +'</option>');
            })
            }
        });
        
    });

    function filter1()
    { 
        
        var val = $("#List1 option:selected").val();
        
        $('#List2').prop('disabled', false);
        $('#List2').children().remove().end();
        $('#List3').prop('disabled', true);
        $('#List3').children().remove().end();
        $('#List4').prop('disabled', true);
        $('#List4').children().remove().end();
        $('#List5').prop('disabled', true);
        $('#List5').children().remove().end();
        $('#List6').prop('disabled', true);
        $('#List6').children().remove().end();
        $('#List7').prop('disabled', true);
        $('#List7').children().remove().end();
        $('#List2').append('<option value="0" disabled selected>---- Pilih Gejala -----</option>');
        
        $.ajax({
            url: "<?=base_url('gejala');?>/getJson/",
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                $('#List2').append('<option disabled value="' + row.id + '">' + row.kode + ' - '  + row.nama +'</option>');
            })
            }
        });
        $.ajax({
            url: "<?=base_url('gejala');?>/cari_penyakit/"+val,
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                if(row.id === "0" || row.id === val){}else
                {
                    $('#List2').children('option[value="' + row.id + '"]').attr('disabled', false);
                }
            })
            }
        });
    }

    function filter2()
    {
        $('#List3').prop('disabled', false);
        $('.btn-simpan').prop('disabled', true);
        $('#List3').children().remove().end();
        $('#List4').prop('disabled', true);
        $('#List4').children().remove().end();
        $('#List5').prop('disabled', true);
        $('#List5').children().remove().end();
        $('#List6').prop('disabled', true);
        $('#List6').children().remove().end();
        $('#List7').prop('disabled', true);
        $('#List7').children().remove().end();
        $('#List3').append('<option value="0" disabled selected>---- Pilih Gejala -----</option>');

        var val = $("#List1 option:selected").val();
        var val1 = $("#List2 option:selected").val();
        $.ajax({
            url: "<?=base_url('gejala');?>/getJson/",
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                    $('#List3').append('<option disabled value="' + row.id + '">' + row.kode + ' - '  + row.nama +'</option>');
                
                
            })
            }
        });
        $.ajax({
            url: "<?=base_url('gejala');?>/cari_penyakit/"+val+"/"+val1,
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                if(row.id === "0" || row.id === val || row.id === val1){}else
                {
                    $('#List3').children('option[value="' + row.id + '"]').attr('disabled', false);
                }
                
            })
            }
        });
    }

    function filter3()
    {
        $('#List4').prop('disabled', false);
        $('.btn-simpan').prop('disabled', false);
        $('#List4').children().remove().end();
        $('#List5').prop('disabled', true);
        $('#List5').children().remove().end();
        $('#List6').prop('disabled', true);
        $('#List6').children().remove().end();
        $('#List7').prop('disabled', true);
        $('#List7').children().remove().end();
        $('#List4').append('<option value="0" disabled selected>---- Pilih Gejala -----</option>');
        var val = $("#List1 option:selected").val();
        var val1 = $("#List2 option:selected").val();
        var val2 = $("#List3 option:selected").val();
        $.ajax({
            url: "<?=base_url('gejala');?>/getJson/",
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                    $('#List4').append('<option disabled value="' + row.id + '">' + row.kode + ' - '  + row.nama +'</option>');
                
                
            })
            }
        });
        $.ajax({
            url: "<?=base_url('gejala');?>/cari_penyakit/"+val+"/"+val1+"/"+val2,
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                if(row.id === "0" || row.id === val || row.id === val1 || row.id === val2){}else
                {
                    $('#List4').children('option[value="' + row.id + '"]').attr('disabled', false);
                }
                
            })
            }
        });
    }

    function filter4()
    {
        $('#List5').prop('disabled', false);
        $('.btn-simpan').prop('disabled', false);
        $('#List5').children().remove().end();
        $('#List6').prop('disabled', true);
        $('#List6').children().remove().end();
        $('#List7').prop('disabled', true);
        $('#List7').children().remove().end();

        $('#List5').append('<option value="0" disabled selected>---- Pilih Gejala -----</option>');
        var val = $("#List1 option:selected").val();
        var val1 = $("#List2 option:selected").val();
        var val2 = $("#List3 option:selected").val();
        var val3 = $("#List4 option:selected").val();
        $.ajax({
            url: "<?=base_url('gejala');?>/getJson/",
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                    $('#List5').append('<option disabled value="' + row.id + '">' + row.kode + ' - '  + row.nama +'</option>');
                
                
            })
            }
        });
        $.ajax({
            url: "<?=base_url('gejala');?>/cari_penyakit/"+val+"/"+val1+"/"+val2+"/"+val3,
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                if(row.id === "0" || row.id === val || row.id === val1 || row.id === val2 || row.id === val3){}else
                {
                    $('#List5').children('option[value="' + row.id + '"]').attr('disabled', false);
                }
                
            })
            }
        });
    }    
    
    function filter5()
    {
        $('#List6').prop('disabled', false);
        $('.btn-simpan').prop('disabled', false);
        $('#List6').children().remove().end();
        $('#List7').prop('disabled', true);
        $('#List7').children().remove().end();
        $('#List6').append('<option value="0" disabled selected>---- Pilih Gejala -----</option>');
        
        var val = $("#List1 option:selected").val();
        var val1 = $("#List2 option:selected").val();
        var val2 = $("#List3 option:selected").val();
        var val3 = $("#List4 option:selected").val();
        var val4 = $("#List5 option:selected").val();
        $.ajax({
            url: "<?=base_url('gejala');?>/getJson/",
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                    $('#List6').append('<option disabled value="' + row.id + '">' + row.kode + ' - '  + row.nama +'</option>');
                
            })
            }
        });
        $.ajax({
            url: "<?=base_url('gejala');?>/cari_penyakit/"+val+"/"+val1+"/"+val2+"/"+val3+"/"+val4,
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                if(row.id === "0" || row.id === val || row.id === val1 || row.id === val2 || row.id === val3 || row.id === val4){}else
                {
                    $('#List6').children('option[value="' + row.id + '"]').attr('disabled', false);
                }
                
            })
            }
        });
    }
    
    function filter6()
    {
        $('#List7').prop('disabled', false);
        $('.btn-simpan').prop('disabled', false);
        $('#List7').children().remove().end();
        $('#List7').append('<option value="0" disabled selected>---- Pilih Gejala -----</option>');
        
        var val = $("#List1 option:selected").val();
        var val1 = $("#List2 option:selected").val();
        var val2 = $("#List3 option:selected").val();
        var val3 = $("#List4 option:selected").val();
        var val4 = $("#List5 option:selected").val();
        var val5 = $("#List6 option:selected").val();
        $.ajax({
            url: "<?=base_url('gejala');?>/getJson/",
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                    $('#List7').append('<option disabled value="' + row.id + '">' + row.kode + ' - '  + row.nama +'</option>');
            })
            }
        });
        $.ajax({
            url: "<?=base_url('gejala');?>/cari_penyakit/"+val+"/"+val1+"/"+val2+"/"+val3+"/"+val4+"/"+val5,
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                if(row.id === "0" || row.id === val || row.id === val1 || row.id === val2 || row.id === val3 || row.id === val4 || row.id === val5){}else
                {
                    $('#List7').children('option[value="' + row.id + '"]').attr('disabled', false);
                }
                
            })
            }
        });
    }


    //Button Trigger
    $("body").on("click",".btn-simpan",function(){
        var val = $("#List1 option:selected").val();
        var val1 = $("#List2 option:selected").val();
        var val2 = $("#List3 option:selected").val();
        if($("#List3 option:selected").val())
        {
            val2 = $("#List3 option:selected").val();
        }else{
            val2 = 0;
        }
        var val3 = $("#List4 option:selected").val();
        if($("#List4 option:selected").val())
        {
            val3 = $("#List4 option:selected").val();
        }else{
            val3 = 0;
        }
        var val4 = $("#List5 option:selected").val();
        if($("#List5 option:selected").val())
        {
            val4 = $("#List5 option:selected").val();
        }else{
            val4 = 0;
        }
        var val5 = $("#List6 option:selected").val();
        if($("#List6 option:selected").val())
        {
            val5 = $("#List6 option:selected").val();
        }else{
            val5 = 0;
        }
        var val6 = $("#List7 option:selected").val();
        if($("#List7 option:selected").val())
        {
            val6 = $("#List7 option:selected").val();
        }else{
            val6 = 0;
        }

        $.ajax({
            url: "<?=base_url('gejala');?>/get_progress/"+val+"/"+val1+"/"+val2+"/"+val3+"/"+val4+"/"+val5+"/"+val6,
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                jQuery("#cetak").attr("href",'<?=base_url('gejala/print');?>/'+row.id_hasil);
                jQuery("#cetak").removeClass("disabled");
                var texing = 'Hasil Diagnosis Defisiensi Nutrisi adalah : Kekurangan '+row.nama+'\nKode Penyakit : '+row.kode+' ('+row.nilai+'%)\n\nSolusi : '+row.solusi+'\nFungsi: '+row.fungsi;
                $('#hasil').val(texing);
            })
            }
        });
        /*
        $.ajax({
            url: "<?=base_url('gejala');?>/to_hasil/"+val+"/"+val1+"/"+val2+"/"+val3+"/"+val4+"/"+val5+"/"+val6,
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
                jQuery("#cetak").attr("href",'<?=base_url('gejala/print');?>/'+dataResult);
            }
        });
        */
        Swal.fire(
            'Data Diproses!',
            '',
            'success'
        );
    });
</script>
<?= $this->endSection() ?>