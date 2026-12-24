<?php 
namespace App\Models\backend;

use CodeIgniter\Model;

class SicModel extends Model
{
    protected $table = 'sic';
    protected $primaryKey = 'sic_id';
    protected $allowedFields = ['sic_name', 'sic_branch','sic_image','ip_address','sic_order'];
    protected $returnType     = 'array';
    protected $createdField  = 'date_created';
    protected $updatedField  = 'date_modified';
    
}    