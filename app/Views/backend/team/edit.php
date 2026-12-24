<!--  BEGIN CONTENT PART  -->
<div id="content" class="main-content">
  <div class="container">
    <div class="page-header">
      <div class="page-title">
        <h3>Team</h3>
        <div class="crumbs">
          <ul id="breadcrumbs" class="breadcrumb">
            <li><a href="#"><i class="flaticon-home-fill"></i></a></li>
            <li><a href="#">Team</a></li>
            <li class="active"><a href="#">Update</a></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-12 layout-spacing col-md-12">
        <form class="needs-validation general-info" novalidate id="form">
            <input type="hidden" id="action" name="action" value="team/update">
            <input type="hidden" id="team_id" name="team_id" value="<?php echo $team['team_id'] ?>">
            <div class="info">
                <div class="card card-theme">
                    <div class="card-heading">
                        <div class="portlet-title portlet-warning d-flex justify-content-between">
                            <div class="caption  align-self-center">
                               <h4 class="card-title"> <span class="caption-subject text-uppercase white ml-1"> <i class="fab fa-product-hunt"></i> Update Team</span></h4>
                            </div>
                            <div class="actions align-self-center">
                                <a class="btn btn-fill btn-fill-warning mr-2" href="<?php echo base_url(); ?>/team/list"> <i class="fa fa-list"></i> List Team</a>
                            </div>
                        </div>
                    </div>
                                    
                    <div class="card-body">
                        <div class="form-row">
                          <div class="col-md-12 mb-2">
                            <label for="validationCustom01">Team Name </label>
                            <input type="text" class="form-control" id="validationCustom01" placeholder="Team Name"  required name="team_name" id="team_name" value="<?php echo $team['team_name'] ?>">
                            <div class="invalid-feedback">
                              Please provide a valid Team Name.
                            </div>
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="col-md-12 mb-2">
                            <label for="validationCustom01">Team Department </label>
                             <input type="text" class="form-control" id="validationCustom01" placeholder="Team Department"  required name="team_department" id="team_department " value="<?php echo $team['team_department'] ?>">
                               <div class="invalid-feedback">
                                Please provide a valid Team Department.
                              </div>
                            </div>
                        </div>
                        <div class="form-row">
                          <div class="col-md-12 mb-2">
                            <label for="validationCustom01">Team Image</label>
                            <div class="ml-md-5 pr-md-4">
                               <input type="file" id="file" class="dropify" data-default-file="<?php echo base_url().'/'.$team['team_image'] ?>" data-max-file-size="1M" name="team_image" />
                              <p class="mt-2"><i class="flaticon-cloud-upload mr-1"></i> Upload Team Image</p>
                            </div>
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="col-md-12 mb-2">
                            <label for="validationCustom01">Team Designation </label>
                             <input type="text" class="form-control" id="validationCustom01" placeholder="Team Designation"   name="team_designation" id="team_designation" value="<?php echo $team['team_designation'] ?>">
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