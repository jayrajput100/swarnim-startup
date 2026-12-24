<?php 
namespace App\Controllers\backend;
use App\Controllers\BaseController;
use App\Models\backend\MediaModel;
use App\Libraries\Crud;
class Media extends BaseController 
{   
	protected $crud;
    function __construct() 
    {   
    	$params = [
                    'table'       => 'sw_media', 
                    'table_title' => 'Press Gallery', 
                    'dev'         => false, 
                    'fields'      => $this->fields_options(), 
                    'base'        => base_url() . '/media', 
                ];
        $this->crud = new Crud($params, service('request'));
    	$this->media=new MediaModel();   
    }	
	public function add()
	{
		 $title['page'] = 'Add Press Galler';
    	  // post Method
    	  if($this->request->getMethod() == "post") 
          {
          	 $data['media_name'] = $this->request->getVar('media_name');
          	 if (isset($_FILES['file'])) 
          	 {
                $target_path = "uploads/media/";
                $target_path = $target_path . md5(uniqid()) . $_FILES['file']['name'];
                move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
                $data['media_image'] = $target_path;
            }
            $data['ip_address']=$_SERVER['REMOTE_ADDR'];
            $this->media->save($data);
            $response = ['msg' => 'Media Added Successfully!', 'type' => 'success'];
            echo json_encode($response);
          }
          else
          {
          	echo view('backend/layout/header',$title);
            echo view('backend/layout/sidebar');
            echo view('backend/media/add');
            echo view('backend/layout/footer');
          }	
	}
	public function fields_options()
    {

        $fields = [];
        $fields['media_id']   = ['label' => 'ID'];
        $fields['media_name'] = ['label' => 'Media Name'];
        return $fields;
    }
     public function list()
    {
        $title['page'] = 'List Press Galler';
        $page = 1;
        if (isset($_GET['page'])) {
            $page = (int)$_GET['page'];
            $page = max(1, $page);
        }
        $data['title'] = $this->crud->getTableTitle();
        $per_page = 10;
        $columns = [
            'media_name',
        [
         'label' => 'Media Image',
         'callback' => 'callback_featured_media_image',
         'search' => 'media_image',
         'search_field_type' => 'text'
        ]

        ];
        $where = null;
        $order = [['media_order', 'ASC']];
        $data['table'] = $this->crud->view($page, $per_page, $columns, $where, $order);
        echo view('backend/layout/header', $title);
        echo view('backend/layout/sidebar');
        echo view('backend/common/index', $data);
        echo view('backend/layout/footer');
    }
    public function view()
    {
    	$title['page'] = 'View Press Galler';
        $id = $this->request->getVar('id');
        

        if ($id != '') 
        {
            $data['media'] = $this->media->find($id);
            echo view('backend/layout/header', $title);
            echo view('backend/layout/sidebar');
            echo view('backend/media/view',$data);
            echo view('backend/layout/footer');
        } 
        else 
        {
            return redirect()->to(base_url() . '/dashboard');
        }
    }
    public function edit() 
    {
        $title['page'] = 'Edit Press Galler';
        $id = $this->request->getVar('id');
        if ($id != '') 
	    {
	           $data['media'] = $this->media->find($id);
	          echo view('backend/layout/header', $title);
	          echo view('backend/layout/sidebar');
	          echo view('backend/media/edit',$data);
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
        	$id = $this->request->getVar('media_id');
            $data['media_name'] = $this->request->getVar('media_name');
            if (isset($_FILES['file'])) 
          	 {
                $target_path = "uploads/media/";
                $target_path = $target_path . md5(uniqid()) . $_FILES['file']['name'];
                move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
                $data['media_image'] = $target_path;
            }
            $data['ip_address']=$_SERVER['REMOTE_ADDR'];
            $this->media->update($id,$data);
            $response = ['msg' => 'Media updated successfully!', 'type' => 'success'];
            echo json_encode($response);

        }
    }
    public function sort()
    {
    	$title['page'] = 'Sort Media';
    	$data['media'] = $this->media->orderBy('media_order', 'asc')->findAll();
    	echo view('backend/layout/header', $title);
	    echo view('backend/layout/sidebar');
	    echo view('backend/media/sort',$data);
	    echo view('backend/layout/footer');

    }
}	