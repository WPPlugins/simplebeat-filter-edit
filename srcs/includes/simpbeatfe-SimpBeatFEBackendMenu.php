<?php
namespace SimpleBeatFilterEdit\includes;
use SimpleBeatFilterEdit\SimpBeatFECONFIG as CF;

use SimpleBeatFilterEdit\templates\{SimpBeatFEHeader as HE, 
    SimpBeatFEEditForm as EF, 
    SimpBeatFEInfoPage as IP, 
    SimpBeatFEConfirmationPage as CP, 
    SimpBeatFEProgressPage as PP, 
    SimpBeatFEGoProPage as GP}; 

class SimpBeatFEBackendMenu
{
    private $head = null;
    private $form = null;
    private $info = null; 
    private $postform = null;
    private $confedit = null;
    private $confpage = null;
    private $progpage = null;
    private $gpropage = null;
    private $wpquery = null;
    private $getpar = null;
    private $status = null; #inactive #pending #processing #completed
   
    public function __construct()
    {
       if($this->head===null) $this->head = new HE();
       if($this->form===null) $this->form = new EF();
       if($this->info===null) $this->info = new IP(); 
       if($this->confpage===null) $this->confpage = new CP();
       if($this->progpage===null) $this->progpage  = new PP();
       if($this->gpropage===null) $this->gpropage  = new GP();
       if($this->postform===null) $this->postform = new SimpBeatFEPostForm();
       if($this->confedit===null) $this->confedit = new SimpBeatFEConfirmEdition();
       if($this->wpquery===null) $this->wpquery = new SimpBeatFEQueryProducts();
       if($this->getpar===null) $this->getpar = new SimpBeatFEGetParameter();       
    }

    public function addDashMenu( )
    {
        if(is_admin() ){   
            add_action('admin_menu', [$this, 'dashMenu']);	
            add_action('admin_init', [$this, 'includeEditionScript']);	
            add_action('admin_enqueue_scripts', [$this, 'includeBackStyle']);
        }       
    }

    public function dashMenu()
    {   
        # Validate user permissions
        
        if (!current_user_can('manage_options') || !is_admin()) {
           wp_die('Unauthorized Access');
        }

        # Add menu and submenu pages
        add_menu_page(
            __('SimpleBeat','simplebeat-filter-edit'),
            __('SimpleBeat', 'simplebeat-filter-edit'),
            CF::$plprfx,
            CF::$plprfx,
            [$this, 'prBulkEditDash']
        );
        add_submenu_page( 
            CF::$plprfx, 
            'Filter & Edit', 
            'Filter & Edit', 
            'manage_options',
          CF::$plprfx.'_dashboard', 
            [$this, 'prBulkEditDash'] 
        );
        add_submenu_page( 
            CF::$plprfx, 
            'Doc', 
            'Doc', 
            'manage_options',
           CF::$plprfx.'_info', 
            [$this, 'prBulkEditInfo']
        ); 
        add_submenu_page( 
            CF::$plprfx, 
            'Go Pro', 
            'Go Pro', 
            'manage_options',
           CF::$plprfx.'_gopro', 
            [$this, 'prBulkEditGopro']
        );
    }


    public function prBulkEditDash()
    { 
        # Validate nonce
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            check_admin_referer('simpbeatfe_edit_form'); 
        }
        # print header
        echo wp_kses($this->head->print(null), CF::$htmls); 

        $this->status = get_option(CF::$plprfx.'_status');

        # Exit if WC is not active
        if(!class_exists('woocommerce')){
            echo "</br><pre><h4><b>WOOCOMMERCE is required!</b></h4></pre>
                 <i>Please install/activate Woocommerce plugin";
            return;
        }         

        # STEP 1
        # submit edition status is now pending
        if(isset($_POST['start_edit'])){
            if($this->confedit->confirmation()!=NULL && is_array($this->confedit->confirmation())){
                $this->status='pending';
                update_option(CF::$plprfx.'_status','pending');               
            } elseif($this->confedit->confirmation()==='recicle'){
                echo "</br><pre class='warn'><h4><b>No products found</b></h4></pre>";
            }
            else {
                echo "</br><pre class='warn'><h4><b>Insufficient data provided</b></h4></pre>";
            }
        }

        # STEP 2
        $data = unserialize(get_option(CF::$plprfx.'_current_edit'));

        # submit confirmation - Edition request is confirmed - status is processing
        if(isset($_POST['execute_edit'])){
            $this->status='processing';
            update_option(CF::$plprfx.'_status','processing');         
        }

        #CANCEL
        if(isset($_POST['cancel_edit'])){
            $this->status='inactive';
            update_option(CF::$plprfx.'_status','inactive');
            echo wp_kses($this->form->print($data), CF::$htmls);

        } elseif($this->status==='inactive'||$this->status==='completed'){           
            echo wp_kses($this->form->print(null), CF::$htmls);
        }

        # display Status = pending
        if($this->status==='pending'){

            if($data&&$data['count']>0){
                $posts = $this->wpquery->doWPQuery($data['query']);
                echo wp_kses($this->confpage->print($posts), CF::$htmls);
            } else {
                update_option(CF::$plprfx.'_status','inactive');
            }
        }
        
        # Display Status = processing
        if($this->status==='processing'){
            echo wp_kses($this->progpage->print([]), CF::$htmls);
        }
            //echo "Plugin Status is: " . esc_html($this->status);
    }

    public function prBulkEditInfo()
    {
        # print header
        echo wp_kses($this->head->print(null), CF::$htmls);

        # print content
        echo wp_kses($this->info->print(null), CF::$htmls);
    }

     public function prBulkEditGopro()
    {
        # print header
        echo wp_kses($this->head->print(null), CF::$htmls);

        # print content
        echo wp_kses($this->gpropage->print(null), CF::$htmls);
    }

    public function includeEditionScript()
    {
        if($this->getpar->getUrlPar('page') == CF::$plprfx.'_dashboard'){
            wp_register_script('productbe',CF::$pluurl.'scripts/js/prbulkedit_backend.js', [], '1.0.0', true);
            wp_enqueue_script('productbe');

            wp_register_script('progress-view',CF::$pluurl.'scripts/js/progress-view.js', [], '1.0.0', true);
            wp_enqueue_script('progress-view');

            wp_register_script('selectj2', CF::$pluurl.'scripts/js/select2.min.js', array('jquery'), '4.1.0', true);
            wp_enqueue_script('selectj2');
            wp_enqueue_style('selectc2', CF::$pluurl.'scripts/css/select2.min.css', [], '4.1.0'. true);
        }
    }

    public function includeBackStyle()
    {
        if($this->getpar->getUrlPar('page') == CF::$plprfx.'_dashboard'
            || $this->getpar->getUrlPar('page') == CF::$plprfx.'_info'
            || $this->getpar->getUrlPar('page') == CF::$plprfx.'_gopro'){
                wp_enqueue_style('simpbeatfe-main-style', CF::$pluurl.'scripts/css/prbulkedit_backend.css', [], '0.0.1');
        }
    }

}
