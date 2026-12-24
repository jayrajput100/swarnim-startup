<?php 
namespace App\Controllers\backend;
use App\Controllers\BaseController;
use App\Models\backend\MentorModel;
use App\Libraries\Crud;
class Mentor extends BaseController 
{
	protected $crud;
	function __construct() 
    {    
    	$params = [
                    'table'       => 'sw_mentor', 
                    'table_title' => 'Mentor', 
                    'dev'         => false, 
                    'fields'      => $this->fields_options(), 
                    'base'        => base_url() . '/mentor', 
                ];
        $this->crud = new Crud($params, service('request'));
    	$this->mentor=new MentorModel();       
    }
    public function fields_options()
    {

        $fields = [];
        $fields['mentor_id']   = ['label' => 'ID'];
        $fields['mentor_name'] = ['label' => 'Mentor Name'];
        $fields['mentor_designation'] = ['label' => 'Mentor Designation']; 
        return $fields;
    }
    public function add() 
    {
          $title['page'] = 'Add Mentor';
          // post Method
          if($this->request->getMethod() == "post") 
          {
            $data['mentor_name'] = $this->request->getVar('mentor_name');
            if (isset($_FILES['file'])) {
                $target_path = "uploads/mentor/";
                $target_path = $target_path . md5(uniqid()) . $_FILES['file']['name'];
                move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
                $data['mentor_image'] = $target_path;
            }
            $data['mentor_designation'] = $this->request->getVar('mentor_designation');
            $data['ip_address']=$_SERVER['REMOTE_ADDR'];
            $this->mentor->save($data);
            $response = ['msg' => 'Mentor Added Successfully!', 'type' => 'success'];
            echo json_encode($response);
          }
          else
          {
            echo view('backend/layout/header',$title);
            echo view('backend/layout/sidebar');
            echo view('backend/mentor/add');
            echo view('backend/layout/footer');

          } 
    }
     public function list()
    {
        $title['page'] = 'List Mentor';
        $page = 1;
        if (isset($_GET['page'])) {
            $page = (int)$_GET['page'];
            $page = max(1, $page);
        }
        $data['title'] = $this->crud->getTableTitle();
        $per_page = 10;
        $columns = [
            'mentor_name',
        [
         'label' => 'Mentor Image',
         'callback' => 'callback_featured_mentor_image',
         'search' => 'mentor_image',
         'search_field_type' => 'text'
        ],'mentor_designation'

        ];
        $where = null;
        $order = [['mentor_order', 'ASC']];
        $data['table'] = $this->crud->view($page, $per_page, $columns, $where, $order);
        echo view('backend/layout/header', $title);
        echo view('backend/layout/sidebar');
        echo view('backend/common/index', $data);
        echo view('backend/layout/footer');
    }
    public function view()
    {
        $title['page'] = 'View Mentor';
        $id = $this->request->getVar('id');
        

        if ($id != '') 
        {
            $data['mentor'] = $this->mentor->find($id);
            echo view('backend/layout/header', $title);
            echo view('backend/layout/sidebar');
            echo view('backend/mentor/view',$data);
            echo view('backend/layout/footer');
        } 
        else 
        {
            return redirect()->to(base_url() . '/dashboard');
        }
    }
    public function edit() 
    {
        $title['page'] = 'Edit Mentor';
        $id = $this->request->getVar('id');
        if ($id != '') 
        {
              $data['mentor'] = $this->mentor->find($id);
              echo view('backend/layout/header', $title);
              echo view('backend/layout/sidebar');
              echo view('backend/mentor/edit',$data);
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
            $id = $this->request->getVar('mentor_id');
            $data['mentor_name'] = $this->request->getVar('mentor_name');
          
            if (isset($_FILES['file'])) {
                $target_path = "uploads/mentor/";
                $target_path = $target_path . md5(uniqid()) . $_FILES['file']['name'];
                move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
                $data['mentor_image'] = $target_path;
            }
            $data['mentor_designation'] = $this->request->getVar('mentor_designation');
            $this->mentor->update($id,$data);
            $response = ['msg' => 'Mentor updated successfully!', 'type' => 'success'];
            echo json_encode($response);

        }
    }
    public function sort()
    {
        $title['page'] = 'Sort Mentor';
        $data['mentor'] = $this->mentor->orderBy('mentor_order', 'asc')->findAll();
        echo view('backend/layout/header', $title);
        echo view('backend/layout/sidebar');
        echo view('backend/mentor/sort',$data);
        echo view('backend/layout/footer');

    }




}    