<?php get_header(); ?>

<main class="creation-single">

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

    <article <?php post_class(); ?>>

        <h1><?php the_title(); ?></h1>

        <?php if ( has_post_thumbnail() ) : ?>
            <?php the_post_thumbnail('large'); ?>
        <?php endif; ?>

        <div class="content">
            <?php the_content(); ?>
        </div>

    </article>

    <div class="project-meta">

<?php
$fields = [
    'client' => 'Client',
    'annee'  => 'Année',
    'outils' => 'Outils'
];

foreach ( $fields as $key => $label ) :
    if ( get_field($key) ) :
?>
    <p><strong><?= $label ?> :</strong> <?php the_field($key); ?></p>
<?php
    endif;
endforeach;
?>

</div>


<?php endwhile; endif; ?>

</main>

<?php get_footer(); ?>
