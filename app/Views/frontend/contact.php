<?= $this->extend('frontend/front_template')?>
<!--  BEGIN MAIN CONTAINER  -->
<?= $this->section('content')?>

<section class="contact">
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <div class="contact-title">
               <h2>Contact Details</h2>
            </div>
         </div>
      </div>
      <div class="row">
         <div class="col-md-12">
            <div class="contact-form">
               <div class="row">
                  <div class="col-xs-12 col-sm-12 col-md-6 contact-option">
                     <div class="contact-option_rsp">
                        <h3>Leave a message</h3>
                        <form action="#" method="post" id="phpcontactform" >
                           <div class="form-group">
                              <input type="text" class="form-control" placeholder="Name" name="name" required="true" aria-required="true">
                           </div>
                           <div class="form-group">
                              <input type="email" class="form-control" placeholder="Email" name="email" required="true" aria-required="true">
                           </div>
                           <div class="form-group">
                              <input type="text" class="form-control" placeholder="Phone" name="phone" required="true" aria-required="true">
                           </div>
                           <div class="form-group">
                              <textarea placeholder="Message" class="form-control" name="message" required="true" rows="5" aria-required="true"></textarea>
                           </div>
                           <button type="submit" class="btn btn-default btn-submit" id="js-contact-btn">SUBMIT</button>
                           <div id="js-contact-result" data-success-msg="Success, Your message has been sent" data-error-msg="Oops! Something went wrong"></div>
                        </form>
                     </div>
                  </div>
                  <div class="col-xs-12 col-sm-12 col-md-6">
                     <div class="contact-address">
                        <h3>Location</h3>
                        <div class="contact-details">
                           <i class="fa fa-user" aria-hidden="true"></i>
                           <h6>Address</h6>
                           <p> Bhoyan Rathod, Opposite IFFCO, Near ONGC WSS, Adalaj Kalol Highway,<br/> Gandhinagar, Gujarat - 382420.
                           </p>
                        </div>
                        <br>
                        <div class="contact-details">
                           <i class="fa fa-envelope-o" aria-hidden="true"></i>
                           <h6>Email</h6>
                           <p> <a href="mailto:user@example.com" style="color: white">user@example.com</a>
                              <br><a href="mailto:user@example.com" style="color: white">user@example.com</a>
                              <br><a href="mailto:user@example.com" style="color: white">user@example.com</a>
                           </p>
                        </div>
                        <br>
                        <div class="contact-details">
                           <i class="fa fa-phone" aria-hidden="true"></i>
                           <h6>phone</h6>
                           <p>+91 9512 343 333</p>
                           <p>+91 7069 003 003</p>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="row">
         <div class="col-md-12">
            <p class="contact-center">OR</p>
         </div>
      </div>
   </div>
       
</section>
<section class="contact"  style="padding: 0px 0px 0px 0px !important;">
 
     
      <iframe src="https://www.google.com/maps/d/embed?mid=1nYSzDiN-qn_d_GaDbhtHpuYK2zFzSXmo" width="100%" height="480"></iframe>
 </section>
<?= $this->endSection('content')?>
