<footer id="footer">
    <div class="footer-container">
        <div class="footer-copyright">
            <p>&copy; <?php echo date('Y'); ?> Trzcianka Biega. All rights reserved.</p>
        </div>
        <div class="footer-widgets">
        <?php if (is_active_sidebar('footer-right')) : ?>
        <?php dynamic_sidebar('footer-right'); ?>
    <?php endif; ?>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
<button id="back-to-top">
    <div></div>
</button>
</body>
</html>
