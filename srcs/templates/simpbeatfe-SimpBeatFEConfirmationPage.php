<?php
namespace SimpleBeatFilterEdit\templates;

use SimpleBeatFilterEdit\SimpBeatFECONFIG as CF;
use SimpleBeatFilterEdit\interfaces\SimpBeatFETempFile;
use SimpleBeatFilterEdit\includes\SimpBeatFEConfirmationData as CD;
use GinsengHtml\ginsenghtml;
use function GinsengHtml\{div,h4,h3,h2,form,input,p,label,section,close,select};
 

class SimpBeatFEConfirmationPage implements SimpBeatFETempFile
{
    private $cdata = null;

    public function __construct()
    {
        new ginsenghtml();
        if($this->cdata === null) $this->cdata = new CD();
    }

    public function print($data) :string
    {
        $data = unserialize(get_option(CF::$plprfx.'_current_edit'));

        $status = $data['status'];
        $filter = $data['query'];
        $edit = $data['edition'];
        $count = $data['count'];

        $str = '<h2> Confirm Edition</h2>';

        $str .= '<p>'.intval($count).' products will be edited</p>'; 
        $str .=  "<h3>Filter Products:</h3>";
        $str .= '<ul class="edit-list" style="list-style:disc;">';

        for ($i=0; $i < count($this->cdata->queryMData($filter)); $i++) { 
            $str .= '<li>' . $this->cdata->queryMData($filter)[$i] . '</li>';        
        }

        $str .= '</ul>';
        $str .=  "<h3>Edition:</h3>";
        $str .= '<ul class="edit-list" style="list-style:disc;">';

        for ($i=0; $i < count($this->cdata->editMData($edit)); $i++) {  
          $str .= '<li>' . $this->cdata->editMData($edit)[$i] . '</li>';        
        }
       // var_dump($this->cdata->editMData($edit));

        $str .= '</ul>'; 
        $str .= form(['method'=>'post'])
            . input(['id'=>'ajax_start','type'=>'submit','value'=>'EDIT','class'=>'button button-secondary','style'=>'margin-right:5px;','name'=>'execute_edit']) 
            . input(['type'=>'submit','class'=>'button button-secondary','value'=>'CANCEL','name'=>'cancel_edit', 'style'=>'margin-left:5px;'])   
            . wp_nonce_field('simpbeatfe_edit_form')             
        .close('form');
        
        return $str;
    }
    
}
