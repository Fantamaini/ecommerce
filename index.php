
<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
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
  <meta name="meriem" content="ECE">

  <!-- site Favicon -->
  <link rel="icon" href="assets/images/favicon/favicon.png" sizes="32x32" />
  <link rel="apple-touch-icon" href="assets/images/favicon/favicon-10.png" />
  <meta name="msapplication-TileImage" content="assets/images/favicon/favicon.png" />

  <!-- css Icon Font -->
  <link rel="stylesheet" href="assets/css/vendor/ecicons.min.css" />

  <!-- css All Plugins Files -->
  <link rel="stylesheet" href="assets/css/plugins/animate.css" />
  <link rel="stylesheet" href="assets/css/plugins/swiper-bundle.min.css" />
  <link rel="stylesheet" href="assets/css/plugins/jquery-ui.min.css" />
  <link rel="stylesheet" href="assets/css/plugins/countdownTimer.css" />
  <link rel="stylesheet" href="assets/css/plugins/slick.min.css" />
  <link rel="stylesheet" href="assets/css/plugins/bootstrap.css" />





  <link rel="stylesheet" href="assets/css/video-section.css">
  <!-- Main Style -->
  <link rel="stylesheet" href="assets/css/demo.css" />
  <!-- <script src='https://www.google.com/recaptcha/api.js'></script> --> 
  <!-- Toastr -->
  <link rel="stylesheet" href="assets/toastr/toastr.min.css">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="assets/sweetalert2/sweetalert2.css">
  <script src="assets/sweetalert2/sweetalert2.min.js"></script>
  <!-- Toastr -->
  <script src="assets/toastr/toastr.min.js"></script>

</head>
<body>
  <div id="ec-overlay"><span class="loader_img"></span></div>
  <?php
  $pid=intval($_GET['pid']);
  if(isset($_GET['pid']) && $_GET['action']=="wishlist" ){
    if(strlen($_SESSION['login'])==0)
    {   
      header('location:login.php');
    }
    else
    {
      $query=mysqli_query($con,"insert into wishlist(userId,productId) values('".$_SESSION['id']."','$pid')");
      if($query)
      {
        ?>
        <script >
          swal.fire({
          'title': 'Merci',
'text': 'Ajout effectué avec succès',
'icon': 'success',
'type': 'success'

          }).then( () => {
            location.href = 'wishlist.php'
          })
        </script>
        <?php
      }
      else{
        echo "<script>alert('Something went wrong');</script>";
      }
    }
  }
  ?>
  <!-- Header start  -->
  <?php @include("includes/header.php");?>
  <!-- Header End  -->

  <!-- Ekka Cart Start -->
  <?php @include("includes/shoppingcart.php");?>
  <!-- Ekka Cart End -->

  <!-- Main Slider Start -->
  <div class="ec-main-slider section section-space-mb">
    <div class="ec-slider">
      <div class="ec-slide-item d-flex slide-1">
        <img src="assets/images/Manette_gaming/Blanc.png" class="main_banner_arrow_img" alt="" />
        <div class="container align-self-center">
          <div class="row">
            <div class="col-xl-6 col-lg-7 col-md-7 col-sm-7 align-self-center">
              <div class="ec-slide-content slider-animation">
                <h2 class="ec-slide-stitle">PlayStation 5</h2>
                <h1 class="ec-slide-title">La Référence du Jeu Vidéo Nouvelle Génération</h1>
                
                <span class="ec-slide-disc">Départ <span>£500</span></span>
                <a href="product.php?pid=60" class="btn btn-lg btn-secondary">Achetez maintenant</a>
              </div>
            </div>
          </div>
          </div>
      </div>
      <div class="ec-slide-item d-flex slide-2">
        <img src="assets/images/Manette_gaming/Blanc.png" class="main_banner_arrow_img" alt="" />
        <div class="container align-self-center">
          <div class="row">
  <div class="col-xl-6 col-lg-7 col-md-7 col-sm-7 align-self-center">
    <div class="ec-slide-content slider-animation">
    <h2 class="ec-slide-stitle"> Manette DualSense</h2>
            <h1 class="ec-slide-title">Ressentez Chaque Instant.</h1>
                <p>Avec ses retours haptiques révolutionnaires et ses gâchettes adaptatives, la manette PS5 DualSense vous connecte directement à l’action.</p>
                <span class="ec-slide-disc">Départ <span>£100</span></span>
                <a href="product.php?pid=64" class="btn btn-lg btn-secondary">Achetez maintenant</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="ec-slide-item d-flex slide-3">
        <img src="assets/images/Manette_gaming/Blanc.png" class="main_banner_arrow_img" alt="" />
        <div class="container align-self-center">
          <div class="row">
           <div class="col-xl-6 col-lg-7 col-md-7 col-sm-7 align-self-center">
  <div class="ec-slide-content slider-animation">
    <h2 class="ec-slide-stitle">PC Gaming</h2>
    <h1 class="ec-slide-title">Une Puissance Conçue pour Dominer le Jeu</h1>
    <p>Jouez aux titres les plus exigeants avec des graphismes ultra-fluides et des performances de haut niveau !</p>
    <span class="ec-slide-disc">Départ <span>£1200</span></span>
    <a href="product.php?pid=81" class="btn btn-lg btn-secondary">Achetez maintenant</a>
  </div>
</div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Main Slider End -->
















  <!-- About Start -->
  <section class="section ec-about-sec section-space-p">
    <div class="container">
      <div class="row">
        <div class="section-title d-none">
          <h2 class="ec-title">À propos</h2>
        </div>
        <div class="col-lg-6">
          <div class="ec-about">
            <img src="assets/images/about/img12.png" alt="about-image">
          </div>
        </div>
       <div class="col-lg-6">
  <div class="ec-about-detail">
    <h4>Dell G15 5530 – PC Portable Gamer, avec 1TB de stockage.</h4>
    <h5>Parfait pour les gamers exigeants : puissance, design et performance réunis dans un seul laptop.</h5>
    <p>Le MSI Gaming est conçu pour offrir une expérience de jeu fluide et immersive, grâce à ses composants de haute qualité et son système de refroidissement efficace.</p>
    <p>Avec un processeur puissant, une carte graphique dédiée et 1 To de stockage, il est prêt à affronter les jeux les plus gourmands.</p>
    <a class="btn btn-lg btn-primary" href="product.php?pid=110">Acheter Maintenant</a>
  </div>
</div>

        </div>
      </div>
    </div>
  </section>
  <!-- About End -->

  <!--  category Section Start -->
  <section class="section ec-category-section section-space-p">
    <div class="container">
      <div class="row">
        <div class="col-md-12 section-title-block">
          <div class="section-title">
            <h2 class="ec-title">Parcourir par catégories</h2>
<p class="sub-title">Découvrez nos produits vedettes.</p>

          </div>
        
        </div>
      </div>
      <div class="row">
        <div class="ec_cat_slider">
          <div class="ec_cat_content">
            <div class="ec_cat_inner">
              <div class="ec-cat-image">
                <img src="assets/images/Manette_gaming/pc6.png" alt="" />
              </div>
              <div class="ec-cat-desc">
                <span class="ec-section-btn"><a href="product-category.php?productid=4" class="btn-primary">Laptops Gaming</a></span>
              </div>
            </div>
          </div>
          <div class="ec_cat_content">
            <div class="ec_cat_inner">
              <div class="ec-cat-image">
                <img src="assets/images/Manette_gaming/bleu.png" alt="" />
              </div>
              <div class="ec-cat-desc">
                <span class="ec-section-btn"><a href="product-category.php?productid=1" class="btn-primary">Manette</a></span>
              </div>
            </div>
          </div>
          <div class="ec_cat_content">
            <div class="ec_cat_inner">
              <div class="ec-cat-image">
                <img src="assets/images/Manette_gaming/play13.jpg" alt="" />
              </div>
              <div class="ec-cat-desc">
                <span class="ec-section-btn"><a href="product-category.php?productid=2" class="btn-primary">Playstation</a></span>
              </div>
            </div>
          </div>
          <div class="ec_cat_content">
         
          <div class="ec_cat_content">
            <div class="ec_cat_inner">
              <div class="ec-cat-image">
                <img src="assets/images/Manette_gaming/pcgaming14.png" alt="" />
              </div>
              <div class="ec-cat-desc">
                <span class="ec-section-btn"><a href="product-category.php?productid=1" class="btn-primary">Pc Gaming</a></span>
              </div>
            </div>
          </div>
          
        </div>
      </div>
    </div>
  </section>
  <!--category Section End -->
<section class="VideoSection">
    <video autoplay loop muted playsinline src="assets/images/picture/hero-1.mp4"></video>
    
    <div class="content">
        <h1>Manette Dragon</h1>
        <a href="Gamepad/index.html" class="btn">Explorer</a> 
    </div>
</section>

  <!-- ec Banner Section Start -->
  <section class="ec-banner section section-space-p">
    <div class="container">
      <h2 class="d-none">Banner</h2>
      <div class="ec-banners">
        <div class="ec-banner-left col-sm-6">
          <div class="ec-banner-block ec-banner-block-1 col-sm-12">
            <div class="banner-block">
              <img src="assets/images/picture/capture1.png" alt="" />
              <div class="banner-content">
                <div class="banner-text">
                  <span class="ec-banner-stitle"></span>
                  <span class="ec-banner-title"></span>
                  <p> <br></p>
                </div>
                <span class="ec-banner-btn"><a href="product.php?pid=70" class="btn-primary"></a></span>
              </div>
            </div> 
          </div>
        </div>
        <div class="ec-banner-right col-sm-6">
          <div class="ec-banner-block ec-banner-block-2 col-sm-12">
            <div class="banner-block">
              <img src="assets/images/picture/capture2.png" alt="" />
              <div class="banner-content">
                <div class="banner-text">
                  <span class="ec-banner-stitle"></span>
                  <span class="ec-banner-title"></span>
                </div>
                <span class="ec-banner-btn"><a href="product.php?pid=63" class="btn-primary"></a></span>
              </div>
            </div>
          </div>
          <div class="ec-banner-block ec-banner-block-3 col-sm-6">
            <div class="banner-block">
              <a href="product.php?pid=77">
                <img src="assets/images/picture/B5.jpg" alt="" />
                <div class="banner-content">
                  <div class="banner-text">
                    <span class="ec-banner-stitle"></span>
                    <span class="ec-banner-title"> &amp; </span>
                    <span class="ec-banner-desc"> <span></span></span>
                  </div>
                </div>
              </a>
            </div>
          </div>
          <div class="ec-banner-block ec-banner-block-4 col-sm-6">
            <div class="banner-block">
              <a href="product.php?pid=79">
                <img src="assets/images/banner/35.jpg" alt="" />
                <div class="banner-content">
                  <div class="banner-text">
                    <span class="ec-banner-stitle"></span>
                    <span class="ec-banner-title"> </span>
                  </div>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ec Banner Section End -->

  

  <!-- Product tab Area Start -->
  <section class="section ec-product-tab section-space-p">
    <div class="container">
      <div class="row">
        <div class="col-md-12 section-title-block">
          <div class="section-title">
            <h2 class="ec-title">Exclusive Products</h2>
            <p class="sub-title">Check out our exclusive products.</p>
          </div>
          <div class="section-btn">
            <ul class="ec-pro-tab-nav nav">
              <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab"
                href="#tab-pro-new-arrivals">New Arrivals</a>
              </li>
              <li class="nav-item"><a class="nav-link" data-bs-toggle="tab"
                href="#tab-pro-special-offer">Special Offer</a>
              </li>
              <li class="nav-item"><a class="nav-link" data-bs-toggle="tab"
                href="#tab-pro-best-sellers">Best Sellers</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col">
          <div class="tab-content">
            <!-- 1st Product tab start -->
            <div class="tab-pane fade show active" id="tab-pro-new-arrivals">
              <div class="row">
                <div class="ec-pro-tab-slider">
                  <?php
                  $ret=mysqli_query($con,"select * from tblproducts where Status='New' order by rand()");
                  while ($row=mysqli_fetch_array($ret)) 
                  {
                    $discount=$row['ProductDiscount'];
                    ?>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 ec-product-content">
                      <div class="ec-product-inner">
                        <div class="ec-pro-image-outer">
                          <div class="ec-pro-image">
                            <a href="product.php?pid=<?php echo htmlentities($row['id']);?>" class="image">
                              <img class="main-image"
                              src="admin/productimages/<?php echo htmlentities($row['ProductImage']);?>"
                              alt="Product" />
                              <img class="hover-image"
                              src="admin/productimages/<?php echo htmlentities($row['ProductImage2']);?>"
                              alt="Product" />
                            </a>
                            <?php
                            if (!empty($discount))
                            {
                              ?>
                              <span class="flags">
                                <span class="percentage">-<?php echo htmlentities($row['ProductDiscount']);?>%</span>
                              </span>
                              <?php 
                            }
                            ?>

                            <div class="ec-pro-actions">
                              <a href="addcart.php?page=product&action=add&id=<?php echo $row['id']; ?>">
                                <button title="Add To Cart" class=" add-to-cart">
                                  <img
                                  src="assets/images/icons/cart.svg"
                                  class="svg_img pro_svg" alt="" />
                                </button>
                              </a>
                              <a href="#" class="ec-btn-group compare"
                              title="Compare"><img
                              src="assets/images/icons/compare.svg"
                              class="svg_img pro_svg" alt="" /></a>
                              <a href="index.php?pid=<?php echo htmlentities($row['id'])?>&&action=wishlist" class="ec-btn-group " title="Wishlist"><img
                                src="assets/images/icons/pro_wishlist.svg"
                                class="svg_img pro_svg" alt="" />
                              </a>
                            </div>
                          </div>
                        </div>
                        <div class="ec-pro-content">
                          <h5 class="ec-pro-title"><a href="product.php?pid=<?php echo htmlentities($row['id']);?>"><?php echo htmlentities($row['ProductName']);?></a>
                          </h5>
                          <span class="ec-price">
                            <span class="old-price">$&nbsp;<?php echo htmlentities(number_format($row['PriceBefore'], 0, '.', ','));?></span>
                            <span class="new-price">$&nbsp;<?php echo htmlentities(number_format($row['ProductPrice'], 0, '.', ','));?></span>
                          </span>
                        </div>
                      </div>
                    </div>
                    <?php
                  }
                  ?>
                </div>
              </div>
            </div>
            <!-- ec 1st Product tab end -->
            <!-- ec 2nd Product tab start -->
            <div class="tab-pane fade" id="tab-pro-special-offer">
              <div class="row">
                <div class="ec-pro-tab-slider">
                  <?php
                  $ret=mysqli_query($con,"select * from tblproducts where Status='Special' order by rand()");
                  while ($row=mysqli_fetch_array($ret)) 
                  {
                    $discount=$row['ProductDiscount'];
                    ?>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 ec-product-content">
                      <div class="ec-product-inner">
                        <div class="ec-pro-image-outer">
                          <div class="ec-pro-image">
                            <a href="product.php?pid=<?php echo htmlentities($row['id']);?>" class="image">
                              <img class="main-image"
                              src="admin/productimages/<?php echo htmlentities($row['ProductImage']);?>"
                              alt="Product" />
                              <img class="hover-image"
                              src="admin/productimages/<?php echo htmlentities($row['ProductImage2']);?>"
                              alt="Product" />
                            </a>
                            <?php
                            if (!empty($discount))
                            {
                              ?>
                              <span class="flags">
                                <span class="percentage">-<?php echo htmlentities($row['ProductDiscount']);?>%</span>
                              </span>
                              <?php 
                            }
                            ?>

                            <div class="ec-pro-actions">
                              <a href="addcart.php?page=product&action=add&id=<?php echo $row['id']; ?>">
                                <button title="Add To Cart" class=" add-to-cart">
                                  <img
                                  src="assets/images/icons/cart.svg"
                                  class="svg_img pro_svg" alt="" />
                                </button>
                              </a>
                              <a href="#" class="ec-btn-group compare"
                              title="Compare"><img
                              src="assets/images/icons/compare.svg"
                              class="svg_img pro_svg" alt="" /></a>
                              <a href="index.php?pid=<?php echo htmlentities($row['id'])?>&&action=wishlist" class="ec-btn-group" title="Wishlist"><img
                                src="assets/images/icons/pro_wishlist.svg"
                                class="svg_img pro_svg" alt="" />
                              </a>
                            </div>
                          </div>
                        </div>
                        <div class="ec-pro-content">
                          <h5 class="ec-pro-title"><a href="product.php?pid=<?php echo htmlentities($row['id']);?>"><?php echo htmlentities($row['ProductName']);?></a>
                          </h5>
                          <span class="ec-price">
                            <span class="old-price">$&nbsp;<?php echo htmlentities(number_format($row['ProductPrice'], 0, '.', ','));?></span>
                            <span class="new-price">$&nbsp;<?php echo htmlentities(number_format($row['PriceBefore'], 0, '.', ','));?></span>
                          </span>
                        </div>
                      </div>
                    </div>
                    <?php
                  }
                  ?>
                </div>
              </div>
            </div>
            <!-- ec 2nd Product tab end -->
            <!-- ec 3rd Product tab start -->
            <div class="tab-pane fade" id="tab-pro-best-sellers">
              <div class="row">
                <div class="ec-pro-tab-slider">
                  <?php
                  $ret=mysqli_query($con,"select * from tblproducts where Status='Best' order by rand()");
                  while ($row=mysqli_fetch_array($ret)) 
                  {
                    $discount=$row['ProductDiscount'];
                    ?>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 ec-product-content">
                      <div class="ec-product-inner">
                        <div class="ec-pro-image-outer">
                          <div class="ec-pro-image">
                            <a href="product.php?pid=<?php echo htmlentities($row['id']);?>" class="image">
                              <img class="main-image"
                              src="admin/productimages/<?php echo htmlentities($row['ProductImage']);?>"
                              alt="Product" />
                              <img class="hover-image"
                              src="admin/productimages/<?php echo htmlentities($row['ProductImage2']);?>"
                              alt="Product" />
                            </a>
                            <?php
                            if (!empty($discount))
                            {
                              ?>
                              <span class="flags">
                                <span class="percentage">-<?php echo htmlentities($row['ProductDiscount']);?>%</span>
                              </span>
                              <?php 
                            }
                            ?>

                            <div class="ec-pro-actions">
                              <a href="addcart.php?page=product&action=add&id=<?php echo $row['id']; ?>">
                                <button title="Add To Cart" class=" add-to-cart">
                                  <img
                                  src="assets/images/icons/cart.svg"
                                  class="svg_img pro_svg" alt="" />
                                </button>
                              </a>
                              <a href="#" class="ec-btn-group compare"
                              title="Compare"><img
                              src="assets/images/icons/compare.svg"
                              class="svg_img pro_svg" alt="" /></a>
                              <a  href="index.php?pid=<?php echo htmlentities($row['id'])?>&&action=wishlist" class="ec-btn-group " title="Wishlist"><img
                                src="assets/images/icons/pro_wishlist.svg"
                                class="svg_img pro_svg" alt="" />
                              </a>
                            </div>
                          </div>
                        </div>
                        <div class="ec-pro-content">
                          <h5 class="ec-pro-title"><a href="product.php?pid=<?php echo htmlentities($row['id']);?>"><?php echo htmlentities($row['ProductName']);?></a>
                          </h5>
                          <span class="ec-price">
                            <span class="old-price">$&nbsp;<?php echo htmlentities(number_format($row['ProductPrice'], 0, '.', ','));?></span>
                            <span class="new-price">$&nbsp;<?php echo htmlentities(number_format($row['PriceBefore'], 0, '.', ','));?></span>
                          </span>
                        </div>
                      </div>
                    </div>
                    <?php
                  }
                  ?>
                </div>
              </div>
            </div>
            <!-- ec 3rd Product tab end -->
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ec Product tab Area End -->

  <!--  offer Section Start -->
  <section class="section ec-offer-section section-space-mt section-space-mb">
  <h2 class="d-none">Offre</h2>
  <div class="container">
    <div class="ec-banner-info-10">
      <div class="ec-offer-inner">
        <div class="col-sm-4 ec-offer-content">
          <h2 class="ec-offer-stitle">Black Friday</h2>
          <h2 class="ec-offer-title">40% de réduction</h2>
          <span class="ec-offer-desc">Sur tous les appareils électroniques</span>
          <div class="countdowntimer"><span id="ec-offer-count"></span></div>
          <span class="ec-offer-btn"><a href="#" class="btn btn-lg btn-secondary">Acheter maintenant</a></span>
        </div>
      </div>
    </div>
  </div>
</section>

  <!-- offer Section End -->

  <!-- Trending Item Start -->
  <section class="section ec-trend-product section-space-p">
    <div class="container">
      <div class="row">
        <div class="col-md-12 section-title-block">
          <div class="section-title">
         <h2 class="ec-title">Produits tendance</h2>
<p class="sub-title">Découvre nos produits les plus populaires.</p>


          </div>
          <div class="section-btn">
            <span class="ec-section-btn"><a class="btn-secondary" href="#">View All</a></span>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="ec-trend-slider">
          <?php
          $ret=mysqli_query($con,"select * from tblproducts order by rand()");
          while ($row=mysqli_fetch_array($ret)) 
          {
            $status=$row['Status'];
            ?>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 ec-product-content">
              <div class="ec-product-inner">
                <div class="ec-pro-image-outer">
                  <div class="ec-pro-image">
                    <a href="product.php?pid=<?php echo htmlentities($row['id']);?>" class="image">
                      <img class="main-image"
                      src="admin/productimages/<?php echo htmlentities($row['ProductImage']);?>"
                      alt="Product" />
                      <img class="hover-image"
                      src="admin/productimages/<?php echo htmlentities($row['ProductImage2']);?>"
                      alt="Product" />
                    </a>
                    <?php
                    if ($status=='New')
                    {
                      ?>
                      <span class="flags"><span class="sale">Top Seller</span></span>
                      <?php 
                    }
                    ?>
                    <div class="ec-pro-actions">
                      <a href="addcart.php?page=product&action=add&id=<?php echo $row['id']; ?>">
                        <button title="Add To Cart" class=" add-to-cart"><img
                          src="assets/images/icons/cart.svg"
                          class="svg_img pro_svg" alt="" />
                        </button>
                      </a>
                      <a href="#" class="ec-btn-group compare"
                      title="Compare"><img
                      src="assets/images/icons/compare.svg"
                      class="svg_img pro_svg" alt="" /></a>
                      <a href="index.php?pid=<?php echo htmlentities($row['id'])?>&&action=wishlist" class="ec-btn-group" title="Wishlist"><img
                        src="assets/images/icons/pro_wishlist.svg"
                        class="svg_img pro_svg" alt="" />
                      </a>
                    </div>
                  </div>
                </div>
                <div class="ec-pro-content">
                  <h5 class="ec-pro-title"><a href="product.php?pid=<?php echo htmlentities($row['id']);?>"><?php echo htmlentities($row['ProductName']);?></a>
                  </h5>
                  <span class="ec-price">
                    <span class="old-price">$&nbsp;<?php echo htmlentities(number_format($row['PriceBefore'], 0, '.', ','));?></span>
                    <span class="new-price">$&nbsp;<?php echo htmlentities(number_format($row['ProductPrice'], 0, '.', ','));?></span>
                  </span>
                </div>
              </div>
            </div>
            <?php
          }?>
        </div>
      </div>
    </div>
  </section>
  <!-- Trending Item end -->

  <!--  services Section Start -->
  <section class="section ec-services-section section-space-p">
  <h2 class="d-none">Nos services</h2>

    <div class="container">
      <div class="row mb-minus-30">

        <div class="ec_ser_content ec_ser_content_1 col-sm-12 col-md-3">
          <div class="ec_ser_inner">
            <div class="ec-service-image">
              <img src="assets/images/icons/service_1.svg" class="svg_img" alt="service" />
            </div>
            <div class="ec-service-desc">
             <h2>Livraison rapide</h2>
<p>Pour toute commande de plus de 100€.</p>

            </div>
          </div>
        </div>
        <div class="ec_ser_content ec_ser_content_2 col-sm-12 col-md-3">
          <div class="ec_ser_inner">
            <div class="ec-service-image">
              <img src="assets/images/icons/service_3.svg" class="svg_img" alt="service" />
            </div>
            <div class="ec-service-desc">
             <h2>Retours gratuits</h2>
<p>Retour facile et sans frais.</p>

            </div>
          </div>
        </div>
        <div class="ec_ser_content ec_ser_content_3 col-sm-12 col-md-3">
          <div class="ec_ser_inner">
            <div class="ec-service-image">
              <img src="assets/images/icons/service_2.svg" class="svg_img" alt="service" />
            </div>
            <div class="ec-service-desc">
             <h2>Assistance 24h/24 et 7j/7</h2>
<p>Support en ligne gratuit.</p>

            </div>
          </div>
        </div>
        <div class="ec_ser_content ec_ser_content_3 col-sm-12 col-md-3">
          <div class="ec_ser_inner">
            <div class="ec-service-image">
              <img src="assets/images/icons/service_4.svg" class="svg_img" alt="service" />
            </div>
            <div class="ec-service-desc">
             <h2>Paiement sécurisé</h2>
             <p>Remboursement garanti.</p>

            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--services Section End -->

  <!-- ec testimonial Start -->
  <section class="section ec-test-section section-space-p">
    <div class="container">
      <div class="row">
        <div class="col-md-12 section-title-block">
         <div class="section-title">
  <h2 class="ec-title">Témoignages</h2>
  <p class="sub-title">Ce que nos clients disent de nous !</p>
</div>

        </div>
      </div>
      <div class="row">
        <div class="ec-test-outer">
          <ul id="ec-testimonial-slider">
            <li class="ec-test-item">
              <div class="ec-test-inner">
                <div class="ec-test-img"><img alt="testimonial" title="testimonial"
                  src="assets/images/testimonial/face31.jpg" />
                </div>
                <div class="ec-test-content">
                  <div class="ec-test-icon"><img src="assets/images/testimonial/quote-3.svg"
                    class="svg_img test_svg" alt="" />
                  </div>
                  <div class="ec-test-desc">Je suis ravie de mon expérience sur ce site ! La navigation est simple, les descriptions des produits sont claires, et les prix sont très compétitifs.</div>
                  <div class="ec-test-name-info"> 
                    <div class="ec-test-name">Bouba</div>
                    <div class="ec-test-designation">Client 1</div>
                  </div>
                </div>
              </div>
            </li>
            <li class="ec-test-item">
              <div class="ec-test-inner">
                <div class="ec-test-img"><img alt="testimonial" title="testimonial"
                  src="assets/images/testimonial/face30.jpg" />
                </div>
                <div class="ec-test-content">
                  <div class="ec-test-icon"><img src="assets/images/testimonial/quote-3.svg"
                    class="svg_img test_svg" alt="" />
                  </div>
                  <div class="ec-test-desc">Je suis ravie de mon expérience sur ce site ! La navigation est simple, les descriptions des produits sont claires, et les prix sont très compétitifs.</div>
                  <div class="ec-test-name-info">
                    <div class="ec-test-name">Meriem</div>
                    <div class="ec-test-designation">Client 2</div>
                  </div>
                </div>
              </div>
            </li>
            <li class="ec-test-item">
              <div class="ec-test-inner">
                <div class="ec-test-img"><img alt="testimonial" title="testimonial"
                  src="assets/images/testimonial/face29.jpg" />
                </div>
                <div class="ec-test-content">
                  <div class="ec-test-icon"><img src="assets/images/testimonial/quote-3.svg"
                    class="svg_img test_svg" alt="" />
                  </div>
                  <div class="ec-test-desc">Je suis ravie de mon expérience sur ce site ! La navigation est simple, les descriptions des produits sont claires, et les prix sont très compétitifs.</div>
                  <div class="ec-test-name-info">
                    <div class="ec-test-name">Fanta</div>
                    <div class="ec-test-designation">Client 3</div>
                  </div>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <!-- ec testimonial end -->

  <!-- Ec Brand Section Start -->
  <section class="section ec-brand-area section-space-p">
    <h2 class="d-none">Marque</h2>
    <div class="container">
      <div class="row">
        <div class="ec-brand-outer">
          <ul id="ec-brand-slider">
            <li class="ec-brand-item"  data-animation="zoomIn">
              <div class="ec-brand-img">
                <a href="#">
                  <img alt="brand" title="brand" src="assets/images/brand-image/apple.png" />
                </a>
              </div>
            </li>
            <li class="ec-brand-item"  data-animation="zoomIn">
              <div class="ec-brand-img">
                <a href="#">
                  <img alt="brand" title="brand" src="assets/images/brand-image/dell.png" />
                </a>
              </div>
            </li>
            <li class="ec-brand-item"  data-animation="zoomIn">
              <div class="ec-brand-img">
                <a href="#">
                  <img alt="brand" title="brand" src="assets/images/brand-image/hauwei.png" />
                </a>
              </div>
            </li>

  <li class="ec-brand-item"  data-animation="zoomIn">
              <div class="ec-brand-img">
                <a href="#">
                  <img alt="brand" title="brand" src="assets/images/brand-image/MSI.png" />
                </a>
              </div>
              
            </li>






            <li class="ec-brand-item"  data-animation="zoomIn">
              <div class="ec-brand-img">
                <a href="#">
                  <img alt="brand" title="brand" src="assets/images/brand-image/hp.png" />
                </a>
              </div>
            </li>
            <li class="ec-brand-item"  data-animation="zoomIn">
              <div class="ec-brand-img">
                <a href="#">
                  <img alt="brand" title="brand" src="assets/images/brand-image/lg.png" />
                </a>
              </div>
            </li>
            <li class="ec-brand-item"  data-animation="zoomIn">
              <div class="ec-brand-img">
                <a href="#">
                  <img alt="brand" title="brand" src="assets/images/brand-image/samsung.png" />
                </a>
              </div>
            </li>
            <li class="ec-brand-item"  data-animation="zoomIn">
              <div class="ec-brand-img">
                <a href="#">
                  <img alt="brand" title="brand" src="assets/images/brand-image/sony.png" />
                </a>
              </div>
            </li>
            <li class="ec-brand-item"  data-animation="zoomIn">
              <div class="ec-brand-img">
                <a href="#">
                  <img alt="brand" title="brand" src="assets/images/brand-image/spacex.png" />
                </a>
              </div>

            </li>








          </ul>
        </div>
      </div>
    </div>
  </section>
  <!-- Ec Brand Section End -->

  <!-- Ec Instagram Start -->
  <section class="section ec-instagram-section section-space-p">
    <div class="container">
      <div class="row">
        <div class="col-md-12 section-title-block">
          <div class="section-title">
           <h2 class="ec-title">Facebook <span>#Gamepad_store</span></h2>
          <p class="sub-title">Partage tes stories sur Facebook et raconte-nous comment nos produits ont changé ta vie.
          </p>

          </div>
          <div class="section-btn">
            <span class="ec-section-btn"><a class="btn-secondary" href="#">Follow Us</a></span>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="ec-insta-wrapper">
          <div class="ec-insta-outer">
            <div class="insta-auto">
              <!-- instagram item -->
              <div class="ec-insta-item">
                <div class="ec-insta-inner">
                  <a href="#" target="_blank"><img src="assets/images/instragram-image/20.jpg" alt=""></a>
                </div>
              </div>
              <!-- instagram item -->
              <div class="ec-insta-item">
                <div class="ec-insta-inner">
                  <a href="#" target="_blank"><img src="assets/images/instragram-image/21.jpg" alt=""></a>
                </div>
              </div>
              <!-- instagram item -->
              <div class="ec-insta-item">
                <div class="ec-insta-inner">
                  <a href="#" target="_blank"><img src="assets/images/instragram-image/22.jpg" alt=""> </a>
                </div>
              </div>
              <!-- instagram item -->
              <div class="ec-insta-item">
                <div class="ec-insta-inner">
                  <a href="#" target="_blank"><img src="assets/images/instragram-image/23.jpg" alt=""></a>
                </div>
              </div>
              <!-- instagram item -->
              <div class="ec-insta-item">
                <div class="ec-insta-inner">
                  <a href="#" target="_blank"><img src="assets/images/instragram-image/24.jpg" alt=""></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Ec Instagram End -->

  <!-- Footer Start -->
  <?php @include("includes/footer.php");?>
  <!-- Footer Area End -->

  <!-- FB Chat Messenger -->
  <div class="ec-fb-style fb-right-bottom">
    <!-- Start Right Floating Button -->
    <div class="fb-button fb-right-bottom" style="background: white;">
      <a id="cp-whatsapp" href="" class="cp-list" data-number="33662379644" data-message=" S'il vous plaît, aidez-moi ! J'ai reçu un mauvais produit de votre site. " target="">
        <img class="whatsapp" src="assets/images/common/whatsapp.png" alt="whatsapp icon">
      </a>
    </div>
    <!--/ End Right Floating Button -->

  </div>
  <!-- FB Chat Messenger end -->

  <!-- successfully toast Start -->
  <div id="addtocart_toast" class="addtocart_toast">
    <div class="desc">Ajout au panier effectué avec succès.</div>
  </div>
  <div id="wishlist_toast" class="wishlist_toast">
    <div class="desc">Vous avez ajouté à votre liste de souhaits avec succès.</div>
  </div>
  <!--successfully toast end -->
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
  <script src="assets/js/plugins/chat-pro.js"></script>

  <!-- Google translate Js -->
    <script src="assets/js/vendor/google-translate.js"></script>
    <script>
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({ pageLanguage: 'en' }, 'google_translate_element');
            new google.translate.TranslateElement({ pageLanguage: 'fr' }, 'google_translate_element');
        }
    </script>
  <!-- Main Js -->
  <script src="assets/js/vendor/index.js"></script>
  <script src="assets/js/demo.js"></script>

</body>
</html>
