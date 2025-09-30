<?php
namespace SimpleBeatFilterEdit\includes;

/**
 * Class to query products based on filter parameters
 * 
 * @package SimpleBeatFilterEdit
 * @subpackage Includes
 * @since 0.1.0
 * @author Woopy Plugins 
 * @link https://github.com/woocommerce/woocommerce/wiki/wc_get_products-and-WC_Product_Query
*/
class SimpBeatFEQueryProducts
{
    public function doWPQuery(array $inputs) :array
    
    {         
        $empty = true;
        $added_ids = [];
        $orandfilter = null;
        
        if($inputs===null) return [];

        // Set default inputs
        $orandcat = isset($inputs['orand_filter_prcat']) ? $inputs['orand_filter_prcat'] : 'OR';       
        $orandtag = isset($inputs['orand_filter_prtag']) ? $inputs['orand_filter_prtag'] : 'OR';
        $all = array_key_exists('selectall', $inputs)?$inputs['selectall']:false;
        $cats = array_key_exists('cats', $inputs)?$inputs['cats']:false;
        $tags = array_key_exists('tags', $inputs)?$inputs['tags']:false;        
        $strictcat = array_key_exists('strict_cats', $inputs)?$inputs['strict_cats']:false;
        $stricttag = array_key_exists('strict_tags', $inputs)?$inputs['strict_tags']:false;
        $stockstat = array_key_exists('stock_status', $inputs)?$inputs['stock_status']:false;
        $prtype = array_key_exists('pr_type', $inputs)?$inputs['pr_type']:false;
        $productids = array_key_exists('productids', $inputs)?$inputs['productids']:false;
        $productexc = array_key_exists('productexclude', $inputs)?$inputs['productexclude']:false;

        $args['limit'] = -1;
        $args['return'] = 'ids';

        if(!empty($all)){
            $empty = false;
        }

        if(!empty($cats)) {
            $empty = false;            
            for ($ct=0; $ct < count($cats) ; $ct++) { 
                $cats[$ct] = intval($cats[$ct]);             
            }
            $args['product_category_id'] = $cats;
        }

        if(!empty($tags)){
            $empty = false;
            for ($tg=0; $tg < count($tags) ; $tg++) { 
                $tags[$tg] = intval($tags[$tg]);             
            }
            $args['product_tag_id'] = $tags;
        }

        if(!empty($stockstat)){
            // 'outofstock' or 'instock'.
            $empty = false;
            $args['stock_status'] = $stockstat;
        }
        
        if(!empty($prtype)){
            // 'external', 'grouped', 'simple', 'variable' or custom type
            $empty = false;
            $args['type']  = $prtype;
        }

        if(!empty($productids)){
            // add product manually         
            $added_ids = wc_get_products(['return'=>'ids','include'=>explode(',', $productids)]);          
        }

        // exclude product manually  
        $excludes =  false;
        if(!empty($productexc) && preg_match('/^[0-9]+(?:,[0-9]+)*$/', $productexc)){
           //$args['exclude'] = explode(',', $productexc);
           $excludes = explode(',', $productexc);
        }
 
        if($empty===false){
            $filter_params= [
                            'taxonomies'=>[$cats, $tags],
                            'orands'=>[$orandcat, $orandtag],
                            'strict'=>[$strictcat, $stricttag]
                            ];
                
                           // $args['paginate'] = true;
                            $args['offset'] = 4;
                            
            $query = wc_get_products($args);

            $afterexclude = [];

            if($excludes){                
                for ($q=0; $q < count($query) ; $q++) {                     
                    if(in_array($query[$q],$excludes)){
                       continue;
                    }
                    $afterexclude[]=$query[$q];
                }
            } else {
                 $afterexclude=$query;
            }

            $orandfilter = $this->filter_posts($afterexclude, $filter_params);
            if( $added_ids){
                $orandfilter  = [...$orandfilter, ...$added_ids];
            }

            return $orandfilter;

        } else {
            return $added_ids;
        }        
        return ['error'=>'Empty query parameters'];
    }

    private function filter_posts(array $query, array $params) :array
    {
        $cats = $params['taxonomies'][0];
        $tags = $params['taxonomies'][1];
        $orandcat = $params['orands'][0];
        $orandtag = $params['orands'][1];
        $strictcat = $params['strict'][0];
        $stricttag = $params['strict'][1];
    
        $filter_taxs = [];        
    
        foreach ($query as $post_id) {
            $post_cats = wp_get_post_terms($post_id, 'product_cat', ['fields' => 'ids']);
    
            if($orandcat==="AND"){
                $match = array_intersect($post_cats, $cats);                
                if($strictcat==true && $match===$cats && count($post_cats)===count($cats)){               
                        $filter_taxs[] = $post_id;                  
                }
                if($strictcat==false){
                    if($match && count($match) == count($cats)){
                        $filter_taxs[] = $post_id;
                    }
                }
            } else {
                if($strictcat==true && count($post_cats) == 1){
                    $filter_taxs[] = $post_id;
                }
                if($strictcat==false){
                    $filter_taxs = $query;  
                }                
            }
        }
       
        $n_query = count($filter_taxs)>0?$filter_taxs:$query; 
        $filtered = [];

        foreach ($n_query as $postid) {            
         $post_tags = wp_get_post_terms($postid, 'product_tag', ['fields' => 'ids']);
   
            if($orandtag==="AND"){
                $match1 = array_intersect($post_tags, $tags);      
                
                if($stricttag==true && $match1===$tags && count($post_tags)===count($tags)){   
                              
            
                        $filtered[] = $postid;                  
                }
                if($stricttag==false){
                    if($match1 && count($match1) == count($tags)){
                        $filtered[] = $postid;
                    }
                }
            } else {
                if($stricttag==true && count($post_tags) == 1){
                    $filtered[] = $postid;
                }
                if($stricttag==false){
                    $filtered = $filter_taxs;  
                }                
            }
        }        
        return $filtered;
    }

}
