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
                Daftar Gejala Penyakit Hidroponik
        </h1>
        <div class="container">
        
            <div class="table-responsive">
            <table class="table table-bordered" id="datawidth" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="text-align:center; vertical-align: middle;">No</th>
                        <th style="text-align:center; vertical-align: middle;">Nama</th>
                        <th style="text-align:center; vertical-align: middle;">Keterangan</th>
                    </tr>
                </thead>
                <tbody style="text-align:center; vertical-align: middle;">
                    
                </tbody>
            </table>
            </div>
        </div>
    </div>
</section>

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

                    ],
            order: [[ 0, "asc" ]]
        });
    });

    //Button Trigger
</script>
<?= $this->endSection() ?>