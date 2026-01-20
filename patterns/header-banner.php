<?php
/**
 * Title: Header Banner
 * Slug: trzciankabiega/header-banner
 * Categories: trzciankabiega-banner-section
 * Keywords: header, banner
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url(get_template_directory_uri()); ?>/path/to/your/image.jpg","id":123,"dimRatio":0,"minHeightUnit":"px","contentPosition":"center center","align":"full"} -->
<div class="wp-block-cover alignfull template-header-banner">
    <img class="wp-block-cover__image-background wp-image-123" alt="" src="<?php echo esc_url(get_template_directory_uri()); ?>/path/to/your/image.jpg" data-object-fit="cover"/>
    <div class="wp-block-cover__inner-container">
        <!-- wp:group {"align":"wide"} -->
        <div class="wp-block-group alignwide template-header-banner-container">
            <!-- wp:heading -->
            <h2>Your Heading Here</h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>Your subheading or description goes here.</p>
            <!-- /wp:paragraph -->

            <!-- wp:buttons -->
            <div class="wp-block-buttons">
                <!-- wp:button {"className":"template-header-banner-buttons"} -->
                <div class="wp-block-button template-header-banner-buttons"><a class="wp-block-button__link has-background">Contact Us</a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        </div>
        <!-- /wp:group -->
    </div>
</div>
<!-- /wp:cover -->
