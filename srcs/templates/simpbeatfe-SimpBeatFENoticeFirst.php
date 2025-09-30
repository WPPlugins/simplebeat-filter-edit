<?php
namespace SimpleBeatFilterEdit\templates;

use SimpleBeatFilterEdit\interfaces\SimpBeatFETempFile;
use GinsengHtml\ginsenghtml;
use function GinsengHtml\{div,a,p,close};

class SimpBeatFENoticeFirst implements SimpBeatFETempFile
{
    public function __construct()
    {
        new ginsenghtml();
    }

    public function print($data) :string
    {  
        $out = div(['class'=>'notice notice-success is-dismissible']) 
                . p(['content'=>'🎉 Thanks for installing the <b>SimpleBeat Filter & Edit</b> plugin!'])
                . p(['content'=>'Thanks so much for installing our plugin! We really hope it helps make editing your store’s products easier and a lot faster. That\'s our main goal.'])

                . p(['content'=>
                    a(['href'=>'admin.php?page=simpbeatfe_info','content'=>'📘 Read the documentation']) . ' | '
                    . a(['href'=>'https://woopy.cyou/woopy-bulk-edit/', 'target'=>'_blank', 'content'=>'Try the PRO version'])
                ])
                . close('div'); 

        return $out;
    }

}
 