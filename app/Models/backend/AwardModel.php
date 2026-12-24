<?php 
namespace App\Models\backend;

use CodeIgniter\Model;

class AwardModel extends Model
{
    protected $table = 'award';
    protected $primaryKey = 'award_id';
    protected $allowedFields = ['award_name','award_image','ip_address','award_order'];
    protected $returnType     = 'array';
    protected $createdField  = 'date_created';
    protected $updatedField  = 'date_modified';
    
}    