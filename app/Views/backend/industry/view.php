<!--  BEGIN CONTENT PART  -->
<div id="content" class="main-content">
  <div class="container">
    <div class="page-header">
      <div class="page-title">
        <h3>Industry Link Layer</h3>
        <div class="crumbs">
          <ul id="breadcrumbs" class="breadcrumb">
            <li><a href="#"><i class="flaticon-home-fill"></i></a></li>
            <li><a href="#">Industry Link Layer</a></li>
            <li class="active"><a href="#">View</a></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-12 layout-spacing col-md-12">
        <form class="needs-validation general-info" novalidate id="form">
            <input type="hidden" id="id" name="id" value="<?php echo $industry['industry_id'] ?>">
            <div class="info">
                <div class="card card-theme">
                    <div class="card-heading">
                        <div class="portlet-title portlet-warning d-flex justify-content-between">
                            <div class="caption  align-self-center">
                               <h4 class="card-title"> <span class="caption-subject text-uppercase white ml-1"> <i class="fab fa-product-hunt"></i> View Industry Link Layer</span></h4>
                            </div>
                            <div class="actions align-self-center">
                                
                                


                                <a class="btn btn-fill btn-fill-warning mr-2" href="<?php echo base_url(); ?>/industry/list"> <i class="fa fa-list"></i> List Industry Link Layer</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                      <div class="row mb-5 post-content">
                                            <div class="col-md-6 order-md-0 order-1">
                                               
                                                <p class="post-text"><label>Industry Link Layer Name :</label> <?php echo $industry['industry_name']?></p>
                                                
                                               
                                            </div>
                                             <?php if($industry['industry_image']!='') { ?>
                                             <div class="simple col-md-6">
                                                <p class="mb-5 s-text"><label>Industry Link Layer Image :</label>
                                                  </p>
                                                <a class="image-popup-vertical-fit" href="<?php echo base_url().'/'.$industry['industry_image'] ?>">
                                                    <img alt="image-gallery" src="<?php echo base_url().'/'.$industry['industry_image'] ?>" class="img-fluid mb-4" width="150" height="100" >
                                                </a>
                                                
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
                     