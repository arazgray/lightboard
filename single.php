<?php get_header(); ?>
    <header class="jumbotron">
        <div class="container">
            <a href="<?php echo esc_url( home_url() ); ?>"><h1><?php the_title(); ?></h1></a>
            <p><?php the_author(); ?></p>
        </div>
    </header>

    <div>
        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <article class="container">
                    <div class="col-md-12">
                        <div class="col-md-2"></div>
                        <div class="col-md-8 title-wrapper">
                            <a href="<?php the_permalink() ?>"><h3 class="title"><?php the_title(); ?></h3></a>
                            <span class="date"><?php the_time('j F Y') ?></span>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                    <div class="col-md-2 tags">
                        <?php
                        if(get_the_tags()){
                            esc_html_e( 'Tags', 'lightboard' );
                          echo '<br>';
                            the_tags( '', is_rtl() ? '، ' : ', ', '' );
                        }
                        ?>

                    </div>
                    <div class="col-md-8 content">
                        <?php the_content( esc_html__( 'Read more', 'lightboard' ) );
                        wp_link_pages(); ?>
                        <?php comments_template(); ?>
                    </div>
                    <div class="col-md-2 author">
                        <?php esc_html_e( 'Written by', 'lightboard' ); ?><br>
                        <?php the_author_posts_link(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
            <div class="container">
            <div class="navigation" style="text-align: center;">
                <?php posts_nav_link(' | ', __( 'Newer posts', 'lightboard' ), __( 'Older posts', 'lightboard' )); ?>
            </div>
            </div>
        <?php else : ?>
            <div class="container">
          <span class="col-lg-8" id="no-post" >
              <h2><?php esc_html_e( '404 — Page not found.', 'lightboard' ); ?></h2>
              <span><?php esc_html_e( 'The content may have been removed. Try searching.', 'lightboard' ); ?></span>
              <br><br><br><br>
          </span>
            </div>
        <?php endif; ?>
    </div>


<?php get_footer(); ?>
