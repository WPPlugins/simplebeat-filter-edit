<?php
namespace SimpleBeatFilterEdit;

use SimpleBeatFilterEdit\SimpBeatFECONFIG as CF;
use SimpleBeatFilterEdit\includes\SimpBeatFEBackendMenu as BM;
use SimpleBeatFilterEdit\includes\SimpBeatFEQueryProducts as QP;
use SimpleBeatFilterEdit\includes\SimpBeatFEEditProducts as EP;
use SimpleBeatFilterEdit\includes\SimpBeatFEBackendAdditions as BA;

/**
 * Executes the edition process and prints the admin menu pages.
 *
 * @since 0.0.1
 * @author Sebastopolys
 * @version 1.0.1
 * @link https://woopy.cyou
 * @package SimpleBeatFilterEdit
 */
class SimpBeatFEInit
{
    private $menu = null;
    private $wpquery = null;
    private $edprod = null;

    public function __construct()
    {
        new CF();
        new BA();
        $this->menu    = new BM();
        $this->wpquery = new QP();
        $this->edprod  = new EP();
    }

    public function start()
    {        
        
        // default 
        if(get_option(CF::$plprfx.'_status')===false){
            update_option(CF::$plprfx.'_status','inactive');
        }
       
        // plugin status
        $status = get_option(CF::$plprfx.'_status');

        // Get Current edition option if exists
        if(get_option(CF::$plprfx.'_current_edit')!==FALSE && $status === 'processing'){
            
            // Validate data && edition status
            add_action('init', function(){
                    $data = unserialize(get_option(CF::$plprfx.'_current_edit'));
                    if($data && $data['status']==='started'){

                        // Make the Edition
                        $stat = $this->edprod->editLoop($data, $this->wpquery->doWPQuery($data['query']));

                        // Edition is complete - update data & status
                        if($stat === TRUE){
                            $data['status']='completed';
                            update_option(CF::$plprfx.'_current_edit', serialize($data));
                            update_option(CF::$plprfx.'_status', 'completed');
                        }
                    }
                });         
        }

        // print dashboard menu screen
        $this->menu->addDashMenu();

        //  progress page
        add_action('wp_ajax_simpbeatfe_check_status', function() {
            $status = get_option(CF::$plprfx.'_status');
            wp_send_json(['status' => $status]);
        });

      
    }
    

}
