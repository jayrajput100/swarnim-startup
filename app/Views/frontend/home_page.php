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
.own-carousel.owl-carousel .owl-stage
{
display: flex;
flex-direction: row;
}
.owl-prev {
   display: none;
}
.owl-controls {
   display: none;
}
.own-carousel.owl-carousel .owl-stage::after
{
display: none;
}

.own-carousel.owl-carousel .owl-item
{
float: none;
}
/* smoother transitions */
.carousel-inner>.carousel-item.next.left,
.carousel-inner>.carousel-item.prev.right,
{
    transition: all 1s ease;
}
.rmenu {
    background: #2751A9;
    padding: 2px;
    margin-top: 25px;
}

   #owl-demo .item{
     margin-right:15px;
}
#owl-demo,#owl-demo1 .item img{
  display: block;
  width: 100%;
 
}

.image {
    opacity: 1;
    display: block;
    height: 270px;
    object-fit: cover !important;
    width: 100%;
    transition: .5s ease;
    backface-visibility: hidden;
    border: 1px solid #eee;
}
.top-head-main {
    margin: 0;
    padding: 0;
    width: 100%;
    background: #f7943e;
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
   </head>
   <body>
   	<!-- <div class="top-head-main">
    <div class="container" style="width:1270px !important;">
    <div class="row">
    <div class="col-md-10 col-sm-10 col-xs-9">
    <div class="top-head-phone">
    <ul>
     
      <li><a href="tel:[REDACTED_PHONE]"><i class="fas fa-phone"></i> [REDACTED_PHONE] </a></li> 
       <li><a href="tel:[REDACTED_PHONE]"><i class="fas fa-phone"></i> [REDACTED_PHONE] </a></li> 
      <li class="hidden-xs"><a href="mailto:user@example.com"><i class="fas fa-envelope"></i> user@example.com</a></li>
       <li class="photo-link hidden-xs hidden-sm"><a href="/photogallery"> Photo Gallery </a></li> 
       <li><a href="/ssiu-admin/assets/images/brochure_file_upload/E-brochure.pdf" target="_blank" class="brochure-link">Download Brochure</a></li>
       <li class="photo-link hidden-xs"><a href="contact-us">Contact Us</a></li>
       <li><a href="career" class="top-header-career-link">Career</a></li>
       <li><a href="https://www.swarrnim.edu.in/m2m-toy-event/" class="brochure-link">Toy Event</a></li>
    </ul>
    </div>
    </div>
    <div class="col-md-2 col-sm-2 col-xs-3">
    <div class="social">
      <ul>
        <li> <a href="https://www.facebook.com/Swarrnim.Uni/" target="_blank"><i class="fab fa-facebook-f"></i></a> </li>
        <li> <a href="https://twitter.com/SwarrnimUni" target="_blank"><i class="fab fa-twitter"></i></a> </li>
        <li> <a href="https://www.instagram.com/swarrnim_uni/" target="_blank"><i class="fab fa-instagram"></i></a> </li>
        <li> <a href="https://bit.ly/3m31WpN" target="_blank"><i class="fab fa-linkedin"></i></a> </li>
        <li> <a href="https://bit.ly/31p9T0L" target="_blank"><i class="fab fa-youtube"></i></a> </li>
      </ul>
    </div>
    </div>
    </div>
    </div>
</div> -->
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
      <header>
         <div class="container nav-menu">
            <div class="row">
               <div class="col-md-12">
                  <a href="#">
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
                              <a class="nav-link" href="<?php echo base_url().'/home'?>">Home <span class="sr-only">(current)</span></a>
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
         </div>
         <div class="slider_img">
            <div id="carousel" class="carousel slide" data-ride="carousel">
               <ol class="carousel-indicators">
                  <li data-target="#carousel" data-slide-to="0" class="active"></li>
                  <li data-target="#carousel" data-slide-to="1"></li>
              
               </ol>
               <div class="carousel-inner" role="listbox">
                  <div class="carousel-item active">
                     <img class="img-responsive" src="<?php echo base_url() ?>/theme/frontend/images/banner/banner_1.jpg" alt="First slide"  height="600px" >
                     <div class="carousel-caption d-md-block">
                        <div class="slider_title">
                          
                           <div class="slider-btn">
                              
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="carousel-item">
                     <img class="img-responsive" src="<?php echo base_url() ?>/theme/frontend/images/banner/banner_2.jpg" alt="Second slide" height="600px">
                     <div class="carousel-caption d-md-block">
                        <div class="slider_title">
                          
                           <div class="slider-btn">
                              
                           </div>
                        </div>
                     </div>
                  </div>
                  
               </div>
               <a class="carousel-control-prev" href="#carousel" role="button" data-slide="prev">
               <i class="icon-arrow-left fa-slider" aria-hidden="true"></i>
               <span class="sr-only">Previous</span>
               </a>
               <a class="carousel-control-next" href="#carousel" role="button" data-slide="next">
               <i class="icon-arrow-right fa-slider" aria-hidden="true"></i>
               <span class="sr-only">Next</span>
               </a>
            </div>
         </div>
      </header>
      <section class="clearfix about">
         <div class="container">
            <div class="row">
               <div class="col-md-12 jx">
                  <h2 style="color:#2751A9">About Swarnim Incubation Center (SIC)</h2>
               </div>
            </div>
            <div class="row">
               <div class="col-md-8">
                  <p style="text-align: justify !important">Swarnim Startup & Innovation University has been working to encourage and inculcate the spirit of entrepreneurship and innovation among its students, Faculty Members & Existing ventures. Swarnim incubation was established for nurturing creativity and innovation within the University community. It has proved to be a powerful catalyst of change.
                  </p>
                  <p style="text-align: justify !important">Swarnim Incubation will incubate students, Entrepreneurs, Budding Technocrats & Companies based on ideas and technologies. In recent years, SSIU has been encouraging its Faculty Members, staff, research scholars and students to convert their ideas and innovations into commercial ventures for personal, institutional and social benefits. This process of translating knowledge in various disciplines of science, Architect, design, paramedical, commerce, and engineering into products, processes and services for commercial exploitation that will benefit the society by creating both job as well as wealth for the society.
                  </p>
                  <p style="text-align: justify !important">Swarnim Incubation will help startups based on product, process and service.</p>
                  <div style="text-align: left;">
                     <a href="<?php echo base_url() ?>/uploads/startup-brochure.pdf" target="_blank" class="btn btn-default btn-about" style="text-align: center;">Download Brochure</a>
                  </div> 
               </div>
                <div class="col-md-4">
                   <img src="<?php echo base_url() ?>/theme/frontend/images/logo.png" class="img-fluid" alt="welcom-img">
                </div>	
            </div>
         </div>
      </section>
     <?php 
      if(is_array($event) && count($event)>=1)
      { ?>	
      <section class="event">
         <div class="container">
            <div class="row">
               <div class="col-lg-6">
                  <h2 style="color:#2751A9">Events</h2>
                  <?php 
                    $fetch_first_image=$simple->fetch_first_image($event[0]['event_id']);
                    //print_r($fetch_first_image);
                  ?>
                  <div class="event-img">
                    
                     <span class="event-img_date"><?php echo isset($event[0]['event_date'])?$simple->str_to_date($event[0]['event_date']):'' ?></span>
                     <?php 
                      if($fetch_first_image['event_image_url']!='')
                      { ?>	
                       <img src="<?php echo base_url() ?>/<?php echo $fetch_first_image['event_image_url'] ?>" class="img-fluid" alt="event-img" style="max-height:500px;">
                      <?php } 
                      else 
                      { ?>
                        <img src="<?php echo base_url() ?>/theme/frontend/images/logo.jpg" class="img-fluid" alt="event-img">
                      <?php } ?>
                     <div class="event-img_title">
                        <h3><?php echo isset($event[0]['event_title'])?$event[0]['event_title']:'' ?></h3>
                       
                     </div>
                 
                  </div>
                 </div>
            <?php 
              if(is_array($event_second_part) && count($event_second_part)>=1)
              { ?>   
               <div class="col-lg-6">
                  <h2 style="color:#2751A9">Important Dates</h2>
                  <div class="event-date-slide">
                    
                    <?php 
                     foreach ($event_second_part as $k => $v) 
                     { 
                        
                     	?>
                     
                      
                     <div class="row">
                        <div class="col-md-12">
                          <?php 
                           foreach ($v as $key => $value) 
                           	{ ?>
                           <div class="event_date">
                              <div class="event-date-wrap">
                                 <p><?php echo isset($value['event_date'])?$simple->str_to_only_date($value['event_date']):'' ?></p>
                                 <span><?php echo isset($value['event_date'])?$simple->str_to_only_mon_year($value['event_date']):'' ?></span>
                              </div>
                           </div>
                           <div class="date-description">
                              <h3><?php echo isset($value['event_title'])?$value['event_title']:'' ?></h3>
                              <p><?php echo isset($value['event_description'])?$simple->str_rep($value['event_description']):'' ?></p>
                              <hr class="event_line">
                           </div>
                            <?php } ?> 
                        </div>
                     </div>
                    <?php }  ?>
                    

                  </div>

               </div>
           <?php } ?>
            </div>
             <div style="text-align: center;margin-top:50px;">
                     <a href="<?php echo base_url() ?>/front/all_event" class="btn btn-default btn-about" style="text-align: center;">VIEW All</a>
                  </div> 
               </div>
         </div>
      </section>
      <?php } ?>
     <div class="detailed_chart" style="
         background: #2751A9;padding:10px;
         ">
		   <div class="container">
		    <div class="row">
		    <div class="teacher-profile_block qualification_detaile ">
				<h4 style="color:white;">Key Statistics</h4>
				
				<ul style="column-count:3;color:white;">
				<li><span>*</span>5+ Startup companies incubated in 8 Months</li>
				<li><span>*</span>60+ Students working at startup idea,</li>
				<li><span>*</span>100+ Startup Ideas/Prototype</li>
				<li><span>*</span>18+ Expert workshop in 2018-19 </li>
				<li><span>*</span>3+ events won/awarded in 2018-19 (IIM Chaos, DA-IICT- INC , Swarrnim Foundation Day)</li>
				<li><span>*</span>IPR Filed 04(Provisional Filed) & 6 ideas are for provisional patent)</li>
				<li><span>*</span>Rs. 50 lakh+ Startup Funded</li>
				</ul>

				</div>
		   </div>
		</div>
	 </div>	
      
      	 <section class="event" style="background-color: #fff">
             <div class="container">
                <div class="row">
                   <div class="col-md-12 jx">
                    <h2 style="color:#2751A9;text-align: center;">Press Gallery</h2>
                 </div>
                   
                </div>
                <div class="row">
                  <?php 
                  if(is_array($media) && count($media)>=1)
                  { ?>
                   <div class="col-md-12">
                      <div id="owl-demo" class="owl-carousel">
                         <?php 
                        foreach ($media as $key => $value) 
                        { ?>
                        <div class="item">
                              <img src="<?php echo base_url().'/'.$value['media_image'] ?>" class="img-fluid team-img" alt="courses-img" >

                        </div>
                        <?php } ?>

                   </div>
                   <div style="text-align: center;margin-top:10px;">
                     <a href="<?php echo base_url() ?>/front/all_press" class="btn btn-default btn-about" style="text-align: center;">VIEW All</a>
                  </div>   


                   </div>
                 <?php } ?> 
                 
             </div>
        </section>      
         

     
      <div class="event" style="padding:10px;
        
         ">
		   <div class="container">
		    <div class="row">
               <div class="col-md-12 jx">
                  <h2 style="color:#2751A9;text-align: center;">Recognition</h2>
               </div>
            </div>
            <div class="row">
            	<img src="<?php echo base_url() ?>/theme/frontend/images/Recognized-and-Supported.jpg" class="img-fluid">
            </div>
		</div>
	 </div>	
      
      <footer>
         <div class="container">
            
            <div class="row">
               <div class="col-md-4">
                  <div class="foot-logo">
                     <a href="<?php echo base_url().'/home'?>">
                     <img src="<?php echo base_url() ?>/theme/frontend/images/logo.png" class="img-fluid" alt="footer_logo" style="height:150px;">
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
   </body>
</html>
<script type="text/javascript">
	  $("#owl-demo,#owl-demo1").owlCarousel({
 
      autoplay : 1000, //Set AutoPlay to 3 seconds
      loop:true, 
      items : 3,
       responsiveClass:true,
     
       responsive:{
        0:{
            items:1,
            nav:true
        },
        600:{
            items:3,
            nav:false
        },
        1000:{
            items:3,
            nav:true,
            loop:false
        }
        
    }
 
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