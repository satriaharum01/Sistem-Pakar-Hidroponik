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
                    <div class="form-group">
                        <label>Gejala 3</label>
                        <select id="List3" class="form-control" onchange="filter3()">
                            
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Gejala 4</label>
                        <select id="List4" class="form-control">
                            
                        </select>
                    </div>
                    <button type="reset" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-times"></i> Tutup</button>
                    <button type="button" class="btn btn-primary btn-simpan">Proses</button>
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
        $('#List2').prop('disabled', true);
        $('#List3').prop('disabled', true);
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
        $('#List3').prop('disabled', true);
        $('#List3').children().remove().end();
        $('#List2').prop('disabled', false);
        $('#List2').children().remove().end();
        $('#List2').append('<option value="0" disabled selected>---- Pilih Gejala -----</option>');
        var val = $("#List1 option:selected").val();
        $.ajax({
            url: "<?=base_url('gejala');?>/get_diagnosis_lv1/"+val,
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                $('#List2').append('<option value="' + row.id + '">' + row.kode + ' - '  + row.nama +'</option>');
            })
            }
        });
    }

    function filter2()
    {
        $('#List3').prop('disabled', false);
        $('.btn-simpan').prop('disabled', false);
        $('#List3').children().remove().end();
        $('#List3').append('<option value="0" disabled selected>---- Pilih Gejala -----</option>');
        var val = $("#List1 option:selected").val();
        var val1 = $("#List2 option:selected").val();
        $.ajax({
            url: "<?=base_url('gejala');?>/get_diagnosis_lv2/"+val+"/"+val1,
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                $('#List3').append('<option value="' + row.id + '">' + row.kode + ' - '  + row.nama +'</option>');
            })
            }
        });
    }

    function filter3()
    {
        $('#List4').prop('disabled', false);
        $('.btn-simpan').prop('disabled', false);
        $('#List4').children().remove().end();
        $('#List4').append('<option value="0" disabled selected>---- Pilih Gejala -----</option>');
        var val = $("#List1 option:selected").val();
        var val1 = $("#List2 option:selected").val();
        var val2 = $("#List3 option:selected").val();
        $.ajax({
            url: "<?=base_url('gejala');?>/get_diagnosis_lv3/"+val+"/"+val1+"/"+val2,
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                $('#List4').append('<option value="' + row.id + '">' + row.kode + ' - '  + row.nama +'</option>');
            })
            }
        });
    }
    //Button Trigger
    $("body").on("click",".btn-simpan",function(){
        var val = $("#List1 option:selected").val();
        var val1 = $("#List2 option:selected").val();
        var val2 = $("#List3 option:selected").val();
    
        $.ajax({
            url: "<?=base_url('gejala');?>/hasil/"+val+"/"+val1+"/"+val2,
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function (dataResult) { 
            console.log(dataResult);
            var resultData = dataResult.data;
            $.each(resultData,function(index,row){
                var texing = 'Hasil Diagnosis Defisiensi Nutrisi adalah : Kekurangan '+row.nama+'( kemungkinan '+row.nilai+' )\nKode Penyakit : '+row.kode+'\n\nSolusi : '+row.solusi+'\nFungsi: '+row.fungsi;
                $('#hasil').val(texing);
            })
            }
        });
        Swal.fire(
            'Data Diproses!',
            '',
            'success'
        );
    });
</script>
<?= $this->endSection() ?>