<?php 
namespace App\Models\backend;

use CodeIgniter\Model;

class MediaModel extends Model
{
    protected $table = 'media';
    protected $primaryKey = 'media_id';
    protected $allowedFields = ['media_name','media_image','ip_address','media_order'];
    protected $returnType     = 'array';
    protected $createdField  = 'date_created';
    protected $updatedField  = 'date_modified';
    
}    