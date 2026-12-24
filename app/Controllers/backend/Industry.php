<?php 
namespace App\Controllers\backend;
use App\Controllers\BaseController;
use App\Models\backend\IndustryModel;
use App\Libraries\Crud;
class Industry extends BaseController 
{
	protected $crud;
	function __construct() 
    {    
    	$params = [
                    'table'       => 'sw_industry', 
                    'table_title' => 'Industry Link Layers', 
                    'dev'         => false, 
                    'fields'      => $this->fields_options(), 
                    'base'        => base_url() . '/industry', 
                ];
        $this->crud = new Crud($params, service('request'));
    	$this->industry=new IndustryModel();       
    }
    public function fields_options()
    {

        $fields = [];
        $fields['industry_id']   = ['label' => 'ID'];
        $fields['industry_name'] = ['label' => 'Industry Link Layer Name'];
        
        return $fields;
    }
    public function add() 
    {
          $title['page'] = 'Add Industry Link Layer';
          // post Method
          if($this->request->getMethod() == "post") 
          {
            $data['industry_name'] = $this->request->getVar('industry_name');
            if (isset($_FILES['file'])) {
                $target_path = "uploads/industry/";
                $target_path = $target_path . md5(uniqid()) . $_FILES['file']['name'];
                move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
                $data['industry_image'] = $target_path;
            }
           
            $data['ip_address']=$_SERVER['REMOTE_ADDR'];
            $this->industry->save($data);
            $response = ['msg' => 'Industry Link Layer Added Successfully!', 'type' => 'success'];
            echo json_encode($response);
          }
          else
          {
            echo view('backend/layout/header',$title);
            echo view('backend/layout/sidebar');
            echo view('backend/industry/add');
            echo view('backend/layout/footer');

          } 
    }
    public function list()
    {
        $title['page'] = 'List Industry Link Layer';
        $page = 1;
        if (isset($_GET['page'])) {
            $page = (int)$_GET['page'];
            $page = max(1, $page);
        }
        $data['title'] = $this->crud->getTableTitle();
        $per_page = 10;
        $columns = [
            'industry_name',
        [
         'label' => 'Industry Link Layer Image',
         'callback' => 'callback_featured_industry_image',
         'search' => 'industry_image',
         'search_field_type' => 'text'
        ]

        ];
        $where = null;
        $order = [['industry_order', 'ASC']];
        $data['table'] = $this->crud->view($page, $per_page, $columns, $where, $order);
        echo view('backend/layout/header', $title);
        echo view('backend/layout/sidebar');
        echo view('backend/common/index', $data);
        echo view('backend/layout/footer');
    }
    public function view()
    {
        $title['page'] = 'View Industry Link Layer';
        $id = $this->request->getVar('id');
        

        if ($id != '') 
        {
            $data['industry'] = $this->industry->find($id);
            echo view('backend/layout/header', $title);
            echo view('backend/layout/sidebar');
            echo view('backend/industry/view',$data);
            echo view('backend/layout/footer');
        } 
        else 
        {
            return redirect()->to(base_url() . '/dashboard');
        }
    }
    public function edit() 
    {
        $title['page'] = 'Edit Industry Link Layer';
        $id = $this->request->getVar('id');
        if ($id != '') 
        {
             $data['industry'] = $this->industry->find($id);
              echo view('backend/layout/header', $title);
              echo view('backend/layout/sidebar');
              echo view('backend/industry/edit',$data);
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
            $id = $this->request->getVar('industry_id');
            $data['industry_name'] = $this->request->getVar('industry_name');
            if (isset($_FILES['file'])) 
             {
                $target_path = "uploads/industry/";
                $target_path = $target_path . md5(uniqid()) . $_FILES['file']['name'];
                move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
                $data['industry_image'] = $target_path;
            }
            $data['ip_address']=$_SERVER['REMOTE_ADDR'];
            $this->industry->update($id,$data);
            $response = ['msg' => 'Industry Link Layer updated successfully!', 'type' => 'success'];
            echo json_encode($response);

        }
    }
    public function sort()
    {
        $title['page'] = 'Sort Industry Link Layer';
        $data['industry'] = $this->industry->orderBy('industry_order', 'asc')->findAll();
        echo view('backend/layout/header', $title);
        echo view('backend/layout/sidebar');
        echo view('backend/industry/sort',$data);
        echo view('backend/layout/footer');

    }

}    