<?= $this->extend('frontend/front_template')?>
<!--  BEGIN MAIN CONTAINER  -->

<?= $this->section('content')?>
<style type="text/css">
	h3 {
    font-size: 14px;
    line-height: 20px;
   
    color: #ffb606;
}
.mt-20 {
    margin-top: 20px !important;
    text-align: center;
    font-weight: 700;
    color:#2751A9;
}
.product-img {
    position: relative;
}
.row{
	    display: flex;
    -ms-flex-wrap: wrap;
    flex-wrap: wrap;
    margin-right: -15px;
    margin-left: -15px;
}
.image {
    opacity: 1;
    display: block;
    height: 270px;
    object-fit: contain;
    width: 100%;
    transition: .5s ease;
    backface-visibility: hidden;
    border: 1px solid #eee;
    padding: 10px;
}
img:hover {
 box-shadow: 0 0 2px 3px #2751A9;
  -webkit-filter: grayscale(100%); /* Ch 23+, Saf 6.0+, BB 10.0+ */
  filter: grayscale(100%);
}
.middle {
    transition: .5s ease;
    opacity: 0;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    -ms-transform: translate(-50%, -50%);
    text-align: center;
}
img:hover .middle {
  opacity: 1;
}
img:hover .image {
  opacity: 0.3;
}
</style>
<?php 
      if(is_array($media) && count($media)>=1)
      { ?>
      	<div class="gallery-wrap" style="background-color:#fff">
			<div class="container">
				
	            
	                 <div class="row" id="lightgallery">
                          <?php 
	                         foreach ($media as $k => $v) 
	                         { ?>
	                         	<div class="col-xl-3 col-lg-4 col-md-6 item" data-aos="fade" data-src="<?php echo base_url().'/'.$v['media_image'] ?>" data-sub-html="<?php echo $v['media_name'] ?>" style="margin-bottom: 20px;">
									<a href="#" >
									
										<img src="<?php echo base_url().'/'.$v['media_image'] ?>" alt="IMage" class="img-fluid product-img image" >
									     <div class="middle">
										    <div class="text"><i class="fas fa-plus"></i></div>
										  </div>
									
									</a>
									<h3 class="mt-20"><?php echo $v['media_name'] ?></h3>
								</div>
	                      <?php } ?>   	
                      </div>
	           
	        </div>
	    </div>        
         

      <?php } ?>	

<?= $this->endSection('content')?>
