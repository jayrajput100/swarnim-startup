<?= $this->extend('frontend/front_template')?>
<!--  BEGIN MAIN CONTAINER  -->
<?= $this->section('content')?>
<style>
    h4{
        color:#2751A9;
    }
</style>
<section class="welcome_about" style="background-color: #fff">
   <div class="container">
      <div class="row">
        <div class="col-md-12">
         <div class="teacher-profile_block qualification_detaile">
			<h4>Steps for Pre-Incubation process:</h4>
			 <p><strong>1. Fill up the online form & submit</strong>  <a href="https://forms.gle/t6FMjSZHC85wJXyb9">Form Here</a>
              <br/>(The application will be screened on basis of your idea description)</p>
             <p><strong>2. Send in presentation/Video in a Pre-defined format.</strong>  
              <br/>(Submit your idea in provided ppt format “Pitch ppt”, mail it on user@example.com , we will review it and if shortlisted you will be called for next round)</p>
              <div style="text-align: left;">
                     <a href="https://www.swarrnim.edu.in/Pitch-converted.pdf" target="_blank" class="btn btn-default btn-about" style="text-align: center;">Download Sample</a>
              </div>
              <p><strong>3. Walk in for pitching in the final round.</strong><br>
                 (On basis of your pitching, jury will vote and making necessary decision related to incubation)
              </p>
              <p><strong>Criteria of Rating:</strong></p>
              <ul style="color: BLACK;">

			<li><strong>-</strong> Idea</li>
			<li><strong>-</strong> Team/Leadership</li>
			<li><strong>-</strong> Innovation</li>
			<li><strong>-</strong> Feasibility</li>
			<li><strong>-</strong> Market Assessment</li>
			<li><strong>-</strong> Value to Society</li>
			<li><strong>-</strong> Commercial viability</li>
			<li><strong>-</strong> Implementation</li>

			</ul>
            <p><strong>4. Final decision for incubation and providing necessary supports as required and feasible looking towards projects.</strong></p>
		 </div> 	
        </div> 
      </div>
   </div>
</section>      

<?= $this->endSection('content')?>