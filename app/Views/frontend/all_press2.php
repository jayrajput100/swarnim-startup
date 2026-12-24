<?= $this->extend('frontend/front_template')?>
<!--  BEGIN MAIN CONTAINER  -->
<?= $this->section('content')?>
<?php 
      if(is_array($media) && count($media)>=1)
      { ?>
      	<div class="gallery-wrap" style="background-color:#fff">
			<div class="container">
				<div class="row">
				     <div class="col-md-12 jx" style="">
		                  <h2 style="color:#ffb606;text-align: center;">Press Gallery</h2>
		               </div>
	            </div>
	            <?php 
	                foreach ($media as $key => $value) 
	                { ?>
	                  <div class="row">
                          <?php 
	                         foreach ($value as $k => $v) 
	                         { ?>
	                         	<div class="col-md-4">
									<a href="<?php echo base_url().'/'.$v['media_image'] ?>" class="grid image-link" >
									<figure class="effect-bubba gallery-img-wrap">
										<img src="<?php echo base_url().'/'.$v['media_image'] ?>" class="img-fluid" alt="#" style="max-height: 350px;">
										<figcaption>
										     <p><i class="fa fa-search-plus fa-2x" aria-hidden="true"></i></p>
										</figcaption>
									</figure>
									</a>
									<div style="color:#ffb606;text-align: center;"><?php echo $v['media_name'] ?></div>
								</div>
	                      <?php } ?>   	
                      </div>
	            <?php } ?>    	
	        </div>
	    </div>        
         

      <?php } ?>	

<?= $this->endSection('content')?>
