<?php
namespace SimpleBeatFilterEdit\includes;
 

class SimpBeatFEEditTaxonomies
{
        public function editTaxs(array $act , int $id)
        {    
                if(array_key_exists('Woopy_add_cat',$act)){
                    $this->addTaxonomies('product_cat',$act['Woopy_add_cat'], $id);
                }
                if(array_key_exists('Woopy_remove_cat',$act)){
                    $this->removeTaxonomies('product_cat',$act['Woopy_remove_cat'], $id);
                }
                if(array_key_exists('Woopy_add_tag',$act)){ 
                    $this->addTaxonomies('product_tag',$act['Woopy_add_tag'], $id);
                } 
                if(array_key_exists('Woopy_remove_tag',$act)){
                    $this->removeTaxonomies('product_tag',$act['Woopy_remove_tag'], $id);
                }                
        }    

        public function addTaxonomies(string $tax, array $ids, int $id)
        {            
            $ids = array_filter(array_unique(array_map('absint', $ids)));
            if (empty($ids) || !taxonomy_exists($tax) || $id <= 0) {
                return;
            }

            wp_set_object_terms($id, $ids, $tax, true);
        }

        public function removeTaxonomies(string $tax, array $ids, int $id)
        {
            $ids = array_filter(array_unique(array_map('absint', $ids)));
            if (empty($ids) || !taxonomy_exists($tax) || $id <= 0) {
                return;
            }
            
            wp_remove_object_terms($id, $ids, $tax);
        }
        

        /*
        public function addTaxonomies(string $tax, array $ids, int $id)
        {
            $slugs = [];
            for ($m=0; $m < count($ids); $m++) { 
                $slugs[] = get_term($ids[$m])->slug;                    
            }           
            wp_set_object_terms($id, $slugs, $tax, true);
        }

        public function removeTaxonomies(string $tax, array $ids, int $id)
        {     
            $slugd = [];
            for ($vm=0; $vm < count($ids); $vm++) { 
                $slugd[] = get_term($ids[$vm])->slug;     
            }
 
            wp_remove_object_terms($id, $slugd, $tax, true); 
        }
            */

}

