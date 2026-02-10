<?php get_header(); ?>

<main class="home-creations">

    <h1>Créations numériques</h1>

    <?php
    $args = array(
        'post_type'      => 'creation_numerique',
        'posts_per_page' => 6,
        'orderby'        => 'date',
        'order'          => 'DESC'
    );

    $creations = new WP_Query($args);

    if ( $creations->have_posts() ) :
    ?>

        <div class="creations-grid">

        <?php while ( $creations->have_posts() ) : $creations->the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class('creation-item'); ?>>

                <a href="<?php the_permalink(); ?>">

                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail('medium'); ?>
                    <?php endif; ?>

                    <h2><?php the_title(); ?></h2>

                </a>

            </article>

        <?php endwhile; ?>

        </div>

    <?php
        wp_reset_postdata();
    else :
        echo '<p>Aucune création trouvée.</p>';
    endif;
    ?>

</main>

<?php get_footer(); ?>
