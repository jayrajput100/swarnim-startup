<?php 
namespace App\Models\backend;

use CodeIgniter\Model;

class IndustryModel extends Model
{
    protected $table = 'industry';
    protected $primaryKey = 'industry_id';
    protected $allowedFields = ['industry_name', 'industry_image','ip_address','industry_order'];
    protected $returnType     = 'array';
    protected $createdField  = 'date_created';
    protected $updatedField  = 'date_modified';
    
}    