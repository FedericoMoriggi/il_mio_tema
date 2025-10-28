<?php

if ( ! function_exists( 'theme-setup' ) ) {
    function theme_setup() {
        function main_styles() {
            wp_enqueue_style(
                'style',
                get_template_directory_uri() . '/style.css',
            );
        }
        add_action( 'wp_enqueue_scripts', 'main_styles' );

        function main_scripts() {
            wp_enqueue_script(
                'main',
                get_template_directory_uri() . '/assets/scripts/main.js',
                array( 'jquery' ),
                '1.0',
                true
            );
            wp_register_script(
                'slick',
                get_template_directory_uri() . '/assets/packages/slick-1.8.1/slick/slick.min.js',
                array( 'main' ),
                '1.0',
                true
            );
            wp_register_script(
                'carousel',
                get_template_directory_uri() . '/blocks/carousel/carousel.js',
                array(  'slick' ),
                '1.0',
                true
            );
        }
        add_action( 'wp_enqueue_scripts', 'main_scripts' );
    }
    add_action( 'after_setup_theme', 'theme_setup' );
}


if( class_exists('acf') ) {
    function register_acf_blocks() {
        register_block_type( __DIR__ . '/blocks/carousel' );
    }
    add_action('init', 'register_acf_blocks');
}