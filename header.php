<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

    <nav class="navbar-fixed-top" aria-label="<?php esc_attr_e( 'Primary navigation', 'lightboard' ); ?>">
       <div class="container">
          <a class="navbar-brand" href="<?php echo esc_url( home_url() ); ?>" aria-label="<?php esc_attr_e( 'Home', 'lightboard' ); ?>">

            <h1><?php bloginfo( 'name' ); ?></h1>
            <img src="<?php echo get_template_directory_uri(); ?>/img/logo-text.png" alt="Logo" id="navlogo">
          </a>
          <ol class="page-menu">
              <?php
                  wp_list_pages(array(
                      'link_after'   => '',
                      'link_before'  => '',
                      'post_type'    => 'page',
                      'post_status'  => 'publish',
                      'show_date'    => '',
                      'sort_column'  => 'menu_order, post_title',
                      'sort_order'   => '',
                      'title_li'     => ''
                  ));
              ?>
          </ol>
      </div>
    </nav>
