<?php 
namespace App\Controllers\backend;
use App\Controllers\BaseController;
use App\Models\backend\EventModel;
use App\Models\backend\EventimageModel;
use App\Libraries\Crud;
class Event extends BaseController 
{
	protected $crud;
	function __construct() 
    {    
    	$params = [
                    'table'       => 'sw_event', 
                    'table_title' => 'Event', 
                    'dev'         => false, 
                    'fields'      => $this->fields_options(), 
                    'base'        => base_url() . '/event', 
                ];
        $this->crud = new Crud($params, service('request'));
    	$this->event=new EventModel();
        $this->eventimage=new EventimageModel();       
    }
    public function add()
    {
        
        if($this->request->getMethod() == "post")
        {
             $data['event_title'] = $this->request->getVar('event_title');
            if (isset($_FILES['report'])) 
            {
                $target_path = "uploads/event/";
                $target_path = $target_path . md5(uniqid()) . $_FILES['report']['name'];
                move_uploaded_file($_FILES['report']['tmp_name'], $target_path);
                $data['event_report_file'] = $target_path;
            }
            $data['event_description'] = $this->request->getVar('event_description');
            $data['event_date'] = $this->request->getVar('event_date');
            $data['event_time'] = $this->request->getVar('event_time');
            $this->event->save($data);
            $id = $this->event->getInsertID();
            if($id!='')
            {
                if(isset($_FILES)) 
               { 
                 foreach($_FILES['event_image']['name'] as $key => $file)
                 {
                  
                      $params=[];
                      $target_path = "uploads/event/";
                      $params['event_id'] = $id; 
                      $target_path = $target_path . md5(uniqid()) . $file;
                      move_uploaded_file($_FILES['event_image']['tmp_name'][$key], $target_path);
                      $params['event_image_url'] = $target_path;
                      $params['event_image_name'] = $file;
                      $params['ip_address']=$_SERVER['REMOTE_ADDR'];
                     
                      $this->eventimage->save($params);
                    
                 
                 }
                 
                
               }
              $response = ['msg' =>"Event Added Successfully!", 'type' => 'success'];   
              echo json_encode($response);   
            }    
        }
        else
        {
           $title['page'] = 'Add Event';
           echo view('backend/layout/header',$title);
           echo view('backend/layout/sidebar');
           echo view('backend/event/add');
           echo view('backend/layout/footer');  

        } 
    }
    public function fields_options()
    {

        $fields = [];
        $fields['event_id']   = ['label' => 'ID'];
        $fields['event_title'] = ['label' => 'Event Title'];
        $fields['event_date'] = ['label' => 'Event Date'];
        $fields['event_time'] = ['label' => 'Event Time'];
        return $fields;
    }
    public function list() 
     {
        $title['page'] = 'List Event';
        $page = 1;
        if (isset($_GET['page'])) {
            $page = (int)$_GET['page'];
            $page = max(1, $page);
        }
        //$data['title'] = $this->crud->getTableTitle();
        $per_page      = 10;
        $columns = [
            'event_title','event_date','event_time'
       

        ];
        $where = null;
        $order = [['event_id', 'DESC']];
        $data['table'] = $this->crud->view($page, $per_page, $columns, $where, $order);
        echo view('backend/layout/header',$title);
        echo view('backend/layout/sidebar');
        echo view('backend/common/index', $data);
        echo view('backend/layout/footer');
    }
    public function view()
    {
        $title['page'] = 'View Event';
        $id = $this->request->getVar('id');
        

        if ($id != '') 
        {
            $data['event'] = $this->event->find($id);
            $data['eventimage'] = $this->eventimage->where('event_id',$id)->findAll();
            echo view('backend/layout/header', $title);
            echo view('backend/layout/sidebar');
            echo view('backend/event/view',$data);
            echo view('backend/layout/footer');
        } 
        else 
        {
            return redirect()->to(base_url() . '/dashboard');
        }
    }
    public function edit()
    {
        $title['page'] = 'View Event';
        $id = $this->request->getVar('id');
        

        if ($id != '') 
        {
            $data['event'] = $this->event->find($id);
            $data['eventimage'] = $this->eventimage->where('event_id',$id)->findAll();
            echo view('backend/layout/header', $title);
            echo view('backend/layout/sidebar');
            echo view('backend/event/edit',$data);
            echo view('backend/layout/footer');
        } 
        else 
        {
            return redirect()->to(base_url() . '/dashboard');
        }
    }
    public function update()
    {
        if($this->request->getMethod() == "post") 
        {
           $event_id = $this->request->getVar('event_id');
           $data['event_title'] = $this->request->getVar('event_title');
           $file_id = $this->request->getVar('event_image_id');
            if (isset($_FILES['report'])) 
            {
                $target_path = "uploads/event/";
                $target_path = $target_path . md5(uniqid()) . $_FILES['report']['name'];
                move_uploaded_file($_FILES['report']['tmp_name'], $target_path);
                $data['event_report_file'] = $target_path;
            }
            $data['event_description'] = $this->request->getVar('event_description');
            $data['event_date'] = $this->request->getVar('event_date');
            $data['event_time'] = $this->request->getVar('event_time');
            $result=$this->event->update($event_id,$data);
            if($result!='')
            {
               $fetch_all_ids=$this->event->fetch_image_id($event_id);
               foreach ($fetch_all_ids as $key => $value) 
               {
                   $fetch_all_ids[$key]=$value['event_image_id'];
               }
               if(is_array($file_id))
                { 
                 $diff_result = array_diff($fetch_all_ids, $file_id);
                 if($diff_result)
                 {
                    foreach ($diff_result as $key => $value) 
                    {
                      
                      $this->eventimage->delete($value);
                    }
                    // Loop Start 

                 } // Main Loop
                }
                if(isset($_FILES['event_image'])!='') 
                 { 
                   if(count($_FILES['event_image'])>=1)
                   { 
                     foreach($_FILES['event_image']['name'] as $key => $file)
                     {
                      
                          $params=[];
                          $target_path = "uploads/event/";
                          $params['event_id'] = $event_id; 
                          $target_path = $target_path . md5(uniqid()) . $file;
                          move_uploaded_file($_FILES['event_image']['tmp_name'][$key], $target_path);
                          $params['event_image_url'] = $target_path;
                          $params['event_image_name'] = $file;
                          $params['ip_address']=$_SERVER['REMOTE_ADDR'];
                         
                          $this->eventimage->save($params);
                        
                     
                     }
                    }
                  
                } 

            }
             $response = ['msg' => 'Event updated successfully!', 'type' => 'success'];
             echo json_encode($response);    
        }    
    }

}    