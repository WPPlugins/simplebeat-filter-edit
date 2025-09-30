<?php
namespace SimpleBeatFilterEdit\templates;

use SimpleBeatFilterEdit\interfaces\SimpBeatFETempFile;
use GinsengHtml\ginsenghtml;
use function GinsengHtml\{div,h4,h3,h2,form,input,p,label,section,close,select,button,a,span};
use SimpleBeatFilterEdit\includes\SimpBeatFESelectTaxonomies as ST;

class SimpBeatFEEditForm implements SimpBeatFETempFile
{

    public function __construct()
    {
        new ginsenghtml();
    }

    public function print($data) :string
    {       
        $seltax = new ST();

        $select_all = ['type'=>'checkbox', 'id'=>'selall_chkbx', 'name'=>'select_all', 'value'=>'select_all'];
        $manual_ids = ['type'=>'text', 'id'=>'product_ids', 'name'=>'product_ids', 'value'=>'', 'placeholder'=>'IDs separated by comma'];
        $manual_idx = ['type'=>'text', 'id'=>'prod_exc', 'name'=>'prod_exc', 'value'=>'', 'placeholder'=>'IDs separated by comma'];
        $newprice = ['type'=>'number','name'=>'woopy_new_pr','min'=>'1','id'=>'woopy_new_pr']; #number
        $modifyprice = ['type'=>'number','name'=>'woopy_mod_pr','id'=>'woopy_mod_pr','min'=>'1']; #number
        $mode_dec = ['type'=>'radio','name'=>'mod_pr_directon','id'=>'mod_pr_decrease','value'=>'-'];
        $mode_inc = ['type'=>'radio','name'=>'mod_pr_directon','id'=>'mod_pr_increase','value'=>'+'];
        $mod_pr_num = ['type'=>'radio','id'=>'mod_pr_num','name'=>'mod_pr_mode','value'=>'num'];
        $mod_pr_per = ['type'=>'radio','name'=>'mod_pr_mode','id'=>'mod_pr_percent','value'=>'per'];
        $spr_ignore = ['type'=>'radio','name'=>'woopy_sale_mod','id'=>'sale_mod_ign','value'=>'ignore'];
        $spr_set = ['type'=>'radio','name'=>'woopy_sale_mod','id'=>'sale_mod_set','value'=>'set'];
        $spr_unset = ['type'=>'radio','name'=>'woopy_sale_mod','id'=>'sale_mod_uns','value'=>'unset'];
        $set_spr_val = ['type'=>'number','min'=>'1','name'=>'set_sale_price_int','id'=>'set_sale_price_int']; #number
        $dec_spr = ['type'=>'number','min'=>'1','name'=>'set_sale_price_dec','id'=>'set_sale_price_dec']; #number
        $dec_spr_num = ['type'=>'radio','id'=>'set_sl_pr','name'=>'mod_set_sl','value'=>'num'];
        $dec_spr_per = ['type'=>'radio','name'=>'mod_set_sl','id'=>'mod_sl_percent','value'=>'per'];      

                    $query = is_array($data) && array_key_exists('query', $data) ? $data['query'] : [];
                    $edit = is_array($data) && array_key_exists('edition', $data) ? $data['edition'] : [];

                    // FILTERS
                    if(array_key_exists('selectall',$query)){
                        $select_all['checked'] = 'checked';                
                    }        
                    $manual_ids['value'] = array_key_exists('productids',$query)?$query['productids']:'';
                    $manual_idx['value'] = array_key_exists('productexclude',$query)?$query['productexclude']:'';
                    $cats = isset($query['cats']) ? $query['cats'] : [];
                    $tags = isset($query['tags']) ? $query['tags'] : [];
                    $orand_cat = isset($query['orand_filter_prcat']) ? $query['orand_filter_prcat'] : '';
                    $orand_tag = isset($query['orand_filter_prtag']) ? $query['orand_filter_prtag'] : '';
                    $strict_cat = isset($query['strict_cats']) ? $query['strict_cats'] : false; 
                    $strict_tag = isset($query['strict_tags']) ? $query['strict_tags'] : false;   
                
                    // EDITS         
                    $rem_cat = isset($edit['categories']['Woopy_remove_cat'])?$edit['categories']['Woopy_remove_cat']:[];
                    $add_cat = isset($edit['categories']['Woopy_add_cat'])?$edit['categories']['Woopy_add_cat']:[];         
                    $rem_tag = isset($edit['tags']['Woopy_remove_tag'])?$edit['tags']['Woopy_remove_tag']:[];
                    $add_tag = isset($edit['tags']['Woopy_add_tag'])?$edit['tags']['Woopy_add_tag']:[];
                
                    // PRICE
                    $newprice['value'] = isset($edit['new_price']) ? $edit['new_price'] : '';
                    $modifyprice['value'] = isset($edit['mod_price']) ? $edit['mod_price'] : '';
                    $mod_pr_dir = isset($edit['mod_pr_dir'])?$edit['mod_pr_dir']:'';            
                    if($mod_pr_dir=='-') $mode_dec['checked'] = 'checked';
                    if($mod_pr_dir=='+') $mode_inc['checked'] = 'checked';            
                    $mod_pr_val = isset($edit['mod_pr_mod'])?$edit['mod_pr_mod']:'';
                    if($mod_pr_val=='num') $mod_pr_num['checked'] = 'checked';
                    if($mod_pr_val=='per') $mod_pr_per['checked'] = 'checked';

                    // SALE PRICE
                    $sale_pr_mod = isset($edit['on_sale_mod'])?$edit['on_sale_mod']:'';
                    if($sale_pr_mod=='ignore') $spr_ignore['checked']='checked';
                    if($sale_pr_mod=='set') $spr_set['checked']='checked';
                    if($sale_pr_mod=='unset') $spr_unset['checked']='checked';
                    $set_sale_pr = isset($edit['set_on_sale'])?$edit['set_on_sale']:'';
                    if($set_sale_pr!='') $set_spr_val['value']=$set_sale_pr;
                    $dec_spr_set = isset($edit['slpr_dec'])?$edit['slpr_dec']:'';
                    if($dec_spr_set!='') $dec_spr['value']=$dec_spr_set;
                    $dec_spr_mod = isset($edit['set_sapr_dec'])?$edit['set_sapr_dec']:''; 
                    if($dec_spr_mod=='num') $dec_spr_num['checked']='checked';
                    if($dec_spr_mod=='per') $dec_spr_per['checked']='checked';            

        return  form(['method'=>'post','name'=>'edit_form','id'=>'edit_form'])
                    . section(['id'=>'target_section','class'=>'prbulkedit_section'])
                    . h2('Filter:')
                            . div(['id'=>'select_all'])
                                . label(['for'=>'selall_chkbx','content'=>'All Products'])
                                . input($select_all)
                                
                            . close('div')
                            . div(['id'=>'target_tax'])
                                . $seltax->targetSelectProducts('cats','filter','Categories', $cats, $orand_cat, $strict_cat)
                                . $seltax->targetSelectProducts('tags','filter','Tags', $tags, $orand_tag, $strict_tag)

                            . close('div')
                            . div(['id'=>'target_ids'])
                                . label(['for'=>'product_ids', 'content'=>'Include Products'])
                                . input($manual_ids)
                                . '<br/>'
                                . label(['for'=>'product_idx', 'content'=>'Exclude Products'])
                                . input($manual_idx)      
                            . close('div')

                    . close('section')
                    . section(['id'=>'edit_section','class'=>'prbulkedit_section'])
                    . h2('Edit:')
                        . div(['id'=>'taxonomies_div'])                              
                                . div(['id'=>'edit_categories'])
                                    . h4(['content'=>'Categories','style'=>'font-weight:600;'])                                  
                                    . $seltax->targetSelectProducts('cats', 'remove', 'Remove', $rem_cat)
                                    . $seltax->targetSelectProducts('cats', 'add', 'Add', $add_cat)   
                                . close('div')   
                                . div(['id'=>'edit_tags'])
                                    . h4(['content'=>'Tags','style'=>'font-weight:600;'])
                                    . $seltax->targetSelectProducts('tags','remove','Remove', $rem_tag)
                                    . $seltax->targetSelectProducts('tags','add','Add', $add_tag) 
                                . close('div')  
                        . close('div')
                         // Price
                         . div(['id'=>'pricediv'])      
                                         
                             . div(['id'=>'edit_prices'])
                             . h4(['content'=>'Price','style'=>'font-weight:600;'])
                                . div(FALSE)
                                    . label(['for'=>'woopy_new_pr','style'=>'font-weight:400;','content'=>'Set new price'])
                                    . input($newprice)
                                    . label(['for'=>'woopy_mod_pr','style'=>'font-weight:400;','content'=>'Modify price'])
                                    . input($modifyprice)
                                    . input($mode_dec)
                                    . label(['for'=>'mod_pr_decrease','content'=>'-'])
                                    . input($mode_inc)  
                                    . label(['for'=>'mod_pr_increase','content'=>'+'])
                                    . input($mod_pr_num)                                  
                                    . label(['for'=>'mod_pr_num','content'=>'num'])
                                    . input($mod_pr_per) 
                                    . label(['for'=>'mod_pr_percent','content'=>'%'])                                                             
                                . close('div')
                             . close('div')

                             . div(['id'=>'woopy_sale_price'])
                             . h4(['content'=>'On Sale Price','style'=>'font-weight:600;'])  
                                . div(FALSE)  
                                    . input($spr_ignore)                   
                                    . label(['for'=>'sale_mod_ign','content'=>'ignore'])
                                    . input($spr_set)                                                                            
                                    . label(['for'=>'sale_mod_set','content'=>'set'])
                                    . input($spr_unset)
                                    . label(['for'=>'sale_mod_uns','content'=>'unset'])                                     
                                     . div(['id'=>'slpr_edit'])                                             
                                         . div(['id'=>'woopy_set_slpr'])                                          
                                             . label(['for'=>'set_sale_price_int','style'=>'font-weight:400;','content'=>'Set sale price'])                        
                                             . input($set_spr_val)
                                             . label(['for'=>'set_sale_price_dec','style'=>'font-weight:400;','content'=>'Decrease from regular price'])
                                             . input($dec_spr)
                                             . input($dec_spr_num)
                                             . label(['for'=>'set_sl_pr','content'=>'num'])
                                             . input($dec_spr_per) 
                                             . label(['for'=>'mod_sl_percent','content'=>'%'])
                                                
                                         . close('div')                                           
                                     . close('div')
                                . close('div')                                     
                             . close('div')

                    . close('section')

                    . input(['type'=>'submit','name'=>'start_edit','class'=>'button button-primary','value'=>'Continue'])
                    . input(['type'=>'submit','name'=>'clear_all','style'=>'margin-left:25px;','class'=>'button button-primary','value'=>'Clear'])
                    . wp_nonce_field('simpbeatfe_edit_form')
                . close('form');
            
    }
    
}
