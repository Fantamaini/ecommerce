<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
// Code for User login
if(isset($_POST['login']))
{
  $email=$_POST['email'];
  $password=md5($_POST['password']);
  $query=mysqli_query($con,"SELECT * FROM users WHERE email='$email' and password='$password'");
  $num=mysqli_fetch_array($query);
  if($num>0)
  {

    $_SESSION['login']=$num['email'];
    $_SESSION['id']=$num['id'];
    $_SESSION['contact']=$num['contactno'];
    $_SESSION['username']=$num['name'];

    echo "<script type='text/javascript'> document.location ='user-profile.php'; </script>";
  }
  else
  {
    echo "<script>alert('failed wrong credentials!');</script>";
  }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">

  <title>Gamepad</title>
  <meta name="keywords" content="apparel, catalog, clean, ecommerce, ecommerce HTML, electronics, fashion, html eCommerce, html store, minimal, multipurpose, multipurpose ecommerce, online store, responsive ecommerce template, shops" />
  <meta name="description" content="Best ecommerce html template for single and multi vendor store.">
  <meta name="author" content="">

  <!-- site Favicon -->
  <link rel="icon" href="assets/images/favicon/favicon.png" sizes="32x32" />
  <link rel="apple-touch-icon" href="assets/images/favicon/favicon-10.png" />
  <meta name="msapplication-TileImage" content="assets/images/favicon/favicon-10.png" />

  <!-- css Icon Font -->
  <link rel="stylesheet" href="assets/css/vendor/ecicons.min.css" />

  <!-- css All Plugins Files -->
  <link rel="stylesheet" href="assets/css/plugins/animate.css" />
  <link rel="stylesheet" href="assets/css/plugins/swiper-bundle.min.css" />
  <link rel="stylesheet" href="assets/css/plugins/jquery-ui.min.css" />
  <link rel="stylesheet" href="assets/css/plugins/countdownTimer.css" />
  <link rel="stylesheet" href="assets/css/plugins/slick.min.css" />
  <link rel="stylesheet" href="assets/css/plugins/bootstrap.css" />

  <!-- Main Style -->
  <link rel="stylesheet" href="assets/css/demo.css" />
  <!-- <script src='https://www.google.com/recaptcha/api.js'></script> --> 

</head>
<body>
  <div id="ec-overlay"><span class="loader_img"></span></div>
  <!-- Header start  -->
  <?php @include("includes/header.php");?>
  <!-- Header End  -->

  <!-- Ekka Cart Start -->
  <?php @include("includes/shoppingcart.php");?>
  <!-- Ekka Cart End -->


  <!-- Ec breadcrumb start -->
  <div class="sticky-header-next-sec  ec-breadcrumb section-space-mb">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="row ec_breadcrumb_inner">
            <div class="col-md-6 col-sm-12">
              <h2 class="ec-breadcrumb-title">Se connecter</h2>
            </div>
            <div class="col-md-6 col-sm-12">
              <!-- ec-breadcrumb-list start -->
              <ul class="ec-breadcrumb-list">
                <li class="ec-breadcrumb-item"><a href="index.php">Maison</a></li>
                <li class="ec-breadcrumb-item active">Se connecter</li>
              </ul>
              <!-- ec-breadcrumb-list end -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Ec breadcrumb end -->

  <!-- Ec login page -->
  <section class="ec-page-content section-space-p">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center">
          <div class="section-title">
          <h2 class="ec-bg-title">Se connecter</h2>
<h2 class="ec-title">Se connecter</h2>
<p class="sub-title mb-3">Le meilleur endroit pour acheter et vendre des produits numériques</p>

          </div>
        </div>
        <div class="ec-login-wrapper">
          <div class="ec-login-container">
            <div class="ec-login-form">
              <form action="#" method="post">
                <span class="ec-login-wrap">
  <label>Adresse e-mail*</label>
  <input type="text" name="email" placeholder="Entrez votre adresse e-mail..." required />
</span>
<span class="ec-login-wrap">
  <label>Mot de passe*</label>
  <input type="password" name="password" placeholder="Entrez votre mot de passe" required />
</span>
<span class="ec-login-wrap ec-login-fp">
  <label><a href="forgot_password.php">Mot de passe oublié ?</a></label>
</span>
<span class="ec-login-wrap ec-login-btn">
  <button class="btn btn-primary" name="login" type="submit">Se connecter</button>
</span>

                </span>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Footer Start -->
  <?php @include("includes/footer.php");?>
  <!-- Footer Area End -->


  <!-- successfully toast Start -->
 <div id="addtocart_toast" class="addtocart_toast">
  <div class="desc">Vous avez ajouté au panier avec succès</div>
</div>
<div id="wishlist_toast" class="wishlist_toast">
  <div class="desc">Vous avez ajouté à la liste de souhaits avec succès</div>
</div>

  </div>
  <!--successfully toast end -->

  <!-- Theme Custom Cursors -->
  <!-- <div class="ec-cursor"></div> -->
  <!--   <div class="ec-cursor-2"></div> -->

  <!-- Vendor JS -->
  <script src="assets/js/vendor/jquery-3.5.1.min.js"></script>
  <script src="assets/js/vendor/jquery.notify.min.js"></script>
  <script src="assets/js/vendor/jquery.bundle.notify.min.js"></script>
  <script src="assets/js/vendor/popper.min.js"></script>
  <script src="assets/js/vendor/bootstrap.min.js"></script>
  <script src="assets/js/vendor/jquery-migrate-3.3.0.min.js"></script>
  <script src="assets/js/vendor/modernizr-3.11.2.min.js"></script>

  <!--Plugins JS-->
  <script src="assets/js/plugins/swiper-bundle.min.js"></script>
  <script src="assets/js/plugins/countdownTimer.min.js"></script>
  <script src="assets/js/plugins/scrollup.js"></script>
  <script src="assets/js/plugins/jquery.zoom.min.js"></script>
  <script src="assets/js/plugins/slick.min.js"></script>
  <script src="assets/js/plugins/infiniteslidev2.js"></script>
  <script src="assets/js/plugins/fb-chat.js"></script>

  <!-- Main Js -->
  <script src="assets/js/vendor/index.js"></script>
  <script src="assets/js/demo.js"></script>
  <script src="assets/js/main.js"></script>


</body>
</html>