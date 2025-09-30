<?php
namespace SimpleBeatFilterEdit\templates;

use SimpleBeatFilterEdit\SimpBeatFECONFIG as CF;
use SimpleBeatFilterEdit\interfaces\SimpBeatFETempFile;
use GinsengHtml\ginsenghtml;
use function GinsengHtml\{div,h1,h3,pre};

class SimpBeatFEHeader implements SimpBeatFETempFile{     
   
    public function print($data) :string
    {
        return div(['class'=>'header_prbe','content'=>
                    h1(['style'=>'margin-bottom:5px;', 'class'=>'wp-heading-inline','content'=>CF::$plname])
                    . pre(['style'=>'font-size:12px;padding-left:3px;margin:0;','content'=>esc_html(CF::$plvers)])
                    . h3(['style'=>'font-weight:300', 'content'=>CF::$pldescr])
        ]);   
    }

} 