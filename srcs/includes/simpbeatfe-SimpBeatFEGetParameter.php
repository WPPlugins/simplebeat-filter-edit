<?php 
namespace SimpleBeatFilterEdit\includes;

/**
 * Utility class to fetch a given GET parameter.
 * 
 * This class only reads and sanitizes $_GET parameters to determine
 * which internal plugin page is being accessed. 
 * These values are never used to perform any subsequent action,
 * so nonce validation is not required.
 * 
 * @package SimpleBeatFilterEdit\includes
 * @param string $par: name of URL parameter to be retrieved
 * @return string value of the given parameter 
 */

class SimpBeatFEGetParameter
{
	public function getUrlPar(string $par): string
    {
        if(!current_user_can('manage_options') || !is_admin()) {
            wp_die('Unauthorized Access');
        } 
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if(isset($_GET[$par])){ 
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return  sanitize_text_field(wp_unslash($_GET[$par]));
        } 

		return ''; 
    }
    
} 