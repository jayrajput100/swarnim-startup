<?php 
namespace App\Controllers\backend;
use App\Controllers\BaseController;
use App\Models\backend\AdminModel;
use App\Models\backend\CrudModel;
use App\Models\backend\TeamModel;
use App\Models\backend\MediaModel;
use App\Models\backend\AwardModel;
use App\Models\backend\MentorModel;
use App\Models\backend\SicModel;
use App\Models\backend\IndustryModel;
use App\Models\backend\VideoModel;
class Admin extends BaseController 
{   
    function __construct() 
    {
        $this->team=new TeamModel();
        $this->media=new MediaModel();
        $this->award=new AwardModel();
        $this->mentor=new MentorModel(); 
        $this->sic=new SicModel();
        $this->video=new VideoModel();    
        $this->industry=new IndustryModel(); 
    }    
	public function login() 
    {
        $title['page'] = 'Login';
        echo view('backend/admin/login',$title);
    }
    public function login_code()
    {
    	$adminModel = new AdminModel();
        $email = $this->request->getVar('email');
        $pass = $this->request->getVar('pass');
        $admin = $adminModel->where('admin_email', $email)->first();
        if ($admin) 
        {
            if (password_verify($pass, $admin['admin_password'])) 
            {
                $this->setAdminSession($admin);
                echo json_encode('1');
            } else {
                echo json_encode('2');
            }
        } 
        else 
        {
            echo json_encode('0');
        }
    }
    private function setAdminSession($admin) 
    {
        $session_admin = ['id' => $admin['id'], 'admin_email' => $admin['admin_email'], 'admin_name' => $admin['admin_name'], 'is_log_in' => true, 'user_type' => 'admin'];
        session()->set('admin',$session_admin);
        return true;
    }
    public function index()
    {
    	  $title['page'] = 'Dashboard';
    	  echo view('backend/layout/header',$title);
          echo view('backend/layout/sidebar');
          echo view('backend/admin/index');
          echo view('backend/layout/footer');
    }
    public function delete() 
    {
        $this->db = db_connect();
        $this->model = new CrudModel($this->db);
        $table_name = $this->request->getVar('table_name');
        $id = $this->request->getVar('id');
        $column = $this->request->getVar('column');
        $this->model->deleteRow($table_name, $id, $column);
        $response = ['msg' => 'Deleted Successfully !', 'type' => 'success'];
        echo json_encode($response);
    }
    public function sort()
    {
        $table_name=$this->request->getVar('table_name');
        $id=$this->request->getvar('data');
        if($table_name=="team")
        {
           foreach ($id as $key => $value) 
           {
            $data=[
             'team_order'=>($key+1)
            ];
            $this->team->update($value,$data); 

           } 
           
        }
        elseif($table_name=="media") 
        {
            foreach ($id as $key =>$value) 
           {
                $data=[
                 'media_order'=>($key+1),
                 //'media_id'=>$value
                ];
              $this->media->update($value,$data);

           } 
        }
        elseif($table_name=="award") 
        {
            foreach ($id as $key =>$value) 
           {
                $data=[
                 'award_order'=>($key+1),
                 //'media_id'=>$value
                ];
              $this->award->update($value,$data);

           } 
        }
        elseif($table_name=="mentor") 
        {
            foreach ($id as $key =>$value) 
           {
                $data=[
                 'mentor_order'=>($key+1),
                 //'media_id'=>$value
                ];
              $this->mentor->update($value,$data);

           } 
        }
        elseif($table_name=="sic") 
        {
            foreach ($id as $key =>$value) 
           {
                $data=[
                 'sic_order'=>($key+1),
                 //'media_id'=>$value
                ];
              $this->sic->update($value,$data);

           } 
        }
        elseif($table_name=="industry") 
        {
            foreach ($id as $key =>$value) 
           {
                $data=[
                 'industry_order'=>($key+1),
                 //'media_id'=>$value
                ];
              $this->industry->update($value,$data);

           } 
        }
        elseif($table_name=="video") 
        {
            foreach ($id as $key =>$value) 
           {
                $data=[
                 'video_order'=>($key+1),
                 //'media_id'=>$value
                ];
              $this->video->update($value,$data);

           } 
        }

        $response = ['msg' => 'Sorted Successfully !', 'type' => 'success'];
        echo json_encode($response);


        //echo $table_name;
        //echo json_encode($id);
    }
    public function logout()
    {
        session()->remove('admin');
        return redirect()->to(base_url().'/admin');
    }
    public function chgpass()
    {   
       if ($this->request->getMethod() == "post") 
       {
        $pass=$this->request->getVar('password');
        $conf_pass=$this->request->getVar('conf_password');
        if($pass!=$conf_pass)
        {
          echo json_encode('3');
        }
        else
        {
          $data=[
                  'admin_password'=>$pass
                ];
          //$id=(session()->get('user_type')=="admin")?session()->get('id'):'';
          $admin=session()->get('admin');
          $id=($admin['user_type']=="admin")?$admin['id']:'';
          $adminModel = new AdminModel();
          $adminModel->update($id,$data);
          $response = ['msg' => 'Password Successfully Updated !', 'type' => 'success'];
          echo json_encode($response);       

        } 
       }
       else
       { 
        $title['page'] = 'Change Password';
        echo view('backend/layout/header', $title);
        echo view('backend/layout/sidebar');     
        echo view('backend/admin/chgpass');
        echo view('backend/layout/footer');
      }
    }
    public function profile() 
    {
        $title['page'] = 'Profile';
        $admin=session()->get('admin');
        $id =$admin['id'];
        $user_type = $admin['user_type'];
        if ($user_type == "admin" && $id != '') 
        {
            $data = [];
            $adminModel = new AdminModel();
            $data['profile'] = $adminModel->fetch_admin_data($id);
            echo view('backend/layout/header',$title);
            echo view('backend/layout/sidebar');
            echo view('backend/admin/profile', $data);
            echo view('backend/layout/footer');
        }
    }
    public function update_profile() {
        $adminModel = new AdminModel();
        $admin_id = $this->request->getVar('id');
        $data['admin_name'] = $this->request->getVar('admin_name');
        $data['admin_email'] = $this->request->getVar('admin_email');
        $data['admin_mobile'] = $this->request->getVar('admin_mobile');
        if (isset($_FILES['file'])) 
        {
            $target_path = "uploads/profile/";
            $target_path = $target_path . md5(uniqid()) . $_FILES['file']['name'];
            move_uploaded_file($_FILES['file']['tmp_name'], $target_path);
            $data['admin_image_path'] = $target_path;
        }
        $adminModel->update($admin_id, $data);
        $response = ['msg' => 'Profile Successfully Updated !', 'type' => 'success'];
        echo json_encode($response);
    }
}	