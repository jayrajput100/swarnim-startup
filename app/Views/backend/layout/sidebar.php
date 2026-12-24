<!--  BEGIN MAIN CONTAINER  -->
<div class="main-container" id="container">
<div class="overlay"></div>
<div class="cs-overlay"></div>
<!--  BEGIN SIDEBAR  -->
<div class="sidebar-wrapper sidebar-theme">
  <div id="dismiss" class="d-lg-none"><i class="flaticon-cancel-12"></i></div>
  <nav id="sidebar">
    <ul class="navbar-nav theme-brand flex-row  d-none d-lg-flex">
      <li class="nav-item ">
        <a href="#" >
        <img src="<?php echo base_url(); ?>/theme/assets/img/logo1.png" class="img-fluid" alt="logo" width="100px" style="margin-left:65px;height: 110px;padding-bottom: 5px;padding-top: 5px;">
        </a>
        
      </li>
      
    </ul>
    <?php
          $uri = service('uri');
          $segment1 = $uri->getSegment(1);
          $segment2 = $uri->getSegment(2);
          $combine_segment =$segment1.'/'.$segment2;
          ?> 
    <ul class="list-unstyled menu-categories" id="accordionExample">
      <li class="menu <?php echo ($segment1 =="dashboard")?'active':'' ?>" >
        <a href="<?php echo base_url(); ?>/dashboard"  class="dropdown-toggle">
          <div class="">
            <i class="flaticon-computer-6 ml-3"></i>
            <span>Dashboard</span>
          </div>
          <div>
            <span class="badge badge-pill badge-secondary mr-2"></span>
          </div>
        </a>
      </li>
      
      <li class="menu">
        <a href="#team" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
          <div class="">
            <i class="flaticon-user-8"></i>
            <span>Team</span>
          </div>
          <div>
            <i class="flaticon-right-arrow"></i>
          </div>
        </a>
        <ul class="collapse submenu list-unstyled <?php echo ($segment1 =="team" )?'collapse show':'' ?>" id="team" data-parent="#accordionExample">
          <li <?php echo ($combine_segment=="team/add")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/team/add"> Add Team </a>
          </li>
          <li <?php echo ($combine_segment=="team/list")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/team/list"> List Team </a>
          </li>
         
         
        </ul>
      </li>
      <li class="menu">
        <a href="#Media" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
          <div class="">
            <i class="flaticon-plus-file"></i>
            <span>Press Gallery</span>
          </div>
          <div>
            <i class="flaticon-right-arrow"></i>
          </div>
        </a>
        <ul class="collapse submenu list-unstyled <?php echo ($segment1 =="media")?'collapse show':'' ?>" id="Media" data-parent="#accordionExample">
          <li <?php echo ($combine_segment=="media/add")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/media/add"> Add Press Gallery </a>
          </li>
          <li <?php echo ($combine_segment=="media/list")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/media/list"> List Press Gallery </a>
          </li>
        </ul>
      </li>
      <li class="menu">
        <a href="#Video" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
          <div class="">
            <i class="flaticon-video-fill"></i>
            <span>Video Gallery</span>
          </div>
          <div>
            <i class="flaticon-right-arrow"></i>
          </div>
        </a>
        <ul class="collapse submenu list-unstyled <?php echo ($segment1 =="video")?'collapse show':'' ?>" id="Video" data-parent="#accordionExample">
          <li <?php echo ($combine_segment=="media/add")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/video/add"> Add Video Gallery </a>
          </li>
          <li <?php echo ($combine_segment=="media/list")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/video/list"> List Video Gallery </a>
          </li>
        </ul>
      </li>
      <li class="menu">
        <a href="#Awards" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
          <div class="">
            <i class="flaticon-cup"></i>
            <span>Awards</span>
          </div>
          <div>
            <i class="flaticon-right-arrow"></i>
          </div>
        </a>
        <ul class="collapse submenu list-unstyled <?php echo ($segment1 =="award")?'collapse show':'' ?>" id="Awards" data-parent="#accordionExample">
          <li <?php echo ($combine_segment=="award/add")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/award/add"> Add Awards </a>
          </li>
          <li <?php echo ($combine_segment=="award/list")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/award/list"> List Awards </a>
          </li>
        </ul>
      </li>
      <li class="menu">
        <a href="#Mentors" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
          <div class="">
            <i class="flaticon-user-group"></i>
            <span>Mentors</span>
          </div>
          <div>
            <i class="flaticon-right-arrow"></i>
          </div>
        </a>
        <ul class="collapse submenu list-unstyled <?php echo ($segment1 =="mentor")?'collapse show':'' ?>" id="Mentors" data-parent="#accordionExample">
          <li <?php echo ($combine_segment=="mentor/add")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/mentor/add"> Add Mentors </a>
          </li>
          <li <?php echo ($combine_segment=="mentor/list")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/mentor/list"> List Mentors </a>
          </li>
        </ul>
      </li>
      <li class="menu">
        <a href="#SIC" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
          <div class="">
            <i class="flaticon-user-1"></i>
            <span>SIC Leaders</span>
          </div>
          <div>
            <i class="flaticon-right-arrow"></i>
          </div>
        </a>
        <ul class="collapse submenu list-unstyled <?php echo ($segment1 =="sic")?'collapse show':'' ?>" id="SIC" data-parent="#accordionExample" >
           <li <?php echo ($combine_segment=="sic/add")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/sic/add"> Add SIC Leaders </a>
          </li>
          <li <?php echo ($combine_segment=="sic/list")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/sic/list"> List SIC Leaders </a>
          </li>
         
        </ul>
      </li>
      <li class="menu">
        <a href="#Industry" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
          <div class="">
            <i class="flaticon-building"></i>
            <span>Industry Link Layers</span>
          </div>
          <div>
            <i class="flaticon-right-arrow"></i>
          </div>
        </a>
        <ul class="collapse submenu list-unstyled <?php echo ($segment1 =="industry")?'collapse show':'' ?>" id="Industry" data-parent="#accordionExample" >
           <li <?php echo ($combine_segment=="industry/add")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/industry/add"> Add Industry Link Layers </a>
          </li>
          <li <?php echo ($combine_segment=="industry/list")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/industry/list"> List Industry Link Layers </a>
          </li>
         
        </ul>
      </li>
      <li class="menu">
        <a href="#Event" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
          <div class="">
            <i class="flaticon-spinner-4"></i>
            <span>Events</span>
          </div>
          <div>
            <i class="flaticon-right-arrow"></i>
          </div>
        </a>
        <ul class="collapse submenu list-unstyled <?php echo ($segment1 =="event")?'collapse show':'' ?>" id="Event" data-parent="#accordionExample" >
           <li <?php echo ($combine_segment=="event/add")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/event/add"> Add Events </a>
          </li>
          <li <?php echo ($combine_segment=="event/list")?'class="active"':'' ?>>
            <a href="<?php echo base_url(); ?>/event/list"> List Events </a>
          </li>
         
        </ul>
      </li>
      <li class="menu">
        <a href="<?php echo base_url(); ?>/logout"  class="dropdown-toggle">
          <div class="">
            <i class="flaticon-log"></i>
            <span>Log Out</span>
          </div>
        </a>
      </li>
    </ul>
  </nav>
</div>
<!--  END SIDEBAR  -->