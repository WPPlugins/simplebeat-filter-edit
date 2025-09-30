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


    
   public function editLoop6(array $data, array $ids, int $chunk_size = 10) : bool
    {
        // Obtener offset actual
        $offset = get_option(CF::$plprfx . '_offset');
        if ($offset === false) $offset = 0;

        $total_ids = count($ids);
        $completed = false;

        // Tomar solo el chunk correspondiente
        $chunk = array_slice($ids, $offset, $chunk_size);
        if (empty($chunk)) {
            // Ya no hay nada que procesar
            $completed = true;
            update_option(CF::$plprfx . '_status', 'completed');
            update_option(CF::$plprfx . '_offset', 0);
            $data['status'] = 'completed';
            update_option(CF::$plprfx . '_current_edit', serialize($data));
            return $completed;
        }

        // Procesar cada producto del chunk
        foreach ($chunk as $id) {
            if (array_key_exists('new_price', $data['edition'])) {
                $this->edprs->editNewPrice($data['edition']['new_price'], $id);
            }
            if (array_key_exists('mod_price', $data['edition'])) {
                $this->edprs->modifyPrice($data['edition'], $id);
            }
            if (array_key_exists('tags', $data['edition'])) {
                $this->edtax->editTaxs($data['edition']['tags'], $id);
            }
            if (array_key_exists('categories', $data['edition'])) {
                $this->edtax->editTaxs($data['edition']['categories'], $id);
            }
            if (array_key_exists('on_sale_mod', $data['edition'])) {
                $this->edprs->salePriceManage($data['edition'], $id);
            }
        }

        // Actualizar offset después de procesar el chunk
        $offset += count($chunk);
        update_option(CF::$plprfx . '_offset', $offset);

        // Actualizar progreso en la DB
        $data['processed_items'] = $offset;
        $data['total_items'] = $total_ids;
        update_option(CF::$plprfx . '_current_edit', serialize($data));

        // Si llegamos al final, marcar completado
        if ($offset >= $total_ids) {
            $completed = true;
            update_option(CF::$plprfx . '_status', 'completed');
            update_option(CF::$plprfx . '_offset', 0);
            $data['status'] = 'completed';
            update_option(CF::$plprfx . '_current_edit', serialize($data));
        }

        return $completed;
    }

    
}
  