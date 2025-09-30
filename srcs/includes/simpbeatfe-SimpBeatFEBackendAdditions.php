<?php
namespace SimpleBeatFilterEdit\includes;

use SimpleBeatFilterEdit\SimpBeatFECONFIG as CF;
use SimpleBeatFilterEdit\templates\{SimpBeatFENoticeFirst as NF, SimpBeatFENoticeSecond as NS, SimpBeatFENoticeThird as NT};

class SimpBeatFEBackendAdditions
{
    private $plugin_file;
    private $reg_cron;
    private $notice_f;
    private $notice_s;
    private $notice_t; 

    public function __construct()
    {
        $this->plugin_file = 'simplebeat-filter-edit/SimpleBeatFilterEdit.php';
        $this->reg_cron = new SimpBeatFERegisterWPCron();
        $this->notice_f = new NF();
        $this->notice_s = new NS();
        $this->notice_t = new NT();
        $this->add_hooks();
    }

    private function add_hooks()
    {
        add_filter("plugin_action_links_{$this->plugin_file}", [$this, 'add_plugin_action_links']);
        add_filter('plugin_row_meta', [$this, 'add_plugin_row_meta'], 10, 2);

        add_action('admin_enqueue_scripts', [$this, 'enqueue_notice_script']);
        add_action('wp_ajax_simpbeatfe_dismiss_notice', [$this, 'simpbeatfe_dismiss_notice']);

        add_action('admin_notices', [$this, 'show_admin_notices']);

        add_action('simpbeatfe_sequence', [$this,'noticeSequence']);

        if(get_option('simpbeatfe_notice_id')===FALSE) return;

        $id_of_n = unserialize(get_option('simpbeatfe_notice_id'));

        if ($id_of_n['id'] >= 0 && $id_of_n['id'] <= 4
            && $id_of_n['state']===1)
        {
            $this->reg_cron->unregisterCron('simpbeatfe_sequence');
        }           
    }

    public function show_admin_notices()
    {
        $notice_data = unserialize(get_option('simpbeatfe_notice_id'));

        if (!current_user_can('manage_options')) return;

        // Invalid nonce
        if (!is_array($notice_data) || !isset($notice_data['id'], $notice_data['state'])) {
            return;
        }

        // Notice has been closed / don't show
        if ((int) $notice_data['state'] != 1) {
            return;
        }

        $notice_id = (int) $notice_data['id'];
        if($notice_data['id']===1){
            echo wp_kses($this->notice_f->print($notice_id), CF::$htmls);
        } elseif($notice_data['id']===2) {
            echo wp_kses($this->notice_s->print($notice_id), CF::$htmls);
        } elseif($notice_data['id']===3){
            echo wp_kses($this->notice_t->print($notice_id), CF::$htmls);
        }
    }

    public function enqueue_notice_script()
    {
        wp_enqueue_script(
            'pbe-notice-dismiss',
            plugins_url('scripts/js/admin-notice.js', __DIR__),
            ['jquery'],
            '1.0',
            true
        );
        wp_localize_script('pbe-notice-dismiss', 'simpbeatfe_postajax', ['ajaxurl' => admin_url( 'admin-ajax.php'), 'nonce'    => wp_create_nonce('simpbeatfe_dismiss_notice')]);   
        wp_enqueue_script('pbe-notice-dismiss');        
    }

    public function simpbeatfe_dismiss_notice()
    {
        check_ajax_referer('simpbeatfe_dismiss_notice', 'nonce');
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Invalid request');
        }       

        $notice_data = unserialize(get_option('simpbeatfe_notice_id'));
        $notice_data['state'] = 0;
        $notice_data['id']++;
        update_option('simpbeatfe_notice_id',serialize($notice_data));
        
        $this->reg_cron->registerCron('simpbeatfe_sequence',1);
        
        wp_send_json_success();
    }
      
    public function noticeSequence()
    {
        if ($seq = unserialize(get_option('simpbeatfe_notice_id'))) {
            if ((int) $seq['state'] === 0) {             
                $seq['state'] = 1;                    
                update_option('simpbeatfe_notice_id', serialize($seq));
            }            
        }
    }

    public function add_plugin_action_links(array $links): array
    {
        $settings_link = '<a href="' . admin_url('admin.php?page=simpbeatfe_dashboard') . '">Dashboard</a>';
        $docs_link = '<a href="' . admin_url('admin.php?page=simpbeatfe_info') . '" rel="noopener noreferrer">Docs</a>';

        array_unshift($links, $settings_link);
        $links[] = $docs_link;

        return $links;
    }

    public function add_plugin_row_meta(array $links, string $file): array
    {
        if ($file === $this->plugin_file) {        
            $links[] = '<a href="https://woopy.cyou/product/woopy-bulk-edit/" target="_blank" rel="noopener noreferrer">GO PRO!</a>';
        } 
        return $links;
    }
     
}
