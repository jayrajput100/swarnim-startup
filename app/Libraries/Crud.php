<?php

namespace App\Libraries;

use App\Libraries\Crud_core;
/*use App\Libraries\Simple;*/
use CodeIgniter\HTTP\RequestInterface;

class Crud extends Crud_core
{
    function __construct($params, RequestInterface $request)
    {
        parent::__construct($params, $request);
        /*$this->simple=new Simple();*/
    }

    function form()
    {
        return $this->parent_form();
    }
    public function callback_featured_team_image($item)
    {
        $src = $item->team_image ? base_url().'/'.$item->team_image : '';

        return '<a class="product-list-img" href="javascript: void(0);"><img src="'.$src.'" style="width:54px;" class="img-circle"></a>';
    }
    public function callback_featured_media_image($item)
    {
        $src = $item->media_image ? base_url().'/'.$item->media_image : '';

        return '<a class="product-list-img" href="javascript: void(0);"><img src="'.$src.'" style="width:54px;" class="img-circle"></a>';
    }
     
    public function callback_featured_award_image($item)
    {
        $src = $item->award_image ? base_url().'/'.$item->award_image : '';

        return '<a class="product-list-img" href="javascript: void(0);"><img src="'.$src.'" style="width:54px;" class="img-circle"></a>';
    }
    
    public function callback_featured_mentor_image($item)
    {
        $src = $item->mentor_image ? base_url().'/'.$item->mentor_image : '';

        return '<a class="product-list-img" href="javascript: void(0);"><img src="'.$src.'" style="width:54px;" class="img-circle"></a>';
    }
    
    public function callback_featured_sic_image($item)
    {
        $src = $item->sic_image ? base_url().'/'.$item->sic_image : '';

        return '<a class="product-list-img" href="javascript: void(0);"><img src="'.$src.'" style="width:54px;" class="img-circle"></a>';
    }
    
    public function callback_featured_industry_image($item)
    {
        $src = $item->industry_image ? base_url().'/'.$item->industry_image : '';

        return '<a class="product-list-img" href="javascript: void(0);"><img src="'.$src.'" style="width:54px;" class="img-circle"></a>';
    }
}
