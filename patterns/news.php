<?php
/**
 * Title: News
 * Slug: trzciankabiega/news
 * Categories: trzciankabiega-news-section
 * Keywords: news
 */
?>

<!-- Debugowanie URL strony z wpisami -->
<?php var_dump(get_permalink( get_option( 'page_for_posts' ) )); ?>

<!-- wp:group {"align":"full","className":"template-news-section"} -->
<div class="wp-block-group alignfull template-news-section">
    <!-- wp:group {"className":"template-news-container"} -->
    <div class="template-news-container">
        <!-- wp:group {"className":"template-news-header"} -->
        <div class="wp-block-group alignwide template-news-header">
            <!-- wp:heading -->
            <h3>Aktualności</h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph {"className":"template-news-link"} -->
            <p class="template-news-link">
                <a href="/aktualnosci">Zobacz wszystkie</a>
            </p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:query {"queryId":1,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"displayLayout":{"type":"list","columns":1},"align":"wide"} -->
        <div class="wp-block-query alignwide">
            <!-- wp:post-template -->
            <!-- wp:group {"className":"news-item"} -->
            <div class="wp-block-group news-item">
                <!-- wp:post-featured-image {"isLink":true,"className":"news-image"} /-->
                <!-- wp:post-title {"isLink":true,"className":"news-title"} /-->
                <!-- wp:post-excerpt {"excerptLength":15} /-->
            </div>
            <!-- /wp:group -->
            <!-- /wp:post-template -->
        </div>
        <!-- /wp:query -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->
