<?php
namespace SimpleBeatFilterEdit\includes;

class SimpBeatFEGetTaxonomies
{    
    private static $args = [ 'hide_empty' => false];

    public function getPostTax( string $tax) :array
    {   
        $returnpost = [];         
    
        if($tax=='cats'){    
            $taxs = get_categories(self::$args);
        }
        if($tax=='tags'){
            $taxs = get_tags(self::$args);
        }

        if(count($taxs)==0) return[];

        for ($i=0; $i<count($taxs); $i++) {
            $dump = ['name'=>$taxs[$i]->name,'id'=>$taxs[$i]->term_id];
            $returnpost[] = $dump;
        }
        return $returnpost;
    }

    public function getProductTax( string $tax) :array
    {
        $returnproduct = [];   
 
        if($tax=='cats'){    
            $wooarg = ['taxonomy' => 'product_cat', 'hide_empty'=>false];
             $i = $j = 1;           
        }
        if($tax=='tags'){
            $wooarg = ['taxonomy'  => 'product_tag', 'hide_empty'=>false];
            $i = $j = 0;            
        }

        $product_taxs = get_terms($wooarg);

        $default_tax = get_term(get_option( 'default_product_cat' ));

        if(!is_array($product_taxs)) return $returnproduct;
        
        if($tax=='cats'){ 
            for ($i; $i<=count($product_taxs); $i++) {
                // Fixed : TODO LOG #21
                if(!array_key_exists($i, $product_taxs)) continue;       
                $damp = ['name'=>$product_taxs[$i]->name,'id'=>$product_taxs[$i]->term_id];
                $returnproduct[] = $damp;
             } 
            $returnproduct[] = ['name'=>$default_tax->name,'id'=>$default_tax->term_id]; 
        }
        if($tax=='tags'){
            for ($j; $j < count($product_taxs); $j++) {
                if(!array_key_exists($j, $product_taxs)) continue;            
                $damp = ['name'=>$product_taxs[$j]->name,'id'=>$product_taxs[$j]->term_id];
                $returnproduct[] = $damp;
             } 
        } 
        return $returnproduct;
    }
}
