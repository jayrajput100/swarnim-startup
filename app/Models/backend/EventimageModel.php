<?php 
namespace App\Models\backend;

use CodeIgniter\Model;

class EventimageModel extends Model
{
    protected $table = 'event_image';
    protected $primaryKey = 'event_image_id';
    protected $allowedFields = ['event_id','event_image_name','event_image_url','ip_address'];
    protected $returnType     = 'array';
    protected $createdField  = 'date_created';
    protected $updatedField  = 'date_modified';
    
}    