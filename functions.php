<?php
function trzcianka_biega_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form'));
    add_theme_support('custom-logo');
    add_theme_support('align-wide');
    add_theme_support('wp-block-styles');
    add_theme_support('responsive-embeds');

    add_editor_style('assets/css/editor-style.css');

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'trzcianka-biega'),
        'top-navbar' => __('Top Navbar', 'trzcianka-biega'),
    ));

    function trzcianka_biega_widgets_init() {
        register_sidebar(array(
            'name' => __('Top Navbar Left', 'trzcianka-biega'),
            'id' => 'top-navbar-left',
            'before_widget' => '<div class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h2 class="widgettitle">',
            'after_title' => '</h2>',
        ));
        register_sidebar(array(
            'name' => __('Top Navbar Center', 'trzcianka-biega'),
            'id' => 'top-navbar-center',
            'before_widget' => '<div class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h2 class="widgettitle">',
            'after_title' => '</h2>',
        ));
        register_sidebar(array(
            'name' => __('Top Navbar Right', 'trzcianka-biega'),
            'id' => 'top-navbar-right',
            'before_widget' => '<div class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h2 class="widgettitle">',
            'after_title' => '</h2>',
        ));
        register_sidebar(array(
            'name' => __('Footer Right', 'trzcianka-biega'),
            'id' => 'footer-right',
            'before_widget' => '<div class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h2 class="widgettitle">',
            'after_title' => '</h2>',
        ));
        register_sidebar(array(
            'name' => __('Header', 'trzcianka-biega'),
            'id' => 'home-header-content',
        ));
    }

    add_action('widgets_init', 'trzcianka_biega_widgets_init');
}
add_action('after_setup_theme', 'trzcianka_biega_setup');


function trzcianka_biega_enqueue_scripts() {
    wp_enqueue_style('trzcianka-biega-style', get_template_directory_uri() . '/assets/css/style.css');
    wp_enqueue_script('trzcianka_biega-navbar', get_template_directory_uri() . '/assets/js/navbar.js', array('jquery'), null, true);
    wp_enqueue_script('trzcianka_biega-back-to-top', get_template_directory_uri() . '/assets/js/back-to-top.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'trzcianka_biega_enqueue_scripts');

class Submenu_Walker extends Walker_Nav_Menu {
    function start_lvl(&$output, $depth = 0, $args = array()) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"sub-menu\">\n";
    }

    function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $id = apply_filters('nav_menu_item_id', 'menu-item-'. $item->ID, $item, $args);
        $id = $id ? ' id="' . esc_attr($id) . '"' : '';

        $output .= $indent . '<li' . $id . $class_names .'>';

        $atts = array();
        $atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
        $atts['target'] = ! empty( $item->target )     ? $item->target     : '';
        $atts['rel']    = ! empty( $item->xfn )        ? $item->xfn        : '';
        $atts['href']   = ! empty( $item->url )        ? $item->url        : '';

        $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args);

        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( ! empty( $value ) ) {
                $value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $item_output = $args->before;
        $item_output .= '<a'. $attributes .'>';
        $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
        $item_output .= '</a>';

        if (in_array('menu-item-has-children', $classes)) {
            $item_output .= '<button class="submenu-toggle" aria-expanded="false"></button>';
        }

        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}

function add_submenu_toggle_buttons($args) {
    if ($args['theme_location'] == 'primary') {
        $args['walker'] = new Submenu_Walker();
    }
    return $args;
}
add_filter('wp_nav_menu_args', 'add_submenu_toggle_buttons');


function trzciankabiega_register_patterns() {
    register_block_pattern_category(
        'trzciankabiega',
        array('label' => __('Trzcianka Biega', 'trzciankabiega'))
    );

    register_block_pattern(
        'trzciankabiega/header-banner',
        array(
            'title'       => __('Header Banner', 'trzciankabiega'),
            'categories'  => array('trzciankabiega'),
            'keywords'    => array('header', 'banner'),
            'content'     => file_get_contents(get_template_directory() . '/patterns/header-banner.php'),
        )
    );

    register_block_pattern(
        'trzciankabiega/news',
        array(
            'title'       => __('News', 'trzciankabiega'),
            'categories'  => array('trzciankabiega'),
            'keywords'    => array('news'),
            'content'     => file_get_contents(get_template_directory() . '/patterns/news.php'),
        )
    );
}
add_action('init', 'trzciankabiega_register_patterns');


function trzciankabiega_register_sidebar() {
    register_sidebar( array(
        'name'          => __( 'Sidebar', 'trzciankabiega' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Add widgets here to appear in your sidebar.', 'trzciankabiega' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
}
add_action( 'widgets_init', 'trzciankabiega_register_sidebar' );


function custom_excerpt($limit) {
    $excerpt = explode(' ', get_the_excerpt(), $limit);
    if (count($excerpt) >= $limit) {
        array_pop($excerpt);
        $excerpt = implode(" ", $excerpt) . '...';
    } else {
        $excerpt = implode(" ", $excerpt);
    }   
    $excerpt = preg_replace('`\[[^\]]*\]`','',$excerpt);
    return $excerpt;
}
?>
