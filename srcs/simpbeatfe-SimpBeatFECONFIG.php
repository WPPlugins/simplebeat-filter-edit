<?php
namespace SimpleBeatFilterEdit;

/**
 * Static class to define plugin initial data & configuration
 * 
 * @since 0.0.1
 * @author Sebastopolys
 * @version 1.0.1
 * @link https://woopy.cyou
 * @package SimpleBeatFilterEdit
 */
class SimpBeatFECONFIG
{
    /**
     * Plugin Name
     */
    public static $plname = null;

    /**
     * Plugin prefix
     */
    public static $plprfx = null;

    /**
     * Plugin version
     */
    public static $plvers = null;

    /**
     * Plugin short description
     */
    public static $pldescr = null;

    /**
     * plugin root directory URL
     */
    public static $pluurl = null;

    /**
     * Allowed html tags used on wp_kses()
     */
    public static $htmls = null;
    
    /**
     * Notice Sequence Cron Hook name
     */
    public static $notice_hook = null;

    /**
     * ID number of notice to be displayed
    */
    public static $notice_id = null;

    /**
     * WP Text Domain
     */
    public static $textdom = null;


    public function __construct(){
        $meths = get_class_methods(__CLASS__);
        foreach ($meths as $meth) {
            if($meth!=='__construct'){
                $this->$meth();
            }          
        }
    }

    
    private function plugin_url(){
        self::$pluurl = plugin_dir_url(__FILE__);    
    }
    private function plugin_name(){
        if(self::$plname===null)
            self::$plname = 'SimpleBeat - Filter & Edit';
    }
    private function plugin_prefix(){
        if(self::$plprfx===null)
            self::$plprfx = 'simpbeatfe';
    }
    private function plugin_version(){
        if(self::$plvers===null)
            self::$plvers = '1.0.1';
    }
    private function plugin_short(){
        if(self::$pldescr===null)
            self::$pldescr = 'WooCommerce product bulk editor. Edit prices and taxonomies';
    }
    private function allowed_html_tags(){
        if(self::$htmls===null)
            self::$htmls = [
                'div'=>['id'=>[],'class'=>[],'style'=>[]],
                'section'=>['id'=>[],'class'=>[]],
                'form'=>['method'=>[],'name'=>[],'id'=>[]],
                'input'=>['type'=>[],'name'=>[],'id'=>[],'value'=>[],'class'=>[],'checked'=>[],'min'=>[],'placeholder'=>[],'style'=>[]],
                'label'=>['for'=>[],'class'=>[],'content'=>[],'style'=>[]],
                'p'=>['style'=>[]],
                'h1'=>['style'=>TRUE,'class'=>TRUE],
                'h2'=>['style'=>[]],
                'h3'=>['style'=>[]],
                'h4'=>['style'=>[]],
                'pre'=>['style'=>[]],
                'select'=>['id'=>[],'name'=>[],'multiple'=>[]],
                'option'=>['value'=>[],'name'=>[],'selected'=>[]],
                'ol'=>[],
                'ul'=>['class'=>[],'id'=>[]],
                'li'=>['class'=>[]],
                'i'=>[],
                'strong'=>[],
                'img'=>['src'=>[]],
                'b'=>[],
                'em'=>[],
                'br'=>[],
                'hr'=>['style'=>[]],
                'div'=>['class'=>[],'id'=>[]],
                'a'=>['href'=>[],'target'=>[], 'style'=>[]],
                'button'=>['class'=>[]]
            ];
    }

     public function identificator_of_notice(){
                if (get_option(self::$plprfx.'_notice_id')===FALSE) {
                    update_option(self::$plprfx.'_notice_id', serialize(['id'=>1, 'state'=>1]));
                    self::$notice_id = ['id'=>1, 'state'=>1];
                } else {
                    self::$notice_id =  unserialize(get_option(self::$plprfx.'_notice_id'));
                }
    }

    private function notice_cronhook_name(){
        if(self::$notice_hook===null) {
            self::$notice_hook = self::$plprfx.'_sequence';
        }        
    }

    private function wp_text_domain(){
        if(self::$textdom===null)
            self::$textdom = 'simplebeat-filter-edit';
    }

}
