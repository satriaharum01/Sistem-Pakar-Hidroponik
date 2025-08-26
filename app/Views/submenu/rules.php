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
            <h6 class="m-0 font-weight-bold text-primary" style="padding: 12px 6px;">Data Rules</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="datawidth" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th style="text-align:center; vertical-align: middle;">No</th>
                            <th style="text-align:center; vertical-align: middle;">Kode</th>
                            <th style="text-align:center; vertical-align: middle;">Penyakit</th>
                            <th style="text-align:center; vertical-align: middle;">Gejala</th>
                            <th style="text-align:center; vertical-align: middle;" width="25%">Aksi</th>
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

<?= $this->include('theme/modal') ?>

<!-- /.container-fluid -->
<?= $this->endSection() ?>
<?= $this->section('custom_script') ?>
<script>
    $(function() {
        $.ajax({
            url: "<?= base_url('penyakit'); ?>/getAjax",
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function(dataResult) {
                console.log(dataResult);
                var resultData = dataResult.data;
                $.each(resultData, function(index, row) {
                    $('select[name=penyakit]').append('<option value="' + row.id + '">' + row.kode + ' - ' + row.nama + '</option>');
                })
            }
        });
        $.ajax({
            url: "<?= base_url('gejala'); ?>/getAjax",
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function(dataResult) {
                console.log(dataResult);
                var resultData = dataResult.data;
                $.each(resultData, function(index, row) {
                    $('select[name=gejala]').append('<option value="' + row.id + '">' + row.kode + ' - ' + row.nama + '</option>');
                })
            }
        });
        table = $('#data-detail').DataTable({
            processing: true,
            serverSide: true,
            order: [], //init datatable not ordering
            ajax: "<?php echo site_url('rules/get_gejala') ?>/1",
            columns: [{
                    data: null,
                    render: function(data, type, full, meta) {
                        return meta.row + 1;
                    },
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'kode'
                },
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        return '<button type="button" class="btn btn-success btn-edit-detailer" data-id="' + data + '"><i class="fa fa-edit"></i> Edit</button> \
                            <button type="button" class="btn btn-danger btn-hapus-detailer" data-id="' + data + '">\
                            <i class="fa fa-trash"></i> Hapus</button>'
                    }
                },
            ],
            order: [
                [0, "asc"]
            ]
        });

        table1 = $('#datawidth').DataTable({
            processing: true,
            serverSide: true,
            info: false,
            searching: false,
            paging: false,
            order: [], //init datatable not ordering
            ajax: "<?php echo site_url('rules/getAjax') ?>",
            columns: [{
                    data: null,
                    render: function(data, type, full, meta) {
                        return meta.row + 1;
                    },
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'kode'
                },
                {
                    data: 'penyakit'
                },
                {
                    data: 'gejala'
                },
                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        return '<button type="button" class="btn btn-success btn-edit" data-id="' + data + '"><i class="fa fa-edit"></i> Edit</button> \
                            <a class="btn btn-danger btn-hapus" data-id="' + data + '" data-handler="rules" href="<?= base_url('rules/delete_all') ?>/' + data + '">\
                            <i class="fa fa-trash"></i> Hapus</a> \
					        <form id="delete-form-' + data + '-rules" action="<?= base_url('rules/delete_all') ?>/' + data + '" \
                            method="GET" style="display: none;"> \
                            </form>'
                    }
                },
            ],
            order: [
                [0, "asc"]
            ]
        });
    });

    //Button Trigger
    $("body").on("click", ".btn-add", function() {
        $("#listed").hide();
        $("#nonlisted").show();
        kosongkan();
        jQuery("#compose-form").attr("action", '<?= base_url('rules'); ?>/save');
        jQuery("#compose .modal-title").html("Tambah Data <?= $title; ?>");
        jQuery("#compose").modal("toggle");

    });
    $("body").on("click", ".btn-detailer", function() {
        jQuery("#compose").modal("hide");
        jQuery("#detailer").modal("toggle");
        var id = jQuery("select[name=penyakit]").val();
        table.ajax.url('<?php echo site_url('rules/get_gejala') ?>/' + id).load()
    });
    $("body").on("click", ".btn-edit-detailer", function() {
        jQuery("#detailer").modal("hide");
        jQuery("#detailer-editor").modal("toggle");
        var id = jQuery(this).attr("data-id");
        $.ajax({
            url: "<?= base_url('rules'); ?>/getjson/" + id,
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function(dataResult) {
                console.log(dataResult);
                var resultData = dataResult.data;
                $.each(resultData, function(index, row) {
                    jQuery("#id_rule").val(row.id);
                    jQuery("#newgejala").val(row.gejala);
                })
            }
        });
    });
    $("body").on("click", ".btn-hapus-detailer", function() {
        event.preventDefault()
        var id = jQuery(this).attr("data-id");
        Swal.fire({
            title: 'Hapus Data ?',
            text: "Data yang dihapus tidak dapat dikembalikan !",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes',
            cancelButtonText: 'Tidak'
        }).then((result) => {
            if (result.value) {
                Swal.fire(
                    'Data Dihapus!',
                    '',
                    'success'
                );
                $.ajax({
                    url: "<?= base_url('rules'); ?>/delete_only/" + id,
                    type: "GET",
                    cache: false,
                    dataType: 'json',
                    success: function(dataResult) {
                        console.log(dataResult);
                        id = jQuery("select[name=penyakit]").val();
                        table.ajax.url('<?php echo site_url('rules/get_gejala') ?>/' + id).load();
                        table1.ajax.url('<?php echo site_url('rules/getAjax') ?>').load();
                    }
                });
            }
        });
    });
    $("body").on("click", ".btn-edit", function() {
        var id = jQuery(this).attr("data-id");
        $("#listed").show();
        $("#nonlisted").hide();
        $.ajax({
            url: "<?= base_url('rules'); ?>/getjson/" + id,
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function(dataResult) {
                console.log(dataResult);
                var resultData = dataResult.data;
                $.each(resultData, function(index, row) {
                    jQuery("input[name=kode]").val(row.kode);
                    jQuery("select[name=penyakit]").val(row.penyakit);
                    /*
                        alert(row.nama);
                        alert(row.alamat);
                        alert(row.kategori);
                    */
                })
            }
        });
        jQuery("#compose-form").attr("action", '<?= base_url('pelanggan'); ?>/update/' + id);
        jQuery("#compose .modal-title").html("Update Data <?= $title ?>");
        jQuery("#compose").modal("toggle");
    });

    $("body").on("click", ".btn-simpan", function() {
        Swal.fire(
            'Data Disimpan!',
            '',
            'success'
        )
    });
    $("body").on("click", ".btn-simpan-detailer", function() {
        var id = jQuery("#id_rule").val();
        var gejala = jQuery("#newgejala").val();
        $.ajax({
            url: "<?= base_url('rules'); ?>/save_only/" + id + "/" + gejala,
            type: "GET",
            cache: false,
            dataType: 'json',
            success: function(dataResult) {
                console.log(dataResult);
                Swal.fire(
                    'Data Disimpan!',
                    '',
                    'success'
                )
                var id = jQuery("select[name=penyakit]").val();
                table.ajax.url('<?php echo site_url('rules/get_gejala') ?>/' + id).load()
                table1.ajax.url('<?php echo site_url('rules/getAjax') ?>').load();
            }
        });

    });

    function kosongkan() {
        jQuery("select[name=penyakit]").val("0");
        jQuery("input[name=kode]").val("");
        jQuery("select[name=gejala]").val("0");
    }
</script>
<?= $this->endSection() ?>