<?php
namespace SimpleBeatFilterEdit\templates;

 
use SimpleBeatFilterEdit\interfaces\SimpBeatFETempFile;
use GinsengHtml\ginsenghtml;
use function GinsengHtml\{a,div,p,h2,h3,h4,ol,ul,li,img,close};

class SimpBeatFENoticeSecond implements SimpBeatFETempFile
{
    public function __construct()
    {
        new ginsenghtml();
    }

    public function print($data) :string
    {  
        $out = div(['class'=>'notice notice-success is-dismissible'])
                    . p(['content'=>'<strong>Hey, it\'s SimpleBeat Plugin here again — so happy you\'re still with us!</strong>'])
                    . p(['content'=>'Wow, you\'ve been using our plugin for a few days now — that truly means a lot to us!<br/>If you\'re enjoying it, would you do us a huge favor and <a href="https://wordpress.org/support/plugin/simplebeat-filter-edit/reviews/#new-post" target="_blank">leave a positive review</a>? Just a few seconds for you but a huge value for us'])
                    . a(['href'=>'admin.php?page=simpbeatfe_info','content'=>'📘 Read the documentation']) . ' | '
                    . a(['href'=>'https://woopy.cyou/woopy-bulk-edit/','content'=>'🚀 Try the PRO version','target'=>'_blank'])
                . close('div');                   

        return $out;
    }

}
