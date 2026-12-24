<?= $this->extend('frontend/front_template')?>
<!--  BEGIN MAIN CONTAINER  -->
<?= $this->section('content')?>
<style type="text/css">
 .industry-img{
 	 width: 100%;
    height: 210px;
 }
 .about-info {
    overflow: hidden;
}
.info img {
    box-shadow: 0px 0px 30px 0px rgba(186, 184, 191, 0.35);
    background: #fff;
    padding: 20px;
}
</style>
<?php 
if(is_array($industry) && count($industry)>=1)
{ ?>
<section class="gallery-wrap about-info" >
  <div class="container">
   
   <?php 
	foreach ($industry as $key => $value) 
	{ ?> 
    <div class="row">
      <?php 
	   foreach ($value as $k => $v) 
	   { ?>	
                 <div class="col-md-3 col-lg-3 mb-30 info" style="margin-bottom: 10px;">
                            <!--industry-member-->
                           
                                    <img src="<?php echo base_url().'/'.$v['industry_image'] ?>" alt="<?php echo $v['industry_name'] ?>" class="img-fluid industry-img" >
                                
                        </div>
      <?php } ?>
    
    </div>
<?php } ?>

  </div>
</section>
<?php } ?>
<?= $this->endSection('content')?>

