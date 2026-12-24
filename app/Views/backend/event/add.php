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
            <li class="active"><a href="#">Add</a></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-12 layout-spacing col-md-12">
        <form class="needs-validation general-info" novalidate id="form" enctype="multipart/form-data">
            <input type="hidden" id="action" name="action" value="event/add">
            <div class="info">
                <div class="card card-theme">
                    <div class="card-heading">
                        <div class="portlet-title portlet-warning d-flex justify-content-between">
                            <div class="caption  align-self-center">
                               <h4 class="card-title"> <span class="caption-subject text-uppercase white ml-1"> <i class="fa fa-plus"></i> Add Event</span></h4>
                            </div>
                            <div class="actions align-self-center">
                                <a class="btn btn-fill btn-fill-warning mr-2" href="<?php echo base_url(); ?>/event/list"> <i class="fa fa-list"></i> List Event</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-row">
                          <div class="col-md-12 mb-2">
                            <label for="validationCustom01">Event Title </label>
                            <input type="text" class="form-control" id="validationCustom01" placeholder="Event Title"  required name="event_title" id="event_title">
                            <div class="invalid-feedback">
                              Please provide a valid Event Title.
                            </div>
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="col-md-12 mb-2">
                            <label for="validationCustom01">Event Description</label>
                            <textarea class="form-control summernote" rows="3" cols="5" name="event_description" required></textarea>
                            <div class="invalid-feedback">
                              Please provide a valid Event Title.
                            </div>
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="col-md-12 mb-2">
                             <label for="validationCustom01">Event Images</label>
                             <input style="display:none;" type="file" name="vpb-data-file" id="vpb-data-file" onchange="vpb_image_preview(this)" multiple="multiple" />
                          
                             <div class="row" align="center" id="vpb-display-preview"></div>    
                          </div>
                          <div align="center">
                          <br/>
                           <span class="vpb_browse_file btn btn-primary" onclick="document.getElementById('vpb-data-file').click();">Click here</span>
                            <span onClick="vpb_upload_previewed_files();" class="vpb_pagination_button_clicked">For  Upload</span> <!-- Upload File Button -->
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="col-md-6 mb-2">
                            <label for="validationCustom01">Event Date</label>
                            <input type="text" class="form-control" id="startDate" name="event_date" required>
                            <div class="invalid-feedback">
                              Please provide a valid Event Date.
                            </div>
                          </div>
                          <div class="col-md-6 mb-2">
                            <label for="validationCustom01">Event Time</label>
                           <input type="text" class="form-control timepicker mb-5" name="event_time" required>
                            <div class="invalid-feedback">
                              Please provide a valid Event Time.
                            </div>
                          </div>
                        </div>
                       <div class="form-row">
                          <div class="col-md-12 mb-2">
                            <label for="validationCustom01">Event Report</label>
                            <div class="ml-md-5 pr-md-4">
                              <input type="file" id="report" class="dropify" data-default-file="" data-max-file-size="1M" name="event_report" />
                              <p class="mt-2"><i class="flaticon-cloud-upload mr-1"></i> Upload Event Report</p>
                            </div>
                          </div>
                        </div>

                    </div>  
                    <div class="card-footer">
                        <button class="btn btn-fill btn-fill-success mr-3 float-right" type="submit">Save</button>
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