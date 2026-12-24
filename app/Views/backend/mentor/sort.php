<!--  BEGIN CONTENT PART  -->
<div id="content" class="main-content">
  <div class="container">
    <div class="page-header">
      <div class="page-title">
        <h3>Mentor</h3>
        <div class="crumbs">
          <ul id="breadcrumbs" class="breadcrumb">
            <li><a href="#"><i class="flaticon-home-fill"></i></a></li>
            <li><a href="#">Mentor</a></li>
            <li class="active"><a href="#">Sort</a></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row" id="cancel-row">
      <input type="hidden" name="table_name" id="table_name" value="mentor">
       <div class="col-lg-12 layout-spacing">
                        <div class="statbox widget box box-shadow">
                            <div class="widget-header">
                                <div class="row">
                                    <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                                        <h4>Sort</h4>
                                    </div>           
                                </div>
                            </div>
                            <div class="widget-content widget-content-area">
                                <div class="container">

                                    <div class='parent ex-1'>
                                        <div class="row">
                                           <div class="col-sm-12">
                                            <div id='left-defaults' class='dragula'>
                                         <?php 
                                           foreach ($mentor as $key => $value) 
                                            { ?>
                                             
                                                    
                                                    <div class="media p-4 mb-4 d-md-flex d-block text-sm-left text-center">
                                                      
                                                     
                                                       <?php if($value['mentor_image']!='') { ?> 
                                                        <img alt="admin-profile" src="<?php echo base_url().'/'.$value['mentor_image'] ?>" class="img-fluid mr-sm-3 mb-2">
                                                        <?php } ?>
                                                        <div class="media-body">
                                                            <div class="d-xl-flex d-block justify-content-between">
                                                                <div class="">
                                                                    <h6 class=""><?php echo $value['mentor_name'] ?></h6>
                                                                    <input type="hidden" name="sort_field" value="<?php echo $value['mentor_id'] ?>"> 
                                                                    <p class="mb-3 mt-2"><?php echo $value['mentor_designation'] ?></p>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                    </div>


                                               

                                            <?php } ?>
                                               </div>
                                            </div> 
                                       
                                           <button class="btn btn-fill btn-fill-success mr-3 float-right" type="button" id="sort">Change Order</button>
                                          
                                            

                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    </div>
  </div>
</div>         