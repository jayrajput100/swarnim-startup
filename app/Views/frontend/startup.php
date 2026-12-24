<?= $this->extend('frontend/front_template')?>
<!--  BEGIN MAIN CONTAINER  -->
<?= $this->section('content')?>
<style>
    h4{
        color:#2751A9;
    }
    @media(max-width:992px) 
    { 
       img{
           max-width:331px;
       } 
    }
    @media(max-width:480px) {
    {
       img{
           max-width:280px;
       } 
    }
    @media(max-width:500px) {
    {
       img{
           max-width:300px;
       } 
    }
    @media(max-width:767px) {
    {
       img{
           max-width:500px;
       } 
    }
    </style>
<section class="event" style="background-color: #fff">
   <div class="container">
       
       <div class="row">
         <div class="col-md-12">  
          <p>
                    We make students ready with their Startup / Business concept or for Dream placement enriched with Entrepreneurial edge with our 4 year startup startup track. Startup Track is bifurcated along-side 4 year of Graduation course as below:
                     </p>
         </div>             
       </div>
       <div class="row">
          <div class="col-md-12">
			<div class="teacher-profile_block qualification_detaile">
			<h4>Startup Track: 1st year</h4>
			  <p>From the every 1st year of academics we train students with their business model concept by igniting Idea, Motivating them and mentoring.</p>

			</div>
			<div class="col-md-12 col-sm-4">
                     <img src="<?php echo base_url() ?>/theme/frontend/images/about-6.jpg" alt="" >
            </div>
		</div>
       </div>
       <div class="row">
          <div class="col-md-12">
			<div class="teacher-profile_block qualification_detaile">
			<h4>Startup Track: 2nd year</h4>
			  <p>For the 2nd academic year, we prepare students for setting up finance and Infrastructure for establishment. Protecting concepts with intellectual property Rights (IPR) and expanding horizons by collaborating with various industries.</p>

			</div>
			<div class="col-md-12 col-sm-4">
                     <img src="<?php echo base_url() ?>/theme/frontend/images/about-7.jpg" alt="" >
            </div>
		</div>
       </div>
       <div class="row">
          <div class="col-md-12">
			<div class="teacher-profile_block qualification_detaile">
			<h4>Startup Track: 3rd year</h4>
			  <p>In 3rd year of academic sessions, it will be a high time for fetching market funding and setting-up a venture capital. Followed by product development life cycle.</p>

			</div>
			<div class="col-md-12 col-sm-4">
                     <img src="<?php echo base_url() ?>/theme/frontend/images/about-8.jpg" alt="" >
            </div>
		</div>
       </div>
       <div class="row">
          <div class="col-md-12">
			<div class="teacher-profile_block qualification_detaile">
			<h4>Startup Track: 4th year</h4>
			  <p>n the final / 4th year of startup track, it time for sales & marketing resulting in scalabilities & Concept growth.</p>

			</div>
			<div class="col-md-12 col-sm-4">
                     <img src="<?php echo base_url() ?>/theme/frontend/images/about-9.jpg" alt="" >
            </div>
		</div>
       </div>
       <div class="row">
          <div class="col-md-12">
			<div class="teacher-profile_block qualification_detaile">
			<h4>Business and Training Supports</h4>
			  

			</div>
			<div class="col-md-12 col-sm-4">
                     <img src="<?php echo base_url() ?>/theme/frontend/images/about-10.png" alt="" >
            </div>
		</div>
       </div>
   </div>
</section>      	
<?= $this->endSection('content')?>