<?php
namespace SimpleBeatFilterEdit\includes;
use SimpleBeatFilterEdit\SimpBeatFECONFIG as CF;

class SimpBeatFEConfirmEdition
{
    private $postform = null;
    private $wpquery = null;

    public function __construct()
    {
        if($this->postform===null) $this->postform = new SimpBeatFEPostForm();
        if($this->wpquery===null) $this->wpquery = new SimpBeatFEQueryProducts();
    }

    public function confirmation() :mixed
    {
        $result =$this->postform->processFormPost();

        if( $result!=NULL && array_key_exists('query', $result) && array_key_exists('edition', $result)){
                
                $count = count($this->wpquery->doWPQuery($result['query']));

                // No products found on WP Query
                if($count==0){                    
                    return 'recicle';
                }
                $data = [
                    'status'=>'started',
                    'query'=>$result['query'],
                    'edition'=>$result['edition'],
                    'count'=>$count
                    ];
                update_option(CF::$plprfx.'_status','processing');
                update_option(CF::$plprfx.'_current_edit',serialize($data));
                update_option(CF::$plprfx.'_offset',0);
        }
        return $result;
    }

}