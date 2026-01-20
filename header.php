<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<!-- Navbar -->
<nav id="navbar">
    <!-- Top navbar -->
    <div class="top-navbar">
        <div class="top-navbar-container">
            <div class="top-navbar-section left">
                <?php if (is_active_sidebar('top-navbar-left')) : ?>
                    <?php dynamic_sidebar('top-navbar-left'); ?>
                <?php endif; ?>
            </div>
            <div class="top-navbar-section center">
                <?php if (is_active_sidebar('top-navbar-center')) : ?>
                    <?php dynamic_sidebar('top-navbar-center'); ?>
                <?php endif; ?>
            </div>
            <div class="top-navbar-section right">
                <?php if (is_active_sidebar('top-navbar-right')) : ?>
                    <?php dynamic_sidebar('top-navbar-right'); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Navbar menu -->
    <div class="main-navbar ">
        <div class="main-navbar-container">
            <div class="main-navbar-section left">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
                <?php endif; ?>
            </div>
            <div class="main-navbar-section center">
                <!-- Możesz dodać inne elementy lub zostawić puste -->
            </div>

            <div class="main-navbar-section right">
                <div class="navbar-hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <div class="main-navbar-menu">
                    <div class="navbar-mobile-bar">
                        <div class="navbar-close-hamburger">
                            <span></span>
                            <span></span>
                        </div>
                        <?php if (has_custom_logo()) : ?>
                        <?php the_custom_logo(); ?>
                        <?php else : ?>
                            <a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
                        <?php endif; ?>
                    </div>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container' => false,
                    ));
                    ?>
                </div>
                <div class="navbar-bg"></div>
            </div>
        </div>
    </div>
</nav>