<?php
/**
 * Plugin Name: Forazitech
 * Description: A plugin for Forazitech.
 * Version: 1.0
 * Author: Forazitech
 * License: GPL2
 */

defined('ABSPATH') or die('Direct access not allowed.');

class ForaziTech{
    private static $instance = null;
    public static function get_instance(){
        if(self::$instance == null) self::$instance = new self();
        return self::$instance;
    }

    public function __construct(){
        $this->init(  );
    }

    private function init(){
        $this->define_constants();
        $this->includes();
        $this->init_hooks();
    }

    private function define_constants(){
        define('FORAZITECH_VERSION', '1.0');
        define('FORAZITECH_PLUGIN_DIR', plugin_dir_path(__FILE__));
        define('FORAZITECH_PLUGIN_URL', plugin_dir_url(__FILE__));
    }

    private function includes(){

    }

    private function init_hooks(){
        add_action('wp_enqueue_scripts', [$this, 'register_scripts']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_scripts']);
    }

    public function register_scripts(){
        wp_register_script('gsap', "https://cdn.jsdelivr.net/npm/gsap@3.14.2/dist/gsap.min.js", [], FORAZITECH_VERSION, true);
        wp_register_script('SplitText', "https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/SplitText.min.js", ['gsap'], FORAZITECH_VERSION, true);
    }

    public function enqueue_frontend_scripts(){
        wp_enqueue_style('forazitech-style', FORAZITECH_PLUGIN_URL . 'assets/css/style.css', [], FORAZITECH_VERSION);
        wp_enqueue_script('forazitech-script', FORAZITECH_PLUGIN_URL . 'assets/js/script.js', [], FORAZITECH_VERSION, true);
    }
}

ForaziTech::get_instance();