<?php
namespace SimpleBeatFilterEdit\templates;

 
use SimpleBeatFilterEdit\interfaces\SimpBeatFETempFile;
use GinsengHtml\ginsenghtml;
use function GinsengHtml\{div,a,p,close};

class SimpBeatFENoticeThird implements SimpBeatFETempFile
{
    public function __construct()
    {
        new ginsenghtml();
    }

    public function print($data) :string
    {  
        $out = div(['class'=>'notice notice-success is-dismissible']) 
                . p(['content'=>'<strong>Still with us? 🙂 Here’s a final message from the SimpleBeat - Filter & $Edit plugin</strong>'])
                . p(['content'=>'Thanks again for using it. If the plugin has been useful to you, a '              
                            . a(['href'=>'https://wordpress.org/support/plugin/simplebeat-filter-edit/reviews/#new-post', 'target'=>'_blank' ,'content'=>' positive review ']) 
                            . 'is the best way to say thanks.<br/>Also, just one last reminder: the '
                            . a(['href'=>'https://woopy.cyou/woopy-bulk-edit/', 'target'=>'_blank', 'content'=>'PRO version'])
                            . ' of the plugin comes packed with extra features to seriously boost your store’s productivity.'
                ])
                . a(['href'=>'admin.php?page=simpbeatfe_info','content'=>'📘 Read the documentation']) . ' | '
                    . a(['href'=>'https://woopy.cyou/product/woopy-bulk-edit/','content'=>'🚀 Try the PRO version','target'=>'_blank'])
                . close('div'); 

        return $out;
    }
    
}
