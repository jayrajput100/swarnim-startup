<!--  BEGIN CONTENT PART  -->
<div id="content" class="main-content">
  <div class="container">
    <div class="page-header">
      <div class="page-title">
        <h3>Video Gallery</h3>
        <div class="crumbs">
          <ul id="breadcrumbs" class="breadcrumb">
            <li><a href="#"><i class="flaticon-home-fill"></i></a></li>
            <li><a href="#">Video Gallery</a></li>
            <li class="active"><a href="#">Update</a></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-12 layout-spacing col-md-12">
        <form class="needs-validation general-info" novalidate id="form">
            <input type="hidden" id="action" name="action" value="video/update">
            <input type="hidden" id="video_id" name="video_id" value="<?php echo $video['video_id'] ?>">
            <div class="info">
                <div class="card card-theme">
                    <div class="card-heading">
                        <div class="portlet-title portlet-warning d-flex justify-content-between">
                            <div class="caption  align-self-center">
                               <h4 class="card-title"> <span class="caption-subject text-uppercase white ml-1"> <i class="fab fa-product-hunt"></i> Update Video Gallery</span></h4>
                            </div>
                            <div class="actions align-self-center">
                                <a class="btn btn-fill btn-fill-warning mr-2" href="<?php echo base_url(); ?>/video/list"> <i class="fa fa-list"></i> List Video Gallery</a>
                            </div>
                        </div>
                    </div>
                                    
                    <div class="card-body">
                        <div class="form-row">
                          <div class="col-md-12 mb-2">
                            <label for="validationCustom01">Video Gallery Name </label>
                            <input type="text" class="form-control" id="validationCustom01" placeholder="Video Gallery Name"  required name="video_name" id="video_name" value="<?php echo $video['video_name'] ?>">
                            <div class="invalid-feedback">
                              Please provide a valid Video Gallery Name.
                            </div>
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="col-md-12 mb-2">
                            <label for="validationCustom01">Video Gallery URL </label>
                            <input type="text" class="form-control" id="validationCustom01" placeholder="Video Gallery URL"  required name="video_url" id="video_url" value="<?php echo $video['video_url'] ?>">
                            <div class="invalid-feedback">
                              Please provide a valid Video Gallery URL.
                            </div>
                          </div>
                        </div>
                        
                    </div>  
                    <div class="card-footer">
                        <button class="btn btn-fill btn-fill-success mr-3 float-right" type="submit">Update</button>
                        <button class="btn btn-fill btn-fill-warning mr-3 float-right" type="reset">Cancel</button>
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