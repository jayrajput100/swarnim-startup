<?php 
namespace App\Models\backend;

use CodeIgniter\Model;

class TeamModel extends Model
{
    protected $table = 'team';
    protected $primaryKey = 'team_id';
    protected $allowedFields = ['team_name', 'team_department','team_image','team_designation','ip_address','team_order'];
    protected $returnType     = 'array';
    protected $createdField  = 'date_created';
    protected $updatedField  = 'date_modified';
    
}    