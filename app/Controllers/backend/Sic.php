<?php 
namespace App\Controllers\backend;
use App\Controllers\BaseController;
use App\Models\backend\SicModel;
use App\Libraries\Crud;
class Sic extends BaseController 
{   
	protected $crud;
    function __construct() 
    {   
    	$params = [
                    'table'       => 'sw_sic', 
                    'table_title' => 'SIC Leader', 
                    'dev'         => false, 
                    'fields'      => $this->fields_options(), 
                    'base'        => base_url() . '/sic', 
                ];
        $this->crud = new Crud($params, service('request'));
    	$this->sic=new SicModel();   
    }
    public function fields_options()
    {

        $fields = [];
        $fields['sic_id']   = ['label' => 'ID'];
        $fields['sic_name'] = ['label' => 'SIC Leader Name'];
        $fields['sic_branch'] = ['label' => 'SIC Leader Branch'];
        $fields['sic_image'] = ['label' => 'SIC Leader Image'];
        return $fields;
    }
    public function add()
    {
         $title['page'] = 'Add SIC Leader';
          // post Method
          if($this->request->getMethod() == "post") 
          {
             $data['sic_name'] = $this->request->getVar('sic_name');
             if (isset($_FILES['file'])) 
             {
                $target_path = "uploads/sic/";
                $target_path = $target_path . md5(uniqid()) . $_FILES['file']['name'];
                move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
                $data['sic_image'] = $target_path;
            }
            $data['ip_address']=$_SERVER['REMOTE_ADDR'];
            $data['sic_branch'] = $this->request->getVar('sic_branch');
            
            $this->sic->save($data);
            $response = ['msg' => 'SIC Leader Added Successfully!', 'type' => 'success'];
            echo json_encode($response);
          }
          else
          {
            echo view('backend/layout/header',$title);
            echo view('backend/layout/sidebar');
            echo view('backend/sic/add');
            echo view('backend/layout/footer');
          } 
    }
    public function list()
    {
        $title['page'] = 'List SIC Leader';
        $page = 1;
        if (isset($_GET['page'])) {
            $page = (int)$_GET['page'];
            $page = max(1, $page);
        }
        $data['title'] = $this->crud->getTableTitle();
        $per_page = 10;
        $columns = [
            'sic_name',
        [
         'label' => 'SIC Leader Image',
         'callback' => 'callback_featured_sic_image',
         'search' => 'sic_image',
         'search_field_type' => 'text'
        ],'sic_branch'

        ];
        $where = null;
        $order = [['sic_order', 'ASC']];
        $data['table'] = $this->crud->view($page, $per_page, $columns, $where, $order);
        echo view('backend/layout/header', $title);
        echo view('backend/layout/sidebar');
        echo view('backend/common/index', $data);
        echo view('backend/layout/footer');
    }
    public function view()
    {
        $title['page'] = 'View SIC Leader';
        $id = $this->request->getVar('id');
        

        if ($id != '') 
        {
            $data['sic'] = $this->sic->find($id);
            echo view('backend/layout/header', $title);
            echo view('backend/layout/sidebar');
            echo view('backend/sic/view',$data);
            echo view('backend/layout/footer');
        } 
        else 
        {
            return redirect()->to(base_url() . '/dashboard');
        }
    }
     public function edit() 
    {
        $title['page'] = 'Edit SIC Leader';
        $id = $this->request->getVar('id');
        if ($id != '') 
        {
              $data['sic'] = $this->sic->find($id);
              echo view('backend/layout/header', $title);
              echo view('backend/layout/sidebar');
              echo view('backend/sic/edit',$data);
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
            $id = $this->request->getVar('sic_id');
            $data['sic_name'] = $this->request->getVar('sic_name');
            $data['sic_branch'] = $this->request->getVar('sic_branch');
            if (isset($_FILES['file'])) {
                $target_path = "uploads/sic/";
                $target_path = $target_path . md5(uniqid()) . $_FILES['file']['name'];
                move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
                $data['sic_image'] = $target_path;
            }
           
            $this->sic->update($id,$data);
            $response = ['msg' => 'SIC Leader updated successfully!', 'type' => 'success'];
            echo json_encode($response);

        }
    }
    public function sort()
    {
        $title['page'] = 'Sort SIC Leader';
        $data['sic'] = $this->sic->orderBy('sic_order', 'asc')->findAll();
        echo view('backend/layout/header', $title);
        echo view('backend/layout/sidebar');
        echo view('backend/sic/sort',$data);
        echo view('backend/layout/footer');

    }

}    	