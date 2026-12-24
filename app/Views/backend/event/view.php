<!--  BEGIN CONTENT PART  -->
<div id="content" class="main-content">
  <div class="container">
    <div class="page-header">
      <div class="page-title">
        <h3>Event</h3>
        <div class="crumbs">
          <ul id="breadcrumbs" class="breadcrumb">
            <li><a href="#"><i class="flaticon-home-fill"></i></a></li>
            <li><a href="#">Event</a></li>
            <li class="active"><a href="#">View</a></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-12 layout-spacing col-md-12">
        <form class="needs-validation general-info" novalidate id="form">
            <input type="hidden" id="id" name="id" value="<?php echo $event['event_id'] ?>">
            <div class="info">
                <div class="card card-theme">
                    <div class="card-heading">
                        <div class="portlet-title portlet-warning d-flex justify-content-between">
                            <div class="caption  align-self-center">
                               <h4 class="card-title"> <span class="caption-subject text-uppercase white ml-1"> <i class="fab fa-product-hunt"></i> View Event</span></h4>
                            </div>
                            <div class="actions align-self-center">
                                
                                


                                <a class="btn btn-fill btn-fill-warning mr-2" href="<?php echo base_url(); ?>/event/list"> <i class="fa fa-list"></i> List Event</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                      <div class="row mb-5 post-content">
                                            <div class="col-md-6 order-md-0 order-1">
                                               
                                                <p class="post-text"><label>Event Title :</label> <?php echo $event['event_title']?></p>
                                                <p class="post-text"><label>Event Description :</label> <?php echo $event['event_description']?></p>
                                                <p class="post-text"><label>Event Date :</label> <?php echo $event['event_date']?></p>
                                                <p class="post-text"><label>Event Time :</label> <?php echo $event['event_time']?></p>
                                                
                                               
                                            </div>
                                             <?php if(is_array($eventimage) && sizeof($eventimage)>1) { ?>
                                             
                                             <div class="popup-gallery col-md-6 ">
                                               <p class="post-text">Event Image</p>
                                             <?php
                                             foreach ($eventimage as $key => $value) 
                                              { ?>
                                              <a href="<?php echo base_url().'/'.$value['event_image_url'] ?>" class="mr-0" title="<?php echo $value['event_image_name'] ?>">
                                                  <img alt="image-gallery" src="<?php echo base_url().'/'.$value['event_image_url'] ?>" class="mr-0" width="130" height="100">
                                              </a>
                                             <?php } ?>
                                          </div>
                                          <?php } ?>
                      </div>
                    </div>  
                </div>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!--  END CONTENT PART  -->
</div>
<!-- END MAIN CONTAINER -->  
                     