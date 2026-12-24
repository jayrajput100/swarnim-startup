<?php 
namespace App\Controllers\backend;
use App\Controllers\BaseController;
use App\Models\backend\TeamModel;
use App\Libraries\Crud;
class Team extends BaseController 
{
	protected $crud;
	function __construct() 
    {    
    	$params = [
                    'table'       => 'sw_team', 
                    'table_title' => 'Team', 
                    'dev'         => false, 
                    'fields'      => $this->fields_options(), 
                    'base'        => base_url() . '/team', 
                ];
        $this->crud = new Crud($params, service('request'));
    	$this->team=new TeamModel();       
    }
    public function add() 
    {
    	  $title['page'] = 'Add Team';
    	  // post Method
    	  if($this->request->getMethod() == "post") 
          {
            $data['team_name'] = $this->request->getVar('team_name');
            $data['team_department'] = $this->request->getVar('team_department');
            if (isset($_FILES['file'])) {
                $target_path = "uploads/team/";
                $target_path = $target_path . md5(uniqid()) . $_FILES['file']['name'];
                move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
                $data['team_image'] = $target_path;
            }
            $data['team_designation'] = $this->request->getVar('team_designation');
            $data['ip_address']=$_SERVER['REMOTE_ADDR'];
            $this->team->save($data);
            $response = ['msg' => 'Team Added Successfully!', 'type' => 'success'];
            echo json_encode($response);
          }
          else
          {
          	echo view('backend/layout/header',$title);
            echo view('backend/layout/sidebar');
            echo view('backend/team/add');
            echo view('backend/layout/footer');

          }	
    }
   public function fields_options()
   {

        $fields = [];
        $fields['team_id']   = ['label' => 'ID'];
        $fields['team_name'] = ['label' => 'Team Name'];
        $fields['team_department'] = ['label' => 'Team Department']; 
        $fields['team_designation'] = ['label' => 'Team Designation']; 
        return $fields;
    }
    public function list()
    {
        $title['page'] = 'List Team';
        $page = 1;
        if (isset($_GET['page'])) {
            $page = (int)$_GET['page'];
            $page = max(1, $page);
        }
        $data['title'] = $this->crud->getTableTitle();
        $per_page = 10;
        $columns = [
            'team_name',
        [
         'label' => 'Team Image',
         'callback' => 'callback_featured_team_image',
         'search' => 'team_image',
         'search_field_type' => 'text'
        ],'team_department','team_designation'

        ];
        $where = null;
        $order = [['team_order', 'ASC']];
        $data['table'] = $this->crud->view($page, $per_page, $columns, $where, $order);
        echo view('backend/layout/header', $title);
        echo view('backend/layout/sidebar');
        echo view('backend/common/index', $data);
        echo view('backend/layout/footer');
    }
    public function view()
    {
    	$title['page'] = 'View Team';
        $id = $this->request->getVar('id');
        

        if ($id != '') 
        {
            $data['team'] = $this->team->find($id);
            echo view('backend/layout/header', $title);
            echo view('backend/layout/sidebar');
            echo view('backend/team/view',$data);
            echo view('backend/layout/footer');
        } 
        else 
        {
            return redirect()->to(base_url() . '/dashboard');
        }
    }
    public function edit() 
    {
        $title['page'] = 'Edit Team';
        $id = $this->request->getVar('id');
        if ($id != '') 
	    {
	          $data['team'] = $this->team->find($id);
	          echo view('backend/layout/header', $title);
	          echo view('backend/layout/sidebar');
	          echo view('backend/team/edit',$data);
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
        	$id = $this->request->getVar('team_id');
            $data['team_name'] = $this->request->getVar('team_name');
            $data['team_department'] = $this->request->getVar('team_department');
            if (isset($_FILES['file'])) {
                $target_path = "uploads/team/";
                $target_path = $target_path . md5(uniqid()) . $_FILES['file']['name'];
                move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
                $data['team_image'] = $target_path;
            }
            $data['team_designation'] = $this->request->getVar('team_designation');
            $this->team->update($id,$data);
            $response = ['msg' => 'Team updated successfully!', 'type' => 'success'];
            echo json_encode($response);

        }
    }
    public function sort()
    {
    	$title['page'] = 'Sort Team';
    	$data['team'] = $this->team->orderBy('team_order', 'asc')->findAll();
    	echo view('backend/layout/header', $title);
	    echo view('backend/layout/sidebar');
	    echo view('backend/team/sort',$data);
	    echo view('backend/layout/footer');

    }


}	