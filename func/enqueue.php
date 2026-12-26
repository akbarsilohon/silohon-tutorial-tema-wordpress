<?php

add_action('admin_enqueue_scripts', function(){
    $allow = [
        'silohon'
    ];

    $page = isset($_GET['page']) ? sanitize_text_field(wp_unslash($_GET['page'])) : '';
    if(in_array($page, $allow, true)){
        wp_enqueue_media();
        wp_enqueue_style(
            'silohon-font-awesome',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css',
            [],
            null,
            'all'
        );

        wp_enqueue_style( 
            'silohon-admin-css', 
            SILOHON_URL . '/assets/css/admin.css',
            array(),
            fileatime(SILOHON_DIR . '/assets/css/admin.css'),
            'all'
        );

        wp_enqueue_script( 
            'silohon-admin-js', 
            SILOHON_URL . '/assets/js/admin.js', 
            array(), 
            fileatime( SILOHON_DIR . '/assets/js/admin.js'), 
            true
        );
    }
});

add_action('wp_enqueue_scripts', function(){
    wp_enqueue_style( 
        'silohon-main-css', 
        SILOHON_URL . '/assets/css/main.css', 
        array(), 
        fileatime(SILOHON_DIR . '/assets/css/main.css'), 
        'all' 
    );

    wp_enqueue_script( 
        'silohon-main-js', 
        SILOHON_URL . '/assets/js/main.js', 
        array(), 
        fileatime( SILOHON_DIR . '/assets/js/main.js'), 
        true
    );
});


add_action('wp_head', function(){
    $option = get_option('silohon', []);
    $main_color = !empty($option['main_color']) ? $option['main_color'] : '#7028E8';
    ?>
    <style>
        :root{
            --silohon-main-color: <?php echo esc_attr($main_color); ?>;
        }
    </style>
    <?php
}, 1);