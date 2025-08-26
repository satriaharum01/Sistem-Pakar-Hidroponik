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
  <section class="invalid about_section layout_padding" style="margin-top:15%;">
      <div class="container">
        <div class="detail" >
          <h1 style="text-align:center;color:white;">
            Selamat Datang <br>
            di <br> Sistem Pakar Identifikasi Kekurangan Nutrisi Tanaman Hidroponik dengan Logika Dempster-Shafer
          </h1>
      </div>
  </section>

<?= $this->endSection() ?>
