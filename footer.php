    <footer class="bar">
        <div class="container">
              <img src="<?php echo get_template_directory_uri(); ?>/img/logo-text.png" alt="Logo">
              <p><?php bloginfo( 'name' ); ?> © <?php echo esc_html( wp_date( 'Y' ) ); ?> — <?php esc_html_e( 'All rights reserved.', 'lightboard' ); ?></p>
              <ol>
                  <li><a href="<?php bloginfo('url'); ?>/privacy"><?php esc_html_e( 'Privacy', 'lightboard' ); ?></a></li>
                  <li><a href="<?php bloginfo('url'); ?>/terms"><?php esc_html_e( 'Terms of use', 'lightboard' ); ?></a></li>
                  <li><a href="<?php bloginfo('url'); ?>/contactus"><?php esc_html_e( 'Contact us', 'lightboard' ); ?></a></li>
              </ol>
        </div>
    </footer>








    <?php wp_footer(); ?>
</body>
</html>
