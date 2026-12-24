<?php 
namespace App\Controllers\backend;
use App\Controllers\BaseController;
use App\Models\backend\AwardModel;
use App\Libraries\Crud;
class Award extends BaseController 
{   
	protected $crud;
    function __construct() 
    {   
    	$params = [
                    'table'       => 'sw_award', 
                    'table_title' => 'Award', 
                    'dev'         => false, 
                    'fields'      => $this->fields_options(), 
                    'base'        => base_url() . '/award', 
                ];
        $this->crud = new Crud($params, service('request'));
    	$this->award=new AwardModel();   
    }	
	public function add()
	{
		 $title['page'] = 'Add Award';
    	  // post Method
    	  if($this->request->getMethod() == "post") 
          {
          	 $data['award_name'] = $this->request->getVar('award_name');
          	 if (isset($_FILES['file'])) 
          	 {
                $target_path = "uploads/award/";
                $target_path = $target_path . md5(uniqid()) . $_FILES['file']['name'];
                move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
                $data['award_image'] = $target_path;
            }
            $data['ip_address']=$_SERVER['REMOTE_ADDR'];
            $this->award->save($data);
            $response = ['msg' => 'Award Added Successfully!', 'type' => 'success'];
            echo json_encode($response);
          }
          else
          {
          	echo view('backend/layout/header',$title);
            echo view('backend/layout/sidebar');
            echo view('backend/award/add');
            echo view('backend/layout/footer');
          }	
	}
	public function fields_options()
    {

        $fields = [];
        $fields['award_id']   = ['label' => 'ID'];
        $fields['award_name'] = ['label' => 'Award Name'];
        return $fields;
    }
     public function list()
    {
        $title['page'] = 'List Award';
        $page = 1;
        if (isset($_GET['page'])) {
            $page = (int)$_GET['page'];
            $page = max(1, $page);
        }
        $data['title'] = $this->crud->getTableTitle();
        $per_page = 10;
        $columns = [
            'award_name',
        [
         'label' => 'Award Image',
         'callback' => 'callback_featured_award_image',
         'search' => 'award_image',
         'search_field_type' => 'text'
        ]

        ];
        $where = null;
        $order = [['award_order', 'ASC']];
        $data['table'] = $this->crud->view($page, $per_page, $columns, $where, $order);
        echo view('backend/layout/header', $title);
        echo view('backend/layout/sidebar');
        echo view('backend/common/index', $data);
        echo view('backend/layout/footer');
    }
    public function view()
    {
    	$title['page'] = 'View Award';
        $id = $this->request->getVar('id');
        

        if ($id != '') 
        {
            $data['award'] = $this->award->find($id);
            echo view('backend/layout/header', $title);
            echo view('backend/layout/sidebar');
            echo view('backend/award/view',$data);
            echo view('backend/layout/footer');
        } 
        else 
        {
            return redirect()->to(base_url() . '/dashboard');
        }
    }
    public function edit() 
    {
        $title['page'] = 'Edit Award';
        $id = $this->request->getVar('id');
        if ($id != '') 
	    {
	          $data['award'] = $this->award->find($id);
	          echo view('backend/layout/header', $title);
	          echo view('backend/layout/sidebar');
	          echo view('backend/award/edit',$data);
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
        	$id = $this->request->getVar('award_id');
            $data['award_name'] = $this->request->getVar('award_name');
            if (isset($_FILES['file'])) 
          	 {
                $target_path = "uploads/award/";
                $target_path = $target_path . md5(uniqid()) . $_FILES['file']['name'];
                move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
                $data['award_image'] = $target_path;
            }
            $data['ip_address']=$_SERVER['REMOTE_ADDR'];
            $this->award->update($id,$data);
            $response = ['msg' => 'Award updated successfully!', 'type' => 'success'];
            echo json_encode($response);

        }
    }
    public function sort()
    {
    	$title['page'] = 'Sort Award';
    	$data['award'] = $this->award->orderBy('award_order', 'asc')->findAll();
    	echo view('backend/layout/header', $title);
	    echo view('backend/layout/sidebar');
	    echo view('backend/award/sort',$data);
	    echo view('backend/layout/footer');

    }
}	