<?php get_header(); ?>

<section id="blog">
    <div class="blog-header">
        <?php
        // Pobierz informacje o autorze
        $author_id = get_queried_object_id();
        $author = get_user_by('id', $author_id);
        ?>
        <h3><?php echo esc_html(implode(', ', $author->roles)); ?></h3>
        <h2><?php echo esc_html($author->display_name); ?></h2>
    </div>
    <div class="blog-container">
        <div class="blog-body">
            <?php if ( have_posts() ) :  ?>
                <div class="blog-posts">
                <?php while (have_posts() ) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <a class="blog-post-thumbnail-link" href="<?php the_permalink(); ?>">
                                <div class="blog-post-thumbnail" style="background-image: url('<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'medium')); ?>');"></div>
                            </a>
                        <?php endif; ?>
                        <?php 
                        $categories = get_the_category(); 
                        if (!empty($categories) && !in_array('uncategorized', wp_list_pluck($categories, 'slug'))) : ?>
                            <div class="blog-post-categories">
                                <?php echo get_the_category_list(', '); ?>
                            </div>
                        <?php endif; ?>
                        <h2 class="blog-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <div class="blog-post-excerpt"><?php echo custom_excerpt(15); ?></div>
                        <div class="blog-post-meta">
                            <span class="blog-post-author-avatar">
                                <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>">
                                    <?php echo get_avatar(get_the_author_meta('ID'), 32); ?>
                                </a>
                            </span>
                            <span class="blog-post-author">
                                <a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>">
                                    <?php echo get_the_author(); ?>
                                </a>
                            </span>
                            <span class="blog-post-date"><?php echo get_the_date(); ?></span>
                            <a href="<?php the_permalink(); ?>" class="blog-post-link">
                                <?php
                                $svg_icon_path = get_template_directory() . '/assets/img/arrow-right-solid.svg';
                                if (file_exists($svg_icon_path)) {
                                    echo file_get_contents($svg_icon_path);
                                }
                                ?>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
                </div>
                <div class="blog-pagination">
                    <?php
                    the_posts_pagination(array(
                        'mid_size' => 2,
                        'prev_text' => __('Poprzednia', 'textdomain'),
                        'next_text' => __('Następna', 'textdomain'),
                    ));
                    ?>
                </div>
            <?php else : ?>
                <p><?php _e('No posts found.', 'textdomain'); ?></p>
            <?php endif; ?>
        </div>
        <div id="sidebar" class="blog-sidebar">
            <?php if (is_active_sidebar('sidebar-1')) : ?>
                <?php dynamic_sidebar('sidebar-1'); ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
