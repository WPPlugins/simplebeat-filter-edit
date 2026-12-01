<?php
namespace SimpleBeatFilterEdit\includes;
use WC_Product;

class SimpBeatFEEditPrices
{
    private $valnegs = null;

    public function __construct()
    {
        if($this->valnegs === null) $this->valnegs = new SimpBeatFEValidateNegativeVals();
    }

    public function editNewPrice(int $newprice, int $id)
    {
        $product = wc_get_product( $id );
        if($product->is_type( 'variable' )) return;

            if(!empty(get_post_meta( $id, '_sale_price')[0])){
                $sprice = get_post_meta( $id, '_sale_price');       
                update_post_meta( $id, '_price', intval($sprice[0]));
                update_post_meta( $id, '_regular_price',$newprice);
            } 
            else{
                update_post_meta( $id, '_regular_price',$newprice);
                update_post_meta( $id, '_price',$newprice);   
            } 
    }

    public function modifyPrice(array $mod, int $id)
    {
        if(!get_post_meta( $id, '_price')||!get_post_meta( $id, '_regular_price')) return;
        
        $product = wc_get_product( $id );
        if($product->is_type( 'variable' )) return;

        $curr_price = intval(get_post_meta($id, '_price')[0]);
        $reg_price = intval(get_post_meta($id, '_regular_price')[0]);
        $mod_pr = $mod['mod_price'];        
        $rg_pr = '';
        
        // Build prices
        if($mod_pr>0&&$mod['mod_pr_dir']=='+'){
            if($mod['mod_pr_mod']=='per'){               
                $rg_pr = $reg_price+($reg_price/100*$mod_pr);            
            }
            if($mod['mod_pr_mod']=='num'){              
                $rg_pr = $reg_price+$mod_pr;
            }
        }
        if($mod_pr>0&&$mod['mod_pr_dir']=='-'){
            if($mod['mod_pr_mod']=='per'){               
                $rg_pr = $reg_price-($reg_price/100*$mod_pr);            
            }
            if($mod['mod_pr_mod']=='num'){             
                $rg_pr = $reg_price-$mod_pr; 
            }
        }
        if($rg_pr==='' || !$this->valnegs->isNegativeVal($rg_pr)) return;

        // Edit prices
        $sale_price = false;
        if(get_post_meta($id, '_sale_price')){
            $sale_price = intval(get_post_meta($id, '_sale_price')[0]);
        }
        // has sale price
        if($sale_price){
               // Edit / ignore Sale price
                $sal_pri = $sale_price * ($rg_pr / $reg_price);
                if(isset($mod['on_sale_mod'])&&$mod['on_sale_mod']=='ignore'){
                    $sal_pri = $sale_price;
                }
            update_post_meta( $id, '_regular_price',$rg_pr);
            update_post_meta( $id, '_price', $sal_pri);
            update_post_meta( $id, '_sale_price', $sal_pri);
        // without sale price
        } else{
            update_post_meta( $id, '_regular_price',$rg_pr);
            update_post_meta( $id, '_price',$rg_pr);
        }
    }

    public function salePriceManage(array $mod, int $id)
    {
        $prod = wc_get_product( $id );
        if($prod->is_type( 'variable' )) return;
        $product = wc_get_product( $id );

        $sale_pr_set = $mod['set_on_sale']??NULL;
        $sale_pr_mode = $mod['on_sale_mod']??NULL;
        $sale_pr_int = $mod['slpr_dec']??NULL;
        $sale_pr_decr = $mod['set_sapr_dec']??NULL;
       
        if($sale_pr_mode){
            if($sale_pr_mode=='unset'){
              $product->set_sale_price('');
              $product->save();
              return;
            }
            if($sale_pr_mode=='set'){
                if($sale_pr_set&&$sale_pr_set>0){
                   $product->set_sale_price($sale_pr_set);
                   $product->save();      
                }
               if(isset($sale_pr_int)){
                   $price = $product->get_regular_price();
                    if($sale_pr_decr=='num'){                       
                        $s_pr = $price - $sale_pr_int;
                        $product->set_sale_price($s_pr);
                        $product->save();                                   
                    }
                    if($sale_pr_decr=='per'){
                       $ss_pr =  $price-($price/100*$sale_pr_int);
                       $product->set_sale_price($ss_pr);
                       $product->save();                  
                    }
                }
            }           
        }    
    }

} 