<?php
declare(strict_types=1);
namespace SimpleBeatFilterEdit;

/**
 * @link              https://woopy.cyou/
 * @since             0.0.1
 * @package           SimpleBeatFilterEdit
 * Plugin Name:       SimpleBeat - Filter & Edit
 * Plugin URI:        https://woopy.cyou/
 * Description:       Lightweight, simple, yet effective and powerful plugin for bulk editing product prices and taxonomies.
 * Version:           1.0.2
 * Author:            Sebastopolys
 * Author URI:        https://profiles.wordpress.org/sebastopolys/
 * License:           GPL v2 or later
 * Text Domain:       simplebeat-filter-edit
 */

defined( 'ABSPATH' ) || exit;

// PHP Autoloader
if(file_exists(__DIR__.'/SimpleBeatAutoloader.php') && file_exists(__FILE__) && __FILE__ )
{
    require plugin_dir_path(__FILE__).'SimpleBeatAutoloader.php';
    SimpleBeatAutoloader::start();
}

// Composer autoloader
if(file_exists(__DIR__.'/vendor/autoload.php') && file_exists(__FILE__) && __FILE__)
{
    require __DIR__.'/vendor/autoload.php';
}

// Validate Init class
if(!class_exists(__NAMESPACE__ . '\\SimpBeatFEInit'))
{
    die("Error. Please deactivate plugin");
}

// Run class Init if is admin or triggering cron hooks
if (is_admin() || (defined('DOING_CRON') && DOING_CRON)) {
    $st = new SimpBeatFEInit();
    $st->start();
}
