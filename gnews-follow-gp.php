<?php
/*
Plugin Name:       Google News Follow Us
Description:       Ajoute un bloc Gutenberg "Suivez-nous sur Google News" dans les articles ou templates GeneratePress Elements.
Version:           1.1
Author:            Mathieu RIANDET
Requires at least: 5.8
Requires PHP:      7.4
Tested up to:      6.7
License:           GPL v2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html
Text Domain:       gnews-follow-gp
Update URI:        false
*/

if ( ! defined( 'ABSPATH' ) ) exit;

function gnf_register_block() {
    wp_register_script(
        'gnf-block',
        plugins_url('assets/block.js', __FILE__),
        array('wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components'),
        filemtime(plugin_dir_path(__FILE__) . 'assets/block.js')
    );

    wp_register_style(
        'gnf-block-editor',
        plugins_url('assets/editor.css', __FILE__),
        array(),
        filemtime(plugin_dir_path(__FILE__) . 'assets/editor.css')
    );

    wp_register_style(
        'gnf-block-front',
        plugins_url('assets/style.css', __FILE__),
        array(),
        filemtime(plugin_dir_path(__FILE__) . 'assets/style.css')
    );

    register_block_type('gnf/follow-us', array(
        'editor_script' => 'gnf-block',
        'editor_style'  => 'gnf-block-editor',
        'style'         => 'gnf-block-front',
    ));
}
add_action('init', 'gnf_register_block');