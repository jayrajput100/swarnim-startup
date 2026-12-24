<?php 
namespace App\Models\backend;

use CodeIgniter\Model;

class VideoModel extends Model
{
    protected $table = 'video';
    protected $primaryKey = 'video_id';
    protected $allowedFields = ['video_name','video_url','ip_address','video_order'];
    protected $returnType     = 'array';
    protected $createdField  = 'date_created';
    protected $updatedField  = 'date_modified';
    
}    