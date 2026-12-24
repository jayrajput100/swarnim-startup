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
if(is_array($team) && count($team)>=1)
{ ?>
<section class="gallery-wrap">
  <div class="container">
   
   <?php 
	foreach ($team as $key => $value) 
	{ ?> 
    <div class="row" style="padding:10px">
      <?php 
	   foreach ($value as $k => $v) 
	   { ?>	
                 <div class="col-md-4 col-lg-4 mb-30">
                            <!--team-member-->
                            <div class="featured-imagebox featured-imagebox-team ttm-team-box-view-overlay">
                                <div class="featured-thumbnail">
                                    <a href="#">
                                    <img src="<?php echo base_url().'/'.$v['team_image'] ?>" alt="<?php echo $v['team_name'] ?>" class="img-fluid team-img" >
                                    </a>
                                </div>
                                <div class="featured-content featured-content-team">
                                    <div class="featured-title">
                                        <h5><a href="#"><?php echo $v['team_name'] ?></a></h5>
                                    </div>
                                    <span class="category"><?php echo $v['team_designation'] ?></span>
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

