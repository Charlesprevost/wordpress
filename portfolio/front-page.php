<?php get_header(); ?>

<main class="home-creations">

    <!-- 
         CRÉATIONS NUMÉRIQUES
     -->
    <section class="home-section">
        <h1>Créations numériques</h1>

        <?php
        $args = array(
            'post_type'      => 'creation_numerique',
            'posts_per_page' => 6,
            'orderby'        => 'date',
            'order'          => 'DESC'
        );

        $query = new WP_Query($args);

        if ( $query->have_posts() ) :
        ?>
            <div class="creations-grid">
                <?php while ( $query->have_posts() ) : $query->the_post(); ?>
                    <article <?php post_class('creation-item'); ?>>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                            <h2><?php the_title(); ?></h2>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php
            wp_reset_postdata();
        endif;
        ?>
    </section>

    <!-- =====================
         DÉVELOPPEMENT WEB
    ====================== -->
    <section class="home-section">
        <h1>Développement web</h1>

        <?php
        $args = array(
            'post_type'      => 'developpement_web',
            'posts_per_page' => 6,
            'orderby'        => 'date',
            'order'          => 'DESC'
        );

        $query = new WP_Query($args);

        if ( $query->have_posts() ) :
        ?>
            <div class="creations-grid">
                <?php while ( $query->have_posts() ) : $query->the_post(); ?>
                    <article <?php post_class('creation-item'); ?>>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                            <h2><?php the_title(); ?></h2>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php
            wp_reset_postdata();
        endif;
        ?>
    </section>

    <!-- =====================
         ESPORT
    ====================== -->
    <section class="home-section">
        <h1>Esport</h1>

        <?php
        $args = array(
            'post_type'      => 'esport_team',
            'posts_per_page' => 6,
            'orderby'        => 'date',
            'order'          => 'DESC'
        );

        $query = new WP_Query($args);

        if ( $query->have_posts() ) :
        ?>
            <div class="creations-grid">
                <?php while ( $query->have_posts() ) : $query->the_post(); ?>
                    <article <?php post_class('creation-item'); ?>>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                            <h2><?php the_title(); ?></h2>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php
            wp_reset_postdata();
        endif;
        ?>
    </section>

</main>

<?php get_footer(); ?>
