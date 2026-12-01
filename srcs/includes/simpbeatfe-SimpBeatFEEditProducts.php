<?php
namespace SimpleBeatFilterEdit\includes;

use SimpleBeatFilterEdit\SimpBeatFECONFIG as CF;
 
class SimpBeatFEEditProducts
{
    private $edprs = null;
    private $edtax = null;

    public function __construct()
    {    
        $this->edprs = new SimpBeatFEEditPrices();
        $this->edtax = new SimpBeatFEEditTaxonomies();
    }

    public function editLoop(array $data, array $ids) : bool
    {
        $offset = get_option(CF::$plprfx.'_offset');
        if ($offset === false) {
            $offset = 0;
        }

        $completed = false;
        $max_its   = count($ids);
        $its       = 0;

        // Seguridad: máximo 3000 productos
        if ($max_its > 3000) {
            update_option(CF::$plprfx.'_status', 'failed');
            return false;
        }

        for ($o = $offset; $o < $max_its; $o++) {
            if (++$its > $max_its) {
                break;
            }

            if (array_key_exists('new_price', $data['edition'])) {
                $this->edprs->editNewPrice($data['edition']['new_price'], $ids[$o]);
            }
            if (array_key_exists('mod_price', $data['edition'])) {
                $this->edprs->modifyPrice($data['edition'], $ids[$o]);
            }
            if (array_key_exists('tags', $data['edition'])) {
                $this->edtax->editTaxs($data['edition']['tags'], $ids[$o]);
            }
            if (array_key_exists('categories', $data['edition'])) {
                $this->edtax->editTaxs($data['edition']['categories'], $ids[$o]);
            }
            if (array_key_exists('on_sale_mod', $data['edition'])) {
                $this->edprs->salePriceManage($data['edition'], $ids[$o]);
            }

            // actualizar offset
            $offset = $o + 1;
            update_option(CF::$plprfx.'_offset', $offset);

            if ($offset >= $data['count']) {
                update_option(CF::$plprfx.'_status', 'completed');
                update_option(CF::$plprfx.'_offset', 0);
                $completed = true;
                break;
            }
        }

        if (!$completed) {
            update_option(CF::$plprfx.'_status', 'in_progress');
        }

        return $completed;
    }
    
}  