<?php
namespace SimpleBeatFilterEdit\includes;

class SimpBeatFESelectTaxonomies
{
    public $gettax = NULL;

    public function __construct()
    {
        $this->gettax = new SimpBeatFEGetTaxonomies();    
    }

    public function targetSelectProducts($tax, $name, $label, array $edit = [], string $orand = 'OR', bool $strict = false) :string
    {
        if(!$name || !$tax ) return '';
 
        if($tax=='cats'){
            $id = $name.'_prcat';
            $inp_id = $name.'_pr_cat';          
        } 
        if($tax=='tags'){
            $id = $name.'_prtag';
            $inp_id = $name.'_pr_tag';
        } 
        
        $out_pr = '';
        $out_pr .= '<div id="'.$id.'" class="hidden_div form_field"><label for="'.$inp_id.'" style="font-weight:400;">'.$label.':</label><select id="'.$inp_id.'" multiple name="'.$inp_id.'[]">';
 
        foreach ($this->gettax->getProductTax($tax) as $arrvel) {

            $isSelected = in_array((string)$arrvel['id'], array_map('strval', $edit), true);
            $selectedAttr = $isSelected ? ' selected="selected"' : '';
            $out_pr .= '<option value="'.$arrvel['id'].'"' . $selectedAttr . '>'.$arrvel['name'].'</option>';
        }                            
        $out_pr .=  '</select>';

        if($name == 'filter'){
            $out_pr .=  $this->orAndOption($id, $orand);
            $out_pr .= $this->strictMode($tax, 'Strict', $strict);
        }

        $out_pr .= '</div>';
        return $out_pr;
   }

   private function orAndOption(string $name, string $orand) : string 
   {
        $rad  = '<input type="radio" name="orand_'.$name.'" id="or_'.$name.'" value="OR"'.($orand==='OR'?' checked="checked"':'').'/>';
        $rad .= '<label for="or_'.$name.'">Or:</label>';
        $rad .= '<input type="radio" name="orand_'.$name.'" id="and_'.$name.'" value="AND"'.($orand==='AND'?' checked="checked"':'').'/>';
        $rad .= '<label for="and_'.$name.'">And:</label>';
        return $rad;
    }

    private function strictMode(string $name, string $label, bool $strict) : string 
    {
        $strmod  = '<input type="checkbox" id="strict_'.$name.'" name="strict_'.$name.'" value="true"'.($strict ? ' checked="checked"' : '').'>';
        $strmod .= '<label for="strict_'.$name.'">'.$label.'</label>';
        return $strmod;
    }

}