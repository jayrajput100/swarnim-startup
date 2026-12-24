<?php
use App\Libraries\Simple;
$simple=new Simple();

?>
<style type="text/css">
.carousel-item-prev,
.carousel-item-next,
.carousel-item.active {
    display:flex;
}


/* control image height */
.card-img-top-250 {
  /*  max-height: 350px;*/
    overflow:hidden;
}

/* smoother transitions */
.carousel-inner>.carousel-item.next.left,
.carousel-inner>.carousel-item.prev.right,
{
    transition: all 1s ease;
}
.rmenu {
    background: #2751A9;;
    padding: 2px;
    margin-top: 25px;
}

</style>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <title>Swarnim Incubation Center - <?php echo isset($page)?$page:''; ?></title>
      <link rel="stylesheet" href="<?php echo base_url() ?>/theme/frontend/css/bootstrap.min.css">
      <link href="https://fonts.googleapis.com/css?family=Lora:400,700" rel="stylesheet">
      <link rel="stylesheet" href="<?php echo base_url() ?>/theme/frontend/css/font-awesome.min.css">
      <link rel="stylesheet" href="<?php echo base_url() ?>/theme/frontend/css/simple-line-icons.css">
      <link rel="stylesheet" href="<?php echo base_url() ?>/theme/frontend/css/slick.css">
      <link rel="stylesheet" href="<?php echo base_url() ?>/theme/frontend/css/slick-theme.css">
      <link rel="stylesheet" href="<?php echo base_url() ?>/theme/frontend/css/owl.carousel.min.css">
      <link rel="shortcut icon" href="<?php echo base_url() ?>/theme/frontend/images/icon.ico" type="image/x-icon">
      <link href="<?php echo base_url() ?>/theme/frontend/css/style.css" rel="stylesheet">
      <link href="<?php echo base_url() ?>/theme/frontend/css/animated-masonry-gallery.css" rel="stylesheet" type="text/css" />
      <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>/theme/frontend/css/normalize.css" />
      <link rel="stylesheet" type="text/css" href="<?php echo base_url() ?>/theme/frontend/css/set2.css" />
      <link rel="stylesheet" href="<?php echo base_url() ?>/theme/frontend/css/simple-line-icons.css">
      <link rel="stylesheet" href="<?php echo base_url() ?>/theme/frontend/css/magnific-popup.css">
      <link rel="stylesheet" href="<?php echo base_url() ?>/theme/frontend/css/aos.css">     
      <link rel="stylesheet" href="<?php echo base_url() ?>/theme/frontend/css/jquery-ui.css">
      <link rel="stylesheet" href="<?php echo base_url() ?>/theme/frontend/css/owl.theme.default.min.css">
      <link rel="stylesheet" href="<?php echo base_url() ?>/theme/frontend/css/lightgallery.min.css">
      <link rel="stylesheet" href="<?php echo base_url() ?>/theme/frontend/fonts/flaticon/font/flaticon.css">
      <link rel="stylesheet" href="<?php echo base_url() ?>/theme/frontend/css/swiper.css">
      
    
    </head>
    <div id="preloader-active" style="display: none;">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="<?php echo base_url() ?>/theme/frontend/images/logo.png" alt="">
                </div>
            </div>
        </div>
    </div>
   <body>
<div class="<?php echo isset($class_name)?$class_name:''; ?>">
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <img src="<?php echo base_url() ?>/theme/frontend/images/logo.png" class="responsive-logo img-fluid" alt="responsive-logo" style="max-height: 85px;">
            </a>
         </div>
      </div>
      <div class="row">
         <div class="col-md-12">
           
            <nav class="navbar navbar-toggleable-md navbar-light bg-faded">
                     <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarNavDropdown">
                     <span class="icon-menu"></span>
                     </button>
                     <div class="collapse navbar-collapse" id="navbarNavDropdown">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                              <a class="nav-link" href="<?php echo base_url().'/home' ?>">Home <span class="sr-only">(current)</span></a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?php echo base_url().'/offering' ?>">Offerings</a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?php echo base_url().'/incubates' ?>">Incubatees</a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?php echo base_url().'/recognition' ?>">Recognition</a>
                           </li>
                          
                           <li class="nav-logo">
                              <a href="<?php echo base_url().'/home'?>" class="navbar-brand"><img src="<?php echo base_url() ?>/theme/frontend/images/logo.png" class="img-fluid" alt="logo" style="height:150px;"></a>
                           </li>
                            <li class="nav-item dropdown">
                             <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                              Resources
                              </a>
                              <ul class="dropdown-menu">
                                 <li><a class="dropdown-item" href="<?php echo base_url().'/fteam' ?>">Team</a></li>
                                 <li><a class="dropdown-item" href="<?php echo base_url().'/mentor' ?>">Mentors</a></li>
                                 
                                 <li><a class="dropdown-item" href="<?php echo base_url().'/industry' ?>">Industry Linkage</a></li>
                                 <li><a class="dropdown-item" href="<?php echo base_url().'/sic' ?>">SIC Leaders</a></li>
                                 <li><a class="dropdown-item" href="<?php echo base_url().'/front/all_award' ?>">Awards & Achievements</a></li>
                                 
                              </ul> 
                              
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?php echo base_url().'/startup' ?>">STARTUP AT SIC  </a>
                           </li>
                           <li class="nav-item">
                              <a class="nav-link" href="<?php echo base_url().'/contact' ?>">Contact</a>
                           </li>
                           <li class="rmenu">
                            <a href="<?php echo base_url().'/apply' ?>" style="padding:7px ;color: white;font-weight: bold;">  Apply Incubation</a>
                        </li> 

                        </ul>

                     </div>
            </nav>
         </div>
      </div>
      <div class="row">
         <div class="col-md-12">
            <h1><?php echo isset($title)?$title:''; ?></h1>
         </div>
      </div>
   </div>
</div>
  
         

          <?= $this->renderSection('content')?>
         <footer>
         <div class="container">
            
            <div class="row">
               <div class="col-md-4">
                  <div class="foot-logo">
                     <a href="<?php echo base_url().'/home'?>">
                     <img src="<?php echo base_url() ?>/theme/frontend/images/logo.png" class="img-fluid " alt="footer_logo" style="height:150px;">
                     </a>
                     <p>Swarnim Incubation Center (SIC)</p>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="sitemap">
                     <h3>Quick Links</h3>
                     <ul style="columns: 2; -webkit-columns: 2; -moz-columns: 2;">
                     	<li><a  href="<?php echo base_url().'/home' ?>">Home</a></li>
                        <li><a  href="<?php echo base_url().'/offering' ?>">Offerings</a></li>
                        <li><a  href="<?php echo base_url().'/incubates' ?>">Incubatees</a></li>
                        <li><a href="<?php echo base_url().'/recognition' ?>">Recognition</a></li>
                        <li><a  href="<?php echo base_url().'/fteam' ?>">Team</a></li>
                        <li><a  href="<?php echo base_url().'/mentor' ?>">Mentors</a></li>
                         
                        <li><a  href="<?php echo base_url().'/industry' ?>">Industry Linkages</a></li>
                        <li><a  href="<?php echo base_url().'/sic' ?>">SIC Leaders</a></li>
                        <li><a  href="<?php echo base_url().'/front/all_award' ?>">Awards & Achievements</a></li>
                        <li><a  href="<?php echo base_url().'/startup' ?>">Startup Eco System</a></li>
                        <li><a   href="<?php echo base_url().'/contact' ?>">Contact</a></li>

                     </ul>
                  </div>
               </div>
               
               <div class="col-md-4">
                  <div class="address">
                     <h3>Contact us</h3>
                     <p><span>Office: </span>Bhoyan Rathod, Opposite IFFCO, Near ONGC WSS, Adalaj Kalol Highway, Gandhinagar, Gujarat - 382420.</p>
                     <p>Email : <a href="mailto:user@example.com">user@example.com</a>
                        <br> Call : +91 9512 343 333
                     </p>
                     <ul class="footer-social-icons">
                        <li><a href="https://www.facebook.com/Swarrnim.Uni"><i class="fa fa-facebook fa-fb" aria-hidden="true"></i></a></li>
                        <li><a href="https://www.linkedin.com/company/swarrnim-startup-and-innovation-university"><i class="fa fa-linkedin fa-in" aria-hidden="true"></i></a></li>
                        <li><a href="https://twitter.com/Swarrnim_Uni"><i class="fa fa-twitter fa-tw" aria-hidden="true"></i></a></li>
                        <li><a href="https://www.instagram.com/swarrnim_uni/"><i class="fa fa-instagram fa-in2" aria-hidden="true"></i></a></li>
                        <li><a href="https://www.youtube.com/channel/UCn3FSl_wRBgn1VEXUfUWSMw" target="_blank"><i class="fa fa-youtube	 fa-yb" aria-hidden="true"></i></a></li>
                     </ul>
                  </div>
               </div>
            </div>
         </div>
         <div class="footer-bottom ">
            
              
                   
                            <p class="text-center" style="color:#2751A9;font-size: large;">© Copyright 2020 Swarrnim Startup &amp; Innovation University. All Rights Reserved.</p>
                       
                      
            
        </div>
      </footer>
      <script src="<?php echo base_url() ?>/theme/frontend/js/jquery.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/tether.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/bootstrap.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/slick.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/waypoints.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/counterup.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/instafeed.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/owl.carousel.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/validate.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/tweetie.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/subscribe.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/script.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/jquery-ui-1.10.4.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/jquery.isotope.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/animated-masonry-gallery.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/jquery.magnific-popup.js"></script>


      <script src="<?php echo base_url() ?>/theme/frontend/js/jquery-ui.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/popper.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/jquery.stellar.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/jquery.countdown.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/swiper.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/aos.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/picturefill.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/lightgallery-all.min.js"></script>
      <script src="<?php echo base_url() ?>/theme/frontend/js/jquery.mousewheel.min.js"></script>
   </body>
</html>
<script type="text/javascript">
	  $("#owl-demo").owlCarousel({
 
      autoplay : 1000, //Set AutoPlay to 3 seconds
 
      items : 3,
      itemsDesktop : [1199,3],
      itemsDesktopSmall : [979,3]
 
  });
</script>
<script>
    $(document).ready(function(){
      $('#lightgallery').lightGallery({
           thumbnail:true
      });
    });
     $(window).on('load', function () 
    { 
      $('#preloader-active').show();
      $('#preloader-active').delay(450).fadeOut('slow');
      $('body').delay(450).css({
        'overflow': 'visible'
      });
    });
  </script>