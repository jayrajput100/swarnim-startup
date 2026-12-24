<?php
namespace App\Libraries;
use App\Models\backend\EventimageModel;
class Simple 
{   
	 function __construct() 
	 {
	   $this->eventimage = new EventimageModel();
	    helper(['url', 'form','text']);
	    
	 }
    public function str_to_date($str_date)
	{
		 $frm=explode(" ",$str_date);
         $date = date_create_from_format('d/m/Y', $frm[0]);
         $date = $date->format('d M y');
         return $date;                                       
	}
	public function str_to_only_mon_year($str_date)
	{
		 $frm=explode(" ",$str_date);
         $date = date_create_from_format('d/m/Y', $frm[0]);
         $date = $date->format('M.y');
         return $date;                                       
	}
	
	
	public function str_to_only_date($str_date)
	{
		 $frm=explode(" ",$str_date);
         $date = date_create_from_format('d/m/Y', $frm[0]);
         $date = $date->format('d');
         return $date;                                       
	}
	public function str_rep($string)
	{
		
		$string1 =strip_tags($string);		
		$trimstring=character_limiter($string1,50);
		return $trimstring;
	}
	public function fetch_first_image($event_id)
	{
        $data=$this->eventimage->where('event_id',$event_id)->first();
        return $data;
	}
	public function fetch_images($event_id)
	{
        $data=$this->eventimage->where('event_id',$event_id)->findAll();
        return $data;
	}
	
}	