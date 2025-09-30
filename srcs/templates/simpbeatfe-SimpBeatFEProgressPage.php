<?php
namespace SimpleBeatFilterEdit\templates;

use SimpleBeatFilterEdit\SimpBeatFECONFIG as CF;
use SimpleBeatFilterEdit\interfaces\SimpBeatFETempFile;
use GinsengHtml\ginsenghtml;
use function GinsengHtml\{div,h4,h3,h2,form,input,p,label,section,close,select,button,a};


class SimpBeatFEProgressPage implements SimpBeatFETempFile
{
    public function __construct()
    {
        new ginsenghtml();
    }

    public function print($data) :string
    {
        $status = get_option(CF::$plprfx.'_status');
        $data = unserialize(get_option(CF::$plprfx.'_current_edit'));
        $count = $data['count'];

        $pot = '';
          

       if ($status === 'completed') {
            $pot .= '<div id="simpbeat-progress" class="simpbeat-progress-completed">';
            $pot .= '<p>✅ Completed</p>';
            $pot .= '</div>';
        } elseif ($status === 'failed') {
            $pot .= '<div id="simpbeat-progress" class="simpbeat-progress-failed">';
            $pot .= '<p>❌ Error</p>';
            $pot .= '</div>';
        } else {
            $pot .= '<div id="simpbeat-progress" class="simpbeat-progress-loading">';
            $pot .= '<p>'.intval($count).' products are being edited</p>';
            $pot .= '</div>';
        }
         $pot .= form(['method'=>'post'])
                    . input(['type'=>'submit','id'=>'edition-done','class'=>'confirm button button-secondary','value'=>'DONE','name'=>'cancel_edit'])     
                    . wp_nonce_field('simpbeatfe_edit_form')            
            .close('form');

        return $pot;
               
           
    }
    
}
