<?php
namespace SimpleBeatFilterEdit\includes;

/**
 * Validates if given value is a positive number 
 *
 * @package SimpleBeatFilterEdit\backend\includes
 * @author woopy plugins
 * @since 0.1.0
 */

class SimpBeatFEValidateNegativeVals
{
    /**
     * Validates negative values
     * 
     * Validates if its positive number, this is used 
     * to force price edition when negative prices results on price edits
     * 
     * @param mixed $int string|int|array number(s) to validate
     * @return bool true if number is positive | false if not
     */
    public static function isNegativeVal(mixed $int)
    {
        if (is_array($int)) {
            foreach ($int as $n) {
                if (!is_numeric($n)) {
                    return false;
                }
            }
            return true;
        }
        if (!is_numeric($int)) {
            return false;
        }
        return (float)$int > 0;
    }
}



