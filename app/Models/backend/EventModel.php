<?php 
namespace App\Models\backend;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table = 'event';
    protected $primaryKey = 'event_id';
    protected $allowedFields = ['event_title','event_description','event_date','event_time','ip_address','event_report_file'];
    protected $returnType     = 'array';
    protected $createdField  = 'date_created';
    protected $updatedField  = 'date_modified';
    
    public function fetch_image_id($event_id)
    {
       $db = \Config\Database::connect();
       $sql="SELECT * from sw_event_image where event_id='$event_id'";
       $query=$db ->query($sql);
       $result=$query->getResult('array');
       return $result;   	
    }  
}    