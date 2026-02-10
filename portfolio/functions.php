<?php
// Custom Post Type : Création numérique
function creation_numerique_cpt() {

    $labels = array(
        'name'               => 'Créations numériques',
        'singular_name'      => 'Création numérique',
        'menu_name'          => 'Créations numériques',
        'name_admin_bar'     => 'Création numérique',
        'add_new'            => 'Ajouter',
        'add_new_item'       => 'Ajouter une création',
        'new_item'           => 'Nouvelle création',
        'edit_item'          => 'Modifier la création',
        'view_item'          => 'Voir la création',
        'all_items'          => 'Toutes les créations',
        'search_items'       => 'Rechercher une création',
        'not_found'          => 'Aucune création trouvée',
        'not_found_in_trash' => 'Aucune création dans la corbeille',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'menu_icon'          => 'dashicons-art',
        'supports'           => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt'
        ),
        'has_archive'        => true,
        'rewrite'            => array('slug' => 'creations-numeriques'),
        'show_in_rest'       => true, // Gutenberg
    );

    register_post_type('creation_numerique', $args);
}
add_action('init', 'creation_numerique_cpt');

function développement_web_cpt() {

    $labels = array(
        'name'               => 'Développements web',
        'singular_name'      => 'Développement web',
        'menu_name'          => 'Développements web',
        'name_admin_bar'     => 'Développement web',
        'add_new'            => 'Ajouter',
        'add_new_item'       => 'Ajouter un développement',
        'new_item'           => 'Nouveau développement',
        'edit_item'          => 'Modifier le développement',
        'view_item'          => 'Voir le développement',
        'all_items'          => 'Tous les développements',
        'search_items'       => 'Rechercher un développement',
        'not_found'          => 'Aucun développement trouvé',
        'not_found_in_trash' => 'Aucun développement dans la corbeille',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'menu_icon'          => 'dashicons-admin-site',
        'supports'           => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt'
        ),
        'has_archive'        => true,
        'rewrite'            => array('slug' => 'developpements-web'),
        'show_in_rest'       => true, // Gutenberg
    );

    register_post_type('developpement_web', $args);
}

add_action('init', 'développement_web_cpt');

function esport_team_cpt(){
    $labels = array(
        'name'               => 'Équipes e-sport',
        'singular_name'      => 'Équipe e-sport',
        'menu_name'          => 'Équipes e-sport',
        'name_admin_bar'     => 'Équipe e-sport',
        'add_new'            => 'Ajouter',
        'add_new_item'       => "Ajouter une équipe",
        'new_item'           => 'Nouvelle équipe',
        'edit_item'          => "Modifier l'équipe",
        'view_item'          => "Voir l'équipe",
        'all_items'          => 'Toutes les équipes',
        'search_items'       => "Rechercher une équipe",
        'not_found'          => "Aucune équipe trouvée",
        'not_found_in_trash' => "Aucune équipe dans la corbeille",
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'menu_icon'          => 'dashicons-groups',
        'supports'           => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt'
        ),
        'has_archive'        => true,
        'rewrite'            => array('slug' => 'esport-teams'),
        'show_in_rest'       => true, // Gutenberg
    );

    register_post_type('esport_team', $args);
}
add_action('init', 'esport_team_cpt');