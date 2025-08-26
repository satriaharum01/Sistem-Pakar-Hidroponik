<?= $this->extend('theme/header'); ?>
<?= $this->section('content') ?>

<!-- Begin Page Content -->
<div class="container-fluid">


<!-- Page Heading
<h1 class="h3 mb-2 text-gray-800">Tables</h1>
<p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
    For more information about DataTables, please visit the <a target="_blank"
        href="https://datatables.net">official DataTables documentation</a>.</p>
 -->
<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
    <button type="button" class="btn btn-primary btn-add" style="float: right;" data-toggle="modal" data-target="#compose"><i class="fa fa-plus"></i> Tambah Data 
        </button>
        <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Data Gejala</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="datawidth" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="text-align:center; vertical-align: middle;">No</th>
                        <th style="text-align:center; vertical-align: middle;">Kode</th>
                        <th style="text-align:center; vertical-align: middle;">Nama</th>
                        <th style="text-align:center; vertical-align: middle;">Nilai</th>
                        <th style="text-align:center; vertical-align: middle;">Aksi</th>
                    </tr>
                </thead>
                <tbody style="text-align:center; vertical-align: middle;">
                    
                </tbody>
            </table>
        </div>
    </div>
</div>

</div>
<!-- ============ MODAL DATA =============== -->
<?= $this->include('theme/modal')?>

<!-- /.container-fluid -->
<?= $this->endSection() ?>
<?= $this->section('custom_script') ?>
<script>
    $(function() {
        $('#datawidth').DataTable({ 
            processing: true,
            serverSide: true,
            order: [], //init datatable not ordering
            ajax: "<?php echo site_url('gejala/getAjax')?>",
            columns: [
                        {data: null,
                            render: function (data, type, full, meta) {
                                return  meta.row + 1;
                        },orderable: false, searchable: false},
                        {data: 'kode'},
                        {data: 'nama'},
                        {data: 'nilai'},
                        { data: 'id', orderable: false, searchable: false, 
                         render : function(data,type,row){
                            return '<button type="button" class="btn btn-success btn-edit" data-id="'+data+'"><i class="fa fa-edit"></i> Edit</button> \
                            <a class="btn btn-danger btn-hapus" data-id="'+data+'" data-handler="gejala" href="<?=base_url('pelanggan/delete')?>/'+data+'">\
                            <i class="fa fa-trash"></i> Hapus</a> \
					        <form id="delete-form-'+data+'-gejala" action="<?=base_url('gejala/delete')?>/'+data+'" \
                            method="GET" style="display: none;"> \
                            </form>'
                            }
                        },
                    ],
            order: [[ 0, "asc" ]]
        });
    });

    //Button Trigger
    $("body").on("click",".btn-add",function(){
                kosongkan();
                jQuery("#compose-form").attr("action",'<?=base_url('gejala');?>/save');
                jQuery("#compose .modal-title").html("Tambah Data <?=$title;?>");
                jQuery("#compose").modal("toggle");
                    
        });

        $("body").on("click",".btn-edit",function(){
            var id = jQuery(this).attr("data-id");
                    
            $.ajax({
                    url: "<?=base_url('gejala');?>/json_update/"+id,
                    type: "GET",
                    cache: false,
                    dataType: 'json',
                    success: function (dataResult) { 
                        console.log(dataResult);
                        var resultData = dataResult.data;
                        $.each(resultData,function(index,row){
                            jQuery("input[name=nama]").val(row.nama);
                            jQuery("input[name=kode]").val(row.kode);
                            jQuery("input[name=nilai]").val(row.nilai);
                            /*
                                alert(row.nama);
                                alert(row.alamat);
                                alert(row.kategori);
                            */
                        })
                    }
                });
                jQuery("#compose-form").attr("action",'<?=base_url('gejala');?>/update/'+id);
                jQuery("#compose .modal-title").html("Update Data <?=$title?>");
                jQuery("#compose").modal("toggle");
        });
        
        $("body").on("click",".btn-simpan",function(){
                Swal.fire(
                    'Data Disimpan!',
                    '',
                    'success'
                    )
        });

        function kosongkan()
        {
            jQuery("input[name=nama]").val("");
            jQuery("input[name=kode]").val("");
            jQuery("input[name=nilai]").val("0");
        }
</script>
<?= $this->endSection() ?>