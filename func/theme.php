<?php

add_action('after_setup_theme', function(){
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));

    add_theme_support( 'responsive-embeds' );
    register_nav_menus(
        array(
            'header'        =>  __('Menu Header Primary', 'silohon'),
            'footer'        =>  __('Menu Footer', 'silohon')
        )
    );
});


function silohon_generate_thumbnail( $id, $size, $class, $loading ){
    $thumbnail = '';
    if( has_post_thumbnail( $id )){
        $thumbnail .= get_the_post_thumbnail( 
            $id,
            $size,
            array(
                'class'         =>  $class,
                'loading'       =>  $loading
            )
        );
    } else {
        $getContent = get_the_content( null, false, $id );
        $cover = '';

        preg_match('/<img.+src=[\'"]([^\'"]+)[\'"].*>/i', $getContent, $cover);

        if(!empty($cover[1])){
            $thumbnail .= '<img width="350" height="300" src="'. $cover[1] .'" class="'. $class .'" alt="'.get_the_title($id).'" loading="'.$loading.'"/>';
        } else {
            $thumbnail .= '<div class="'. $class .'"></>';
        }
    }

    return $thumbnail;
}


function silohon_category_link( $class ){
    $categories = get_the_category();
    $sparator = ', ';
    $output = '';
    $i = 1;

    if(!empty($categories)){
        foreach( $categories as $category ){
            if( $i > 1 ){
                $output .= $sparator;
            }

            $output = '<a class="'. $class .'" href="' . esc_url( get_category_link( $category->term_id ) ) . '" title="'. esc_html( $category->name ) .'">' . esc_html( $category->name ) . '</a>';
        }
    }

    echo $output;
}


function silohon_category_without_link(){
    $categories = get_the_category();
    $sparator = ', ';
    $output = '';
    $i = 1;

    if(!empty($categories)){
        foreach( $categories as $category ){
            if( $i > 1 ){
                $output .= $sparator;
            }

            $output = esc_html( $category->name );
        }
    }

    echo $output;
}

add_filter('excerpt_more', function(){
    return '...';
});

add_filter('excerpt_length', function(){
    return 20;
});