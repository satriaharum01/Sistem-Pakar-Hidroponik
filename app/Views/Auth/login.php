<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo base_url('assets/login/fonts/icomoon/style.css');?>">

    <link rel="stylesheet" href="<?php echo base_url('assets/login/css/owl.carousel.min.css');?>">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo base_url('assets/login/css/bootstrap.min.css');?>">
    
    <!-- Style -->
    <link rel="stylesheet" href="<?php echo base_url('assets/login/css/style.css');?>">
    <title>Login #2</title>
    <style>
      label{
        margin-bottom: 0px;
      }
    </style>
  </head>
  <body>
  <?php if(isset($validation)):?>
      <div class="alert alert-danger" style="position: fixed;width: 100%; top: 0;z-index: 999;"><?= $validation->listErrors() ?></div>
  <?php endif;?>
  <?php if(session()->getFlashdata('msg')):?>
      <div class="alert alert-danger" style="position: fixed;width: 100%; top: 0;z-index: 999;"><?= session()->getFlashdata('msg') ?></div>
  <?php endif;?>
<div class="container" id="container">
	<div class="form-container sign-up-container">
  <div class="container" style="height:100%;">
          <div class="row align-items-center justify-content-center" style="height:100%;">
            <div class="col-md-9"><center>
                
                <form action="/register/save" method="post">
                    <h3>Sign Up</h3> </center>
                    
                    <div class="first">
                        <label for="InputForName1" >Name</label>
                        <input type="text" name="name" class="form-control" id="InputForName1" value="<?= set_value('name') ?>">
                    </div>
                    <div class="">
                        <label for="InputForEmail1" >Email address</label>
                        <input type="email" name="email" class="form-control" id="InputForEmail1" value="<?= set_value('email') ?>">
                    </div>
                    <div class="">
                        <label for="InputForPassword1">Password</label>
                        <input type="password" name="password" class="form-control" id="InputForPassword1">
                    </div>
                    <div class="form-group last mb-3">
                        <label for="InputForConfPassword1">Confirm Password</label>
                        <input type="password" name="confpassword" class="form-control" id="InputForConfPassword1">
                    </div>
                    <button type="submit" class="btn btn-new btn-primary">Register</button>
                </form>
                      <center>
                      <span id="signIn">Already Sign Up ? <a href="#"> Sign In</a></span></center></p>
            </div>
          </div>
        </div>   
	</div>
	<div class="form-container sign-in-container">
        <div class="container" style="height:100%;">
          <div class="row align-items-center justify-content-center" style="height:100%;">
            <div class="col-md-9"><center>
                      <form action="<?php echo base_url('login/auth');?>" method="post">
                          <h3>Sign In</h3></center>
                              
                          <div class="form-group first">
                            <label for="InputForEmail">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="your-email@gmail.com" id="InputForEmail" value="<?= set_value('email') ?>">
                          </div>
                          <div class="form-group last mb-3">
                            <label for="InputForPassword">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Your Password" id="InputForPassword">
                          </div>
                          <div class="d-flex mb-5 align-items-center">
                            <label class="control control--checkbox mb-0"><span class="caption">Remember me</span>
                              <input type="checkbox" checked="checked"/>
                              <div class="control__indicator"></div>
                            </label>
                            <span class="ml-auto"><a href="#" class="forgot-pass">Forgot Password</a></span> 
                          </div>

                          <input type="submit" value="Log In" class="btn btn-block btn-new btn-primary">
                      </form>
                      <center>
                      <span id="signUp"><a href="#">Create an account</a></span></center></p>
            </div>
          </div>
        </div>   
	</div>
	<div class="overlay-container">
		<div class="overlay">
			<div class="overlay-panel overlay-left">
      </div>
      <div style="width:100%; height:100%;">
        <div class="overlay-panel overlay-right">
          
          <img src="<?=base_url('assets/login/images/bg2.jpg')?>"> 
        </div>
      </div>
		</div>
	</div>
</div>
  <!--
  <div class="d-lg-flex half">

        <div class="container" style="height:100%; right:100%">
          <div class="row align-items-center justify-content-center">
            <div class="col-md-9"><center>
                      <form action="<?php echo base_url('login/auth');?>" method="post">
                          <h3>Login to <br><strong>PT BOY SISTEM</strong></h3></center>
                              <?php if(session()->getFlashdata('msg')):?>
                                  <div class="alert alert-danger"><?= session()->getFlashdata('msg') ?></div>
                              <?php endif;?>
                          <div class="form-group first">
                            <label for="InputForEmail">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="your-email@gmail.com" id="InputForEmail" value="<?= set_value('email') ?>">
                          </div>
                          <div class="form-group last mb-3">
                            <label for="InputForPassword">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Your Password" id="InputForPassword">
                          </div>
                          <div class="d-flex mb-5 align-items-center">
                            <label class="control control--checkbox mb-0"><span class="caption">Remember me</span>
                              <input type="checkbox" checked="checked"/>
                              <div class="control__indicator"></div>
                            </label>
                            <span class="ml-auto"><a href="#" class="forgot-pass">Forgot Password</a></span> 
                          </div>

                          <input type="submit" value="Log In" class="btn btn-block btn-primary">
                          <p class="message">Not registered? <a href="#">Create an account</a></p>
                      </form>
            </div>
          </div>
        </div>   
  </div>
                              -->

    <script src="<?php echo base_url('assets/login/js/jquery-3.3.1.min.js');?>"></script>
    <script src="<?php echo base_url('assets/login/js/popper.min.js');?>"></script>
    <script src="<?php echo base_url('assets/login/js/bootstrap.min.js');?>"></script>
    <script src="<?php echo base_url('assets/login/js/main.js');?>"></script>
    <script>
      const signUpButton = document.getElementById('signUp');
      const signInButton = document.getElementById('signIn');
      const container = document.getElementById('container');

      signInButton.addEventListener('click', () => {
        container.classList.remove("right-panel-active");
      });
      signUpButton.addEventListener('click', () => {
        container.classList.add("right-panel-active");
      });
      $(function () {
        $(".alert").fadeOut(3000);
        var url      = window.location.pathname;
        if(url == "/register/save"){
          container.classList.add("right-panel-active");
          // alert(url);
        }
      });
    </script>
  </body>
</html>
