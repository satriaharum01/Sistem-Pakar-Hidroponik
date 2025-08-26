<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />

  <title><?=$title?></title>
  <link href="<?php echo base_url('assets/vendor/fontawesome-free/css/all.min.css')?>" rel="stylesheet" type="text/css">
    
  <!-- slider stylesheet -->
  <link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.3/assets/owl.carousel.min.css" />

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/public/css/bootstrap.css');?>" />

  <!-- Custom styles for this template -->
  <link href="<?php echo base_url('assets/public/css/style.css');?>" rel="stylesheet" />
  <!-- SweetAlert 2 -->
  <script src="<?php echo base_url('assets/dist/sweetalert2/sweetalert2.all.min.js') ;?>"></script>
  <link rel="<?php echo base_url('assets/dist/sweetalert2/sweetalert2.min.css') ;?>">  
  <!-- responsive style -->
  <link href="<?php echo base_url('assets/public/css/responsive.css');?>" rel="stylesheet" />
  <!-- Custom styles for this page -->
  <link href="<?php echo base_url('assets/vendor/datatables/dataTables.bootstrap4.min.css');?>" rel="stylesheet">
   <style>
    a.disabled {
      pointer-events: none;
      cursor: default;
    }
   </style>
</head>

<body>
  <div class="hero_area">
    <!-- header section strats -->
    <header class="header_section">
      <div class="container-fluid">
        <nav class="navbar navbar-expand-lg custom_nav-container pt-3">
          <a class="navbar-brand" href="index.html">
            <img src="<?=base_url('assets/public/images/logo.png')?>" alt="" />
          </a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <div class="d-flex ml-auto flex-column flex-lg-row align-items-center">
              <ul class="navbar-nav  ">
                <li class="nav-item active">
                  <a class="nav-link" href="<?=base_url('home/')?>"> Home</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?=base_url('home/diagnosis')?>"> Diagnosis</a>
                </li>

                <!--
                <li class="nav-item">
                  <a class="nav-link" href="<?=base_url('home/penyakit')?>"> Diagnosis 2</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?=base_url('home/cek')?>"> Diagnosis 3</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="<?=base_url('home/cekandinvalid')?>"> Diagnosis 4</a>
                </li>
                 -->
                <li class="nav-item">
                  <a class="nav-link" href="<?=base_url('home/gejala')?>"> Gejala </a>
                </li>
                <li class="nav-item">
                  <?php if (session('logged_in') == FALSE)
                    {
                      echo '<a class="nav-link" href="'.base_url('login').'">Login</a>';
                    }
                    else{
                      echo '<a class="nav-link" href="'.base_url('dashboard').'">Dashboard</a>';
                    }
                  ?>
                </li>
              </ul>
            </div>
          </div>
        </nav>
      </div>
    </header>
    <!-- end header section -->
    <!-- hero section -->
    <section class="hero_section">
    </section>
  </div>
    <?= $this->renderSection('content') ?>


    
    <section class="container-fluid footer_section" style="margin-top:30%;">
         <p>
        &copy; <?=date('Y')?> All Rights Reserved By
        <a href="https://codeexpress/">Coding Express</a>
        </p>
    </section>
  <!-- footer section -->

  <script type="text/javascript" src="<?php echo base_url('assets/public/js/jquery-3.4.1.min.js');?>"></script>
  <script type="text/javascript" src="<?php echo base_url('assets/public/js/bootstrap.js');?>"></script>
  
  <!-- Page level plugins -->
  <script src="<?php echo base_url('assets/vendor/datatables/jquery.dataTables.min.js');?>"></script>
  <script src="<?php echo base_url('assets/vendor/datatables/dataTables.bootstrap4.min.js');?>"></script>
  <?= $this->renderSection('custom_script') ?>
</body>
</html>
