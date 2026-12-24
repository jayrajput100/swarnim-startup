<?php
use App\Libraries\Simple;
$simple=new Simple();

?>
<?= $this->extend('frontend/front_template')?>
<!--  BEGIN MAIN CONTAINER  -->
<?= $this->section('content')?>
<?php 
      if(is_array($event) && count($event)>=1)
      { ?>
        <section class="events">
			<div class="container">
			  <div class="row">
				<div class="col-md-4">
				   <h2 class="event-title">Events</h2>
	            </div>
	          </div>
	        <?php
	         $i=0; 
	         foreach ($event as $key => $value) 
	         { ?>
	            <div class="col-md-12">
				   <div class="row">
				      <div class="col-md-2">
				         <div class="event-date">
				            <h4><?php echo isset($value['event_date'])?$simple->str_to_only_date($value['event_date']):'' ?></h4>
				            <span><?php echo isset($value['event_date'])?$simple->str_to_only_mon_year($value['event_date']):'' ?></span>
				         </div>
				         <span class="event-time"><?php echo isset($value['event_time'])?$value['event_time']:'' ?></span>
				      </div>
				      <div class="col-md-10">
				         <div class="event-heading">
				            <h3><?php echo isset($value['event_title'])?$value['event_title']:'' ?></h3>
				            <p><?php echo isset($value['event_description'])?$value['event_description']:'' ?></p>
				         </div>
				         <div id="collapse<?php echo $i ?>" class="panel-collapse in collapse" aria-expanded="false" style="">
				            <div class="panel-body">
				               <div class="event-hilights">
				                  <h5>Event Highlights Photos</h5>
				               </div>
				               <?php  
				                 $first_image=$simple->fetch_images($value['event_id']);
                               
                                ?>
				             <?php 
				                if(is_array($first_image) && count($first_image)>=1)
				                { 
                                  ?>
                                    <div class="row" style="margin-bottom: 10px">
				                    <?php 
				                       foreach ($first_image as $k => $v) 
				                       	{ ?>
				                         <div class="col-md-4">
					                        <img src="<?php echo base_url() ?>/<?php echo $v['event_image_url'] ?>" class="img-fluid" alt="event-img" style="height: 250px;">
					                     </div>
				                    <?php } ?>
				                 </div>
				              <?php 
				                  } 

				              ?> 
				            </div>
				         </div>
				         <div class="panel-heading">
				            <h4 class="panel-title">
				               <a data-toggle="collapse" class="event-toggle collapsed" data-parent="#accordion" href="#collapse<?php echo $i ?>" aria-expanded="false">Show Details</a>
				            </h4>
				            <?php
				            if($value['event_report_file']!='')
				            { ?>	
				             <a href="<?php echo base_url() ?>/uploads/<?php echo $value['event_report_file'] ?>" target="_blank" class="btn btn-default btn-about" style="text-align: center;">Download Report</a>
                            <?php } ?>   

				         </div>
				      </div>
				   </div>
				   <hr class="event-underline">
	            </div>
	         <?php $i++; } ?>   
           </div>
        </section>      
    <?php } ?>      	
<?= $this->endSection('content')?>