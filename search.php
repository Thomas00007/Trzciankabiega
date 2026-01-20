<?php get_header(); ?>

<div id="search-page">
    <div class="search-results">
        <h3>Trzcianka Biega</h3>
        <h2>Wyniki wyszukiwania dla: <?php echo get_search_query(); ?></h2>
        
        <?php if (have_posts()) : ?>
            <ul class="search-results-list">
                <?php while (have_posts()) : the_post(); ?>
                    <li>
                        <a href="<?php the_permalink(); ?>" class="name"><?php the_title(); ?></a>
                        <a href="<?php the_permalink(); ?>" class="icon">
                            <?php
                                $svg_icon_path = get_template_directory() . '/assets/img/arrow-right-solid.svg';
                                if (file_exists($svg_icon_path)) {
                                    echo file_get_contents($svg_icon_path);
                                }
                            ?>
                        </a>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php else : ?>
            <p>Brak wyników wyszukiwania.</p>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>
