<?= $this->extend('frontend/front_template')?>
<!--  BEGIN MAIN CONTAINER  -->
<?= $this->section('content')?>
<style type="text/css">
 h5 a
 {
  color :#2751A9;
 }
</style>
<?php 
if(is_array($mentor) && count($mentor)>=1)
{ ?>
<section class="gallery-wrap">
  <div class="container">
   
   <?php 
	foreach ($mentor as $key => $value) 
	{ ?> 
    <div class="row">
      <?php 
	   foreach ($value as $k => $v) 
	   { ?>	
                 <div class="col-md-4 col-lg-4 mb-30">
                            <!--mentor-member-->
                            <div class="featured-imagebox featured-imagebox-team ttm-team-box-view-overlay">
                                <div class="featured-thumbnail">
                                    <a href="#">
                                    <img src="<?php echo base_url().'/'.$v['mentor_image'] ?>" alt="<?php echo $v['mentor_name'] ?>" class="img-fluid team-img" >
                                    </a>
                                </div>
                                <div class="featured-content featured-content-team">
                                    <div class="featured-title">
                                        <h5><a href="#"><?php echo $v['mentor_name'] ?></a></h5>
                                    </div>
                                    <span class="category"><?php echo $v['mentor_designation'] ?></span>
                                </div>
                            </div>
                        </div>
      <?php } ?>
    
    </div>
<?php } ?>

  </div>
</section>
<?php } ?>
<?= $this->endSection('content')?>

