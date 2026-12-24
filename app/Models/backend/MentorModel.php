<?php 
namespace App\Models\backend;

use CodeIgniter\Model;

class MentorModel extends Model
{
    protected $table = 'mentor';
    protected $primaryKey = 'mentor_id';
    protected $allowedFields = ['mentor_name', 'mentor_image','mentor_designation','ip_address','mentor_order'];
    protected $returnType     = 'array';
    protected $createdField  = 'date_created';
    protected $updatedField  = 'date_modified';
    
}    