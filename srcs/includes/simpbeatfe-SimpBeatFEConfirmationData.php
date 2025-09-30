<?php
namespace SimpleBeatFilterEdit\includes;

class SimpBeatFEConfirmationData
{

    public function queryMData(array $data) :array
    {
        $x = [];
        foreach ($data as $key => $value) {
            if(is_string($value)){
                $x[] = $this->queryMessage($key,$value);
            } elseif(is_array($value)){                
                $j = '';              
                $j .= $this->buildlist($value);               
                $x[] =  $this->queryMessage($key,$j);
            } else {
                continue;
            }
        }        
        return $x;
    }

    public function editMData(array $data) :array
    {
        $y = [];
        $simbol = '';
        foreach ($data as $key => $value) {
            if(!is_array($value)){
                if($key==='mod_price' && array_key_exists('mod_pr_mod',$data) && array_key_exists('mod_pr_dir',$data)){                  
                    $y[] = $this->editMessage('Modify price',$this->buildModifyPr($data['mod_price'],$data['mod_pr_mod'],$data['mod_pr_dir']));               

                } 
                
                elseif($key==='on_sale_mod'&&array_key_exists('set_on_sale',$data)){
                    $y[] = $this->editMessage('Set new On Sale price',$data['set_on_sale']);
                }               

                elseif($key==='slpr_dec'&&array_key_exists('set_sapr_dec',$data)){
                    if($data['set_sapr_dec']==='per')$simbol=' %';
                    $y[] = $this->editMessage('On sale price',$data['slpr_dec'].' '.$simbol.' lower than regular price');
                }

                elseif($key==='on_sale_mod'&&$data['on_sale_mod']!='set'){
                    $y[] = $this->editMessage('On Sale price',$data['on_sale_mod']);
                }
                
                else {
                    $y[] = $this->editMessage($key,$value);
                }
                
            } elseif(is_array($value)){
                if(array_key_exists('Woopy_remove_cat',$value)){                 
                    $y[] =  $this->editMessage('Remove Categories',$this->buildlist($value['Woopy_remove_cat']));
                }
                if(array_key_exists('Woopy_add_cat',$value)){                  
                    $y[] =  $this->editMessage('Add Categories',$this->buildlist($value['Woopy_add_cat']));
                }
                if(array_key_exists('Woopy_remove_tag',$value)){                 
                    $y[] =  $this->editMessage('Remove Tag',$this->buildlist($value['Woopy_remove_tag']));
                }
                if(array_key_exists('Woopy_add_tag',$value)){                 
                    $y[] =  $this->editMessage('Add Tag',$this->buildlist($value['Woopy_add_tag']));
                }        
            } else {
                continue;
            }
        } 
        return $y;
    }

    private function queryMessage(string $key, string $value) :string
    {
            $result = $key . ' = ' .strval($value);

            if($key==='selectall'&&$value==='select_all'){
                $result = "All products";
            } 
            if($key==='productids'&&!empty($value)){
                $result = 'Include products: ' . $value;
            }
            if($key==='cats'&&!empty($value)){
                $result = 'Categories: ' . $value; 
            }
            if($key==='tags'&&!empty($value)){
                $result = 'Tags: ' . $value; 
            }
            if(($key==='orand_filter_prcat'||$key==='orand_filter_prtag')&&!empty($value)){
                $result = 'Operator: ' . $value;
            }
            if(($key==='strict_cats'||$key==='strict_tags')===true){
                $result = 'Strict mode';
            }

            return $result;
            
    }
    
    private function editMessage(string $key, string $value) :string
    {
            $result = $key . ': ' . $value;
            
            if(($key==='categories'||$key==='tags')&&!empty($value)){
                $result = $value;
            }
            if($key==='new_price'){
                $result = 'Set new price: ' . $value;
            }      
            // data has been forked with other data,  don't show     
            if($key==='mod_pr_mod'||$key==='mod_pr_dir'||$key==='set_on_sale'||$key==='slpr_dec'||$key==='set_sapr_dec'||$key==='on_sale_mod'){
                $result = '';
            }        

            return $result;
    }

    private function buildlist($list){
            $j = '';
            $l = 0;
            foreach ($list as $val) {  
                    if($l>0){ $j.=', ';}                  
                    $j .=get_term($val)->name;
                    $l++;
                }
                return $j;
    }
    
    private function buildModifyPr($price, $mod, $dir) :string
    {
        if($price || $mod || $dir)$simbol = '';
        if($mod==='per')$simbol=' %';
        if($dir==='+')$direction = 'Increase ';
        if($dir==='-')$direction = 'Decrease ';

        return $direction . $price . $simbol;
    }

}
