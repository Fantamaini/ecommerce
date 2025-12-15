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
 <meta name="author" content="">

 <!-- site Favicon -->
 <link rel="icon" href="assets/images/favicon/favicon.png" sizes="32x32" />
 <link rel="apple-touch-icon" href="assets/images/favicon/favicon.png" />
 <meta name="msapplication-TileImage" content="assets/images/favicon/favicon.png" />

 <!-- css Icon Font -->
 <link rel="stylesheet" href="assets/css/vendor/ecicons.min.css" />

 <!-- css All Plugins Files -->
 <link rel="stylesheet" href="assets/css/plugins/animate.css" />
 <link rel="stylesheet" href="assets/css/plugins/swiper-bundle.min.css" />
 <link rel="stylesheet" href="assets/css/plugins/jquery-ui.min.css" />
 <link rel="stylesheet" href="assets/css/plugins/countdownTimer.css" />
 <link rel="stylesheet" href="assets/css/plugins/slick.min.css" />
 <link rel="stylesheet" href="assets/css/plugins/nouislider.css" />
 <link rel="stylesheet" href="assets/css/plugins/bootstrap.css" />

 <!-- Main Style -->
 <link rel="stylesheet" href="assets2/css/style.css" />
 <link rel="stylesheet" href="assets2/css/responsive.css" />

 <!-- Background css -->
 <link rel="stylesheet" id="bg-switcher-css" href="assets2/css/backgrounds/bg-4.css">
 <!-- Toastr -->
 <link rel="stylesheet" href="assets/toastr/toastr.min.css">
 <!-- SweetAlert2 -->
 <link rel="stylesheet" href="assets/sweetalert2/sweetalert2.css">
 <script src="assets/sweetalert2/sweetalert2.min.js"></script>
 <!-- Toastr -->
 <script src="assets/toastr/toastr.min.js"></script>

</head>
<body class="product_page">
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
'text': 'Abonnement effectué avec succès',
'icon': 'success',
'type': 'success'

          }).then( () => {
            location.href = 'wishlist.php'
          })
        </script>
        <?php
      }
      else{
      echo "<script>alert('Quelque chose a mal tourné');</script>";

      }
    }
  }
  ?>

  <!-- Header start  -->
  <?php @include("includes/second_header.php");?>
  <!-- Header End  -->

  <!-- shop Cart Start -->
  <?php @include("includes/shoppingcart.php");?>
  <!-- shop Cart End -->

  <!-- Ec breadcrumb start -->
  <div class="sticky-header-next-sec  ec-breadcrumb section-space-mb">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <div class="row ec_breadcrumb_inner">
            <div class="col-md-6 col-sm-12">
              <h2 class="ec-breadcrumb-title">Rechercher des produits
</h2>
            </div>
            <div class="col-md-6 col-sm-12">
              <!-- ec-breadcrumb-list start -->
              <ul class="ec-breadcrumb-list">
                <li class="ec-breadcrumb-item"><a href="index.php">Maison</a></li>
                <li class="ec-breadcrumb-item active">Produits</li>
              </ul>
              <!-- ec-breadcrumb-list end -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Ec breadcrumb end -->

  <!-- Sart Single product -->
  <section class="ec-page-content section-space-p">
    <div class="container">
      <div class="row margin-minus-b-30">
        <!-- Related Product Content -->
        <?php
        $find2=$_POST['product2'];
        $ret=mysqli_query($con,"select * from tblproducts  where CategoryName like '%$find2%' or ProductName like '%$find2%'");
        $num=mysqli_num_rows($ret);
        if($num>0)
        {
          while ($row=mysqli_fetch_array($ret)) 
          {
            $discount=$row['ProductDiscount'];
            ?>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 mb-6 pro-gl-content">
              <div class="ec-product-inner">
                <div class="ec-pro-image-outer">
                  <div class="ec-pro-image">
                    <a href="product.php?pid=<?php echo htmlentities($row['id']);?>" class="image">
                      <img class="main-image"
                      src="admin/productimages/<?php echo htmlentities($row['ProductImage']);?>" alt="Product" />
                      <img class="hover-image"
                      src="admin/productimages/<?php echo htmlentities($row['ProductImage2']);?>" alt="Product" />
                    </a>
                    <?php
                    if (!empty($discount))
                    {
                      ?>
                      <span class="percentage"><?php echo htmlentities($row['ProductDiscount']);?>%</span>
                      <?php 
                    }
                    ?>
                    <?php
                    if ($row['Status']=='New')
                    {
                      ?>
                      <span class="flags">
                        <span class="new">New</span>
                      </span>
                      <?php 
                    }
                    ?>
                    <div class="ec-pro-actions">
                      <a href="#" class="ec-btn-group compare"
                      title="Compare"><img src="assets/images/icons/compare.svg"
                      class="svg_img pro_svg" alt="" /></a>
                      <a href="addcart.php?page=product&action=add&id=<?php echo $row['id']; ?>">
                        <button title="Add To Cart" class=" add-to-cart"><img
                          src="assets/images/icons/cart.svg" class="svg_img pro_svg"
                          alt="" /> Add To Cart
                        </button>
                      </a>
                      <a href="product.php?pid=<?php echo htmlentities($row['id'])?>&&action=wishlist" class="ec-btn-group" title="Wishlist"><img
                        src="assets/images/icons/wishlist.svg"
                        class="svg_img pro_svg" alt="" />
                      </a>
                    </div>
                  </div>
                </div>
                <div class="ec-pro-content">
                  <h5 class="ec-pro-title"><a href="product.php?pid=<?php echo htmlentities($row['id']);?>"><?php echo htmlentities($row['ProductName']);?></a></h5>
                  <div class="ec-pro-rating">
                    <i class="ecicon eci-star fill"></i>
                    <i class="ecicon eci-star fill"></i>
                    <i class="ecicon eci-star fill"></i>
                    <i class="ecicon eci-star fill"></i>
                    <i class="ecicon eci-star"></i>
                  </div>
                  <div class="ec-pro-list-desc">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum is simply dutmmy text ever since the 1500s, when an unknown printer took a galley.</div>
                  <span class="ec-price">
                    <span class="old-price">$&nbsp;<?php echo htmlentities(number_format($row['PriceBefore'], 0, '.', ','));?></span>
                    <span class="new-price">$&nbsp;<?php echo htmlentities(number_format($row['ProductPrice'], 0, '.', ','));?></span>
                  </span>
                </div>
              </div>
            </div>
            <?php
          }
        }else{?>
          <div>
            <span class="flags">
              <span class="new" style="color: red;">Aucun produit ne correspond à votre recherche
</span>
            </span>
          </div>
          <?php 
        }
        ?>
      </div>
    </div>
  </section>
  <!-- End Single product -->

  <!-- Related Product Start -->
  <section class="section ec-releted-product section-space-p">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center">
          <div class="section-title">
        <h2 class="ec-bg-title">Produits phares</h2>
<h2 class="ec-title">Produits phares</h2>
<p class="sub-title">Parcourez la collection des meilleurs produits</p>

          </div>
        </div>
      </div>
      <div class="row margin-minus-b-30">
        <!-- Related Product Content -->
        <?php
        $ret=mysqli_query($con,"select * from tblproducts order by rand() limit 8");
        while ($row=mysqli_fetch_array($ret)) 
        {
          $discount=$row['ProductDiscount'];
          ?>
          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 mb-6 pro-gl-content">
            <div class="ec-product-inner">
              <div class="ec-pro-image-outer">
                <div class="ec-pro-image">
                  <a href="product.php?pid=<?php echo htmlentities($row['id']);?>" class="image">
                    <img class="main-image"
                    src="admin/productimages/<?php echo htmlentities($row['ProductImage']);?>" alt="Product" />
                    <img class="hover-image"
                    src="admin/productimages/<?php echo htmlentities($row['ProductImage2']);?>" alt="Product" />
                  </a>
                  <?php
                  if (!empty($discount))
                  {
                    ?>
                    <span class="percentage"><?php echo htmlentities($row['ProductDiscount']);?>%</span>
                    <?php 
                  }
                  ?>
                  <?php
                  if ($row['Status']=='New')
                  {
                    ?>
                    <span class="flags">
                      <span class="new">New</span>
                    </span>
                    <?php 
                  }
                  ?>
                  <div class="ec-pro-actions">
                    <a href="#" class="ec-btn-group compare"
                    title="Compare"><img src="assets/images/icons/compare.svg"
                    class="svg_img pro_svg" alt="" /></a>
                    <a href="addcart.php?page=product&action=add&id=<?php echo $row['id']; ?>">
                      <button title="Add To Cart" class=" add-to-cart"><img
                        src="assets/images/icons/cart.svg" class="svg_img pro_svg"
                        alt="" /> Add To Cart
                      </button>
                    </a>
                    <a href="product.php?pid=<?php echo htmlentities($row['id'])?>&&action=wishlist" class="ec-btn-group" title="Wishlist"><img
                      src="assets/images/icons/wishlist.svg"
                      class="svg_img pro_svg" alt="" />
                    </a>
                  </div>
                </div>
              </div>
              <div class="ec-pro-content">
                <h5 class="ec-pro-title"><a href="product.php?pid=<?php echo htmlentities($row['id']);?>"><?php echo htmlentities($row['ProductName']);?></a></h5>
                <div class="ec-pro-rating">
                  <i class="ecicon eci-star fill"></i>
                  <i class="ecicon eci-star fill"></i>
                  <i class="ecicon eci-star fill"></i>
                  <i class="ecicon eci-star fill"></i>
                  <i class="ecicon eci-star"></i>
                </div>
                <div class="ec-pro-list-desc">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum is simply dutmmy text ever since the 1500s, when an unknown printer took a galley.</div>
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
  </section>
  <!-- Related Product end -->

  <!-- Footer Start -->
  <?php @include("includes/footer.php");?>
  <!-- Footer Area End -->

  <!-- Footer navigation panel for responsive display -->
  <div class="ec-nav-toolbar">
    <div class="container">
      <div class="ec-nav-panel">
        <div class="ec-nav-panel-icons">
          <a href="#ec-mobile-menu" class="navbar-toggler-btn ec-header-btn ec-side-toggle">
            <img src="assets/images/icons/menu.svg" class="svg_img header_svg" alt="" />
          </a>
        </div>
        <div class="ec-nav-panel-icons">
          <a href="#ec-side-cart" class="toggle-cart ec-header-btn ec-side-toggle">  <img src="assets/images/icons/cart.svg" class="svg_img header_svg" alt="" />
            <?php
            if(!empty($_SESSION['cart']))
            {

              $sql = "SELECT * FROM tblproducts WHERE id IN(";
              foreach($_SESSION['cart'] as $id => $value){
                $sql .=$id. ",";
              }
              $sql=substr($sql,0,-1) . ") ORDER BY id ASC";
              $query = mysqli_query($con,$sql);
              $totalprice=0;
              $totalqunty=0;
              if(!empty($query)){
                while($row = mysqli_fetch_array($query))
                {
                  $quantity=$_SESSION['cart'][$row['id']]['quantity'];
                  $subtotal= $_SESSION['cart'][$row['id']]['quantity']*$row['ProductPrice'];
                  $totalprice += $subtotal;
                  $_SESSION['qnty']=$totalqunty+=$quantity;
                }
              }
              ?>
              <span class="ec-cart-noti ec-header-count cart-count-lable"><?php echo $_SESSION['qnty'];?></span>
              <?php
            }else{?>
              <span class="ec-cart-noti ec-header-count cart-count-lable">0</span>
              <?php
            }
            ?>
          </a>
        </div>
        <div class="ec-nav-panel-icons">
          <a href="index.php" class="ec-header-btn">
            <img src="assets/images/icons/home.svg"
            class="svg_img header_svg" alt="icon" />
          </a>
        </div>
        <div class="ec-nav-panel-icons">
          <a href="wishlist.php" class="ec-header-btn">
            <img src="assets/images/icons/wishlist.svg" class="svg_img header_svg" alt="icon" />
            <?php
            if(strlen($_SESSION['login'])==0)
            {   
              ?>
              <span class="ec-cart-noti">0</span></a>
              <?php
            }
            else{
              $ret=mysqli_query($con,"select count(userId) as total  from wishlist where userId='".$_SESSION['id']."'");
              $num=mysqli_fetch_array($ret);
              $count=$num['total'];
              ?>
              <span class="ec-cart-noti"><?php echo $count?></span>

              <?php
            }?>
          </a>
        </div>
        <div class="ec-nav-panel-icons">
          <a href="login.php" class="ec-header-btn">
            <img src="assets/images/icons/user.svg"
            class="svg_img header_svg" alt="icon" />
          </a>
        </div>

      </div>
    </div>
  </div>
  <!-- Footer navigation panel for responsive display end -->
  <!-- successfully toast Start -->
  <div id="addtocart_toast" class="addtocart_toast">
    <div class="desc">Vous avez ajouté au panier avec succès
</div>
  </div>
  <div id="wishlist_toast" class="wishlist_toast">
    <div class="desc">Vous avez ajouté à la liste de souhaits avec succès
</div>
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
  <script src="assets/js/vendor/jquery.magnific-popup.min.js"></script>
  <script src="assets/js/plugins/jquery.sticky-sidebar.js"></script>
  <script src="assets/js/plugins/chat-pro.js"></script>
  <!-- Google translate Js -->
  <script src="assets/js/vendor/google-translate.js"></script>
  <script>
    function googleTranslateElementInit() {
      new google.translate.TranslateElement({ pageLanguage: 'fr' }, 'google_translate_element');
    }
  </script>

  <!-- Main Js -->
  <script src="assets2/js/vendor/index.js"></script>
  <script src="assets2/js/main.js"></script>

</body>
</html>