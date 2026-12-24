<?php 
namespace App\Controllers\backend;
use App\Controllers\BaseController;
use App\Models\backend\VideoModel;
use App\Libraries\Crud;
class Video extends BaseController 
{   
	protected $crud;
    function __construct() 
    {   
    	$params = [
                    'table'       => 'sw_video', 
                    'table_title' => 'Video Gallery', 
                    'dev'         => false, 
                    'fields'      => $this->fields_options(), 
                    'base'        => base_url() . '/video', 
                ];
        $this->crud = new Crud($params, service('request'));
    	$this->video=new VideoModel();   
    }	
	public function add()
	{
		 $title['page'] = 'Add Video Gallery';
    	  // post Method
    	  if($this->request->getMethod() == "post") 
          {
          	 $data['video_name'] = $this->request->getVar('video_name');
             $data['video_url'] = $this->request->getVar('video_url');
          	 
            $data['ip_address']=$_SERVER['REMOTE_ADDR'];
            $this->video->save($data);
            $response = ['msg' => 'video Added Successfully!', 'type' => 'success'];
            echo json_encode($response);
          }
          else
          {
          	echo view('backend/layout/header',$title);
            echo view('backend/layout/sidebar');
            echo view('backend/video/add');
            echo view('backend/layout/footer');
          }	
	}
	public function fields_options()
    {

        $fields = [];
        $fields['video_id']   = ['label' => 'ID'];
        $fields['video_name'] = ['label' => 'Video Name'];
        $fields['video_url'] = ['label' => 'Video URL'];
        return $fields;
    }
     public function list()
    {
        $title['page'] = 'List Video Gallery';
        $page = 1;
        if (isset($_GET['page'])) {
            $page = (int)$_GET['page'];
            $page = max(1, $page);
        }
        $data['title'] = $this->crud->getTableTitle();
        $per_page = 10;
        $columns = [
            'video_name','video_url'
        

        ];
        $where = null;
        $order = [['video_order', 'ASC']];
        $data['table'] = $this->crud->view($page, $per_page, $columns, $where, $order);
        echo view('backend/layout/header', $title);
        echo view('backend/layout/sidebar');
        echo view('backend/common/index', $data);
        echo view('backend/layout/footer');
    }
    public function view()
    {
    	$title['page'] = 'View Video Galler';
        $id = $this->request->getVar('id');
        

        if ($id != '') 
        {
            $data['video'] = $this->video->find($id);
            echo view('backend/layout/header', $title);
            echo view('backend/layout/sidebar');
            echo view('backend/video/view',$data);
            echo view('backend/layout/footer');
        } 
        else 
        {
            return redirect()->to(base_url() . '/dashboard');
        }
    }
    public function edit() 
    {
        $title['page'] = 'Edit Video Galler';
        $id = $this->request->getVar('id');
        if ($id != '') 
	    {
	           $data['video'] = $this->video->find($id);
	          echo view('backend/layout/header', $title);
	          echo view('backend/layout/sidebar');
	          echo view('backend/video/edit',$data);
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
        	$id = $this->request->getVar('video_id');
            $data['video_name'] = $this->request->getVar('video_name');
            $data['video_url'] = $this->request->getVar('video_url');
            $data['ip_address']=$_SERVER['REMOTE_ADDR'];
            $this->video->update($id,$data);
            $response = ['msg' => 'video updated successfully!', 'type' => 'success'];
            echo json_encode($response);

        }
    }
    public function sort()
    {
    	$title['page'] = 'Sort video';
    	$data['video'] = $this->video->orderBy('video_order', 'asc')->findAll();
    	echo view('backend/layout/header', $title);
	    echo view('backend/layout/sidebar');
	    echo view('backend/video/sort',$data);
	    echo view('backend/layout/footer');

    }
}	