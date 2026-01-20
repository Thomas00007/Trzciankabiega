<?php get_header(); ?>

<section id="article">
    <div class="article-container">
        <div class="article-body">
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) : the_post(); ?>
                    <h1 class="article-title"><?php the_title(); ?></h1>
                    <div class="article-meta">
                        <span class="article-author-avatar">
                            <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>">
                                <?php echo get_avatar( get_the_author_meta('ID'), 32 ); ?>
                            </a>
                        </span>
                        <span class="article-author">
                            <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>">
                                <?php echo get_the_author(); ?>
                            </a>
                        </span>
                        <span class="article-date"><?php echo get_the_date(); ?></span>
                    </div>
                    <div class="article-content"><?php the_content(); ?></div>
                <?php endwhile;
            endif;
            ?>        
        </div>
        <div id="sidebar" class="article-sidebar">
            <?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
                    <?php dynamic_sidebar( 'sidebar-1' ); ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php get_footer(); ?>