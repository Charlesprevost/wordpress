<?php get_header(); ?>

<main class="single-esport-team">

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

    <article <?php post_class('esport-team-item'); ?>>

        <h1><?php the_title(); ?></h1>

        <!-- Affichage du logo de l'équipe -->
        <?php if ( has_post_thumbnail() ) : ?>
            <div class="team-logo">
                <?php the_post_thumbnail('large'); ?>
            </div>
        <?php endif; ?>

        <div class="team-info">
            <!-- Affichage des informations générales -->
            <p><strong>Jeu :</strong> <?php the_field('jeu'); ?></p>
            <p><strong>Année :</strong> <?php the_field('annee'); ?></p>
            <p><strong>Pays :</strong> <?php the_field('pays'); ?></p>
            <p><strong>Rôle :</strong> <?php the_field('role'); ?></p>
            <p><strong>Résultats :</strong> <?php the_field('resultats'); ?></p>

            <!-- Lien Liquipedia -->
            <?php if ( $liquipedia_url = get_field('liquipedia') ) : ?>
                <p><strong><a href="<?php echo esc_url($liquipedia_url); ?>" target="_blank">Voir sur Liquipedia</a></strong></p>
            <?php endif; ?>
        </div>

        <!-- Affichage des joueurs -->
        <?php if ( have_rows('joueurs') ) : ?>
            <div class="team-players">
                <h2>Joueurs</h2>
                <ul>
                    <?php while ( have_rows('joueurs') ) : the_row(); ?>
                        <li class="player">
                            <div class="player-photo">
                                <?php 
                                    $player_photo = get_sub_field('photo');
                                    if ( $player_photo ) :
                                        echo wp_get_attachment_image( $player_photo, 'thumbnail' );
                                    endif;
                                ?>
                            </div>
                            <div class="player-info">
                                <p><strong>Nom :</strong> <?php the_sub_field('nom'); ?></p>
                                <p><strong>Pseudo :</strong> <?php the_sub_field('pseudo'); ?></p>
                                <p><strong>Rôle :</strong> <?php the_sub_field('role'); ?></p>
                            </div>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Affichage des résultats supplémentaires ou autres détails -->
        <div class="team-meta">
            <!-- Champs personnalisés supplémentaires si besoin -->
            <?php 
            $fields = [
                'client' => 'Client',
                'annee'  => 'Année de création',
                'outils' => 'Jeux / Plateformes'
            ];

            foreach ( $fields as $key => $label ) {
                if ( get_field($key) ) :
                    ?>
                    <p><strong><?php echo esc_html($label); ?> :</strong> <?php the_field($key); ?></p>
                    <?php
                endif;
            }
            ?>
        </div>

    </article>

<?php endwhile; endif; ?>

</main>

<?php get_footer(); ?>
