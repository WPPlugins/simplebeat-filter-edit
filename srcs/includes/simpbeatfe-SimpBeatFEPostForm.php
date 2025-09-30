<?php
namespace SimpleBeatFilterEdit\includes;

class SimpBeatFEPostForm
{
    private $result = null;

    public function processFormPost()
    {  
        if (!isset($_POST['_wpnonce']) || !wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'simpbeatfe_edit_form' ) ) {
            return  NULL;
        }
        if (!current_user_can('manage_options') || !is_admin()) {
            return NULL;
        }

        // FILTERS
        // All        
        if(isset($_POST['select_all'])){
            $this->result['query']['selectall']= sanitize_text_field(wp_unslash($_POST['select_all']));
        }

        // Product Ids
        if( isset($_POST['product_ids'])&&!empty($_POST['product_ids'])){
            $this->result['query']['productids']= sanitize_text_field(wp_unslash($_POST['product_ids']));
        }

        // Exclude products
        if(isset($_POST['prod_exc'])&&!empty($_POST['prod_exc'])){
            $this->result['query']['productexclude']= sanitize_text_field(wp_unslash($_POST['prod_exc']));
        }

        // Categories
        if(isset($_POST['filter_pr_cat'])){

            $this->result['query']['cats'] = map_deep(wp_unslash($_POST['filter_pr_cat']), 'sanitize_text_field');

            if(isset($_POST['orand_filter_prcat'])){
                $this->result['query']['orand_filter_prcat'] = sanitize_text_field(wp_unslash($_POST['orand_filter_prcat']));
            }
            if(isset($_POST['strict_cats'])){
                $this->result['query']['strict_cats'] = sanitize_text_field(wp_unslash($_POST['strict_cats']));
            }
        }
        
        // Tags
        if(isset($_POST['filter_pr_tag'])){
            $this->result['query']['tags']= map_deep(wp_unslash($_POST['filter_pr_tag']), 'sanitize_text_field');
            if(isset($_POST['orand_filter_prtag'])){
                $this->result['query']['orand_filter_prtag'] = sanitize_text_field(wp_unslash($_POST['orand_filter_prtag']));
            }
            if(isset($_POST['strict_tags'])){
                $this->result['query']['strict_tags'] = sanitize_text_field(wp_unslash($_POST['strict_tags']));
            }
        }
        
        // EDIT
        // taxonomies
        if(isset($_POST['remove_pr_cat'])){
            $this->result['edition']['categories']['Woopy_remove_cat'] = map_deep(wp_unslash($_POST['remove_pr_cat']), 'sanitize_text_field');
        }
        if(isset($_POST['add_pr_cat'])){
            $this->result['edition']['categories']['Woopy_add_cat'] = map_deep(wp_unslash($_POST['add_pr_cat']), 'sanitize_text_field');
        }
        if(isset($_POST['remove_pr_tag'])){
            $this->result['edition']['tags']['Woopy_remove_tag'] = map_deep(wp_unslash($_POST['remove_pr_tag']), 'sanitize_text_field');
        }
        if(isset($_POST['add_pr_tag'])){
            $this->result['edition']['tags']['Woopy_add_tag'] = map_deep(wp_unslash($_POST['add_pr_tag']), 'sanitize_text_field');
        }
        
        // price
        if(isset($_POST['woopy_new_pr'])&&$_POST['woopy_new_pr']>0){   
            $this->result['edition']['new_price'] = absint(wp_unslash($_POST['woopy_new_pr']));
        }
        if(isset($_POST['woopy_mod_pr'])&&$_POST['woopy_mod_pr']>0){  
            if(isset($_POST['mod_pr_mode']) && isset($_POST['mod_pr_directon'])){    
                $this->result['edition']['mod_price'] = absint(wp_unslash($_POST['woopy_mod_pr']));
                $this->result['edition']['mod_pr_mod'] = sanitize_text_field(wp_unslash($_POST['mod_pr_mode']));
                $this->result['edition']['mod_pr_dir'] = sanitize_text_field(wp_unslash($_POST['mod_pr_directon']));
            }
        }
    
        // sale price
        if(isset($_POST['woopy_sale_mod'])){
            $this->result['edition']['on_sale_mod'] = sanitize_text_field(wp_unslash($_POST['woopy_sale_mod']));
        }
        if(isset($_POST['set_sale_price_int'])&&$_POST['set_sale_price_int']>0){
            $this->result['edition']['set_on_sale'] = absint(wp_unslash($_POST['set_sale_price_int']));
        }
        if(isset($_POST['set_sale_price_dec'])&&$_POST['set_sale_price_dec']>0){
            if(isset($_POST['mod_set_sl'])){
                $this->result['edition']['slpr_dec'] = absint(wp_unslash($_POST['set_sale_price_dec']));
                $this->result['edition']['set_sapr_dec'] = sanitize_text_field(wp_unslash($_POST['mod_set_sl']));
            }
        }

        // VALIDATE    
        if(NULL===$this->result || !array_key_exists('query', $this->result) || !array_key_exists('edition', $this->result)){
            $this->result = NULL;
        }
        return $this->result;
    }
 
}
 