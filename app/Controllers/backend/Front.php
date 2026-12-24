<?php 
namespace App\Controllers\frontend;
use App\Controllers\BaseController;
use App\Models\backend\AdminModel;
use App\Models\backend\CrudModel;
use App\Models\backend\TeamModel;
use App\Models\backend\MediaModel;
use App\Models\backend\AwardModel;
use App\Models\backend\MentorModel;
use App\Models\backend\SicModel;
use App\Models\backend\IndustryModel;
use App\Models\backend\EventModel;
class Front extends BaseController 
{   
    function __construct() 
    {
        $this->team=new TeamModel();
        $this->media=new MediaModel();
        $this->award=new AwardModel();
        $this->mentor=new MentorModel(); 
        $this->sic=new SicModel();  
        $this->industry=new IndustryModel();
        $this->event=new EventModel(); 
    }
    public function index()
    {
    	$data['page'] = 'Home Page';
        $data['event']=$this->event->findAll(); 
        //echo view('frontend/home_page',$data);
        print_r($data);
    }

}     