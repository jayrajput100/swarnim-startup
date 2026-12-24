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
        $data['event']=$this->event->findAll(10);
        $i=0;
        foreach ($data['event'] as $key => $value) 
        {
            if($key>0)
            {
              
                $data['event_second_part'][]=$value;
            }    
             
        }
        
        $data['event_second_part']=array_chunk($data['event_second_part'], 2);
        $data['media']=$this->media->orderBy('media_order', 'asc')->findAll(5);
        $data['award']=$this->award->orderBy('award_order', 'asc')->findAll();
       /* echo "<pre>";
        print_r($data['event_second_part']);
        echo "</pre>";*/
        echo view('frontend/home_page',$data);
        //print_r($data);
    }
    public function offerings()
    {
        $data['page'] = 'OFFERINGS';    
        $data['title']="OFFERINGS";
        $data['class_name']="about_bg";
        echo view('frontend/offering',$data);
    }
    public function incubates()
    {
        $data['page'] = 'INCUBATEES';    
        $data['title']="INCUBATEES";
        $data['class_name']="incubates_bg";
        echo view('frontend/incubates',$data);
    }
    public function recognition()
    {
        $data['page'] = 'RECOGNITION';    
        $data['title']="RECOGNITION";
        $data['class_name']="recognition_bg";
        echo view('frontend/recognition',$data);
    }
    public function startup()
    {
        $data['page'] = 'STARTUP ECOSYSTEM AT SIC';    
        $data['title']="STARTUP ECOSYSTEM AT SIC";
        $data['class_name']="startup_bg";
        echo view('frontend/startup',$data);
    }
    public function team()
    {
        $data['page'] = 'TEAM';    
        $data['title']="TEAM";
        $data['class_name']="team_bg";
        $data['team']=array_chunk($this->team->orderBy('team_order', 'asc')->findAll(),3);
        echo view('frontend/team',$data);
    }
    public function mentor()
    {
        $data['page'] = 'MENTORS';    
        $data['title']="MENTORS";
        $data['class_name']="mentor_bg";
        $data['mentor']=array_chunk($this->mentor->orderBy('mentor_order', 'asc')->findAll(),3);
        echo view('frontend/mentor',$data);
    }
    public function industry()
    {
        $data['page'] = 'INDUSTRY LINKAGES';    
        $data['title']="INDUSTRY LINKAGES";
        $data['class_name']="industry_bg";
        $data['industry']=array_chunk($this->industry->orderBy('industry_order', 'asc')->findAll(),4);
        echo view('frontend/industry',$data);
    }
    public function sic()
    {
        $data['page'] = 'SIC LEADERS';    
        $data['title']="SIC LEADERS";
        $data['class_name']="sic_bg";
        $data['sic']=array_chunk($this->sic->orderBy('sic_order', 'asc')->findAll(),4);
        echo view('frontend/sic',$data);
    }
    public function contact()
    {
        $data['page'] = 'Contact US';    
        $data['title']="Contact US";
        $data['class_name']="contact_bg";
        //$data['sic']=array_chunk($this->sic->orderBy('sic_order', 'asc')->findAll(),4);
        echo view('frontend/contact',$data);
    }
    public function all_press()
    {
        $data['page'] = 'Press Gallery';    
        $data['title']="Press Gallery";
        $data['class_name']="press_bg";
        //$data['media']=array_chunk($this->media->orderBy('media_order', 'asc')->findAll(),3);
        $data['media']=$this->media->orderBy('media_order', 'asc')->findAll(); 
        echo view('frontend/all_press',$data);  
    }
    public function all_event()
    {
        $data['page'] = 'Events';    
        $data['title']="Events";
        $data['class_name']="event_bg";
        $data['event']=$this->event->orderBy('event_id', 'desc')->findAll(); 
        echo view('frontend/all_event',$data);  
    }
     public function all_award()
    {
        $data['page'] = 'Awards & Achievements';    
        $data['title']="Awards & Achievements";
        $data['class_name']="about_bg";
        //$data['media']=array_chunk($this->media->orderBy('media_order', 'asc')->findAll(),3);
        $data['award']=$this->award->orderBy('award_order', 'asc')->findAll(); 
        echo view('frontend/all_award',$data);  
    }
    public function apply_now()
    {
        $data['page'] = 'PRE-INCUBATION';    
        $data['title']="PRE-INCUBATION";
        $data['class_name']="mentor_bg";
        echo view('frontend/apply_now',$data);   

    }
     


}     