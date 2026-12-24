<?php
/**
 * Préparation du parcours de bout en bout « tomes bonus » (tools/ci/tomes-bonus.js) : œuvre
 * publiée avec ses tomes 14 et 15 en ligne (un chapitre chacun).
 *
 *   YUME_ENV=tomes-bonus tools/localenv/wp.sh eval-file tools/ci/tomes-bonus.php
 *
 * Écrit sur la sortie une ligne JSON : { oeuvre, fiche (page publique), nouveau (formulaire
 * « Nouveau tome »), publier }. Refuse de tourner hors environnement local (YUME_ENV).
 *
 * @package Yume\Core
 */

defined( 'ABSPATH' ) || exit;

if ( '' === (string) getenv( 'YUME_ENV' ) ) {
	fwrite( STDERR, "[tomes-bonus] YUME_ENV absent : environnement local seulement.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- sortie console.
	exit( 2 );
}
\Yume\Core\Core\recreer_pages_yume();
flush_rewrite_rules( false );
add_filter( 'yume_core_notifier', '__return_false' );

$yume_e2e_oeuvre = (int) wp_insert_post(
	array(
		'post_type'   => 'yume_oeuvre',
		'post_status' => 'publish',
		'post_title'  => 'Grimgar (essai ' . gmdate( 'His' ) . ')',
	)
);
foreach ( array( 14, 15 ) as $yume_e2e_numero ) {
	$yume_e2e_tome = (int) wp_insert_post(
		array(
			'post_type'   => 'yume_tome',
			'post_status' => 'publish',
			'post_title'  => get_the_title( $yume_e2e_oeuvre ) . ' — Tome ' . $yume_e2e_numero,
			'post_name'   => 'tome-' . $yume_e2e_numero,
			'meta_input'  => array(
				'yume_oeuvre_id' => $yume_e2e_oeuvre,
				'yume_numero'    => $yume_e2e_numero,
				'yume_nature'    => 'tome',
			),
		)
	);
	wp_insert_post(
		array(
			'post_type'    => 'yume_chapitre',
			'post_status'  => 'publish',
			'post_title'   => 'Chapitre 1',
			'post_name'    => 'chapitre-1',
			'post_content' => '<!-- wp:paragraph --><p>Texte d’essai.</p><!-- /wp:paragraph -->',
			'meta_input'   => array(
				'yume_oeuvre_id' => $yume_e2e_oeuvre,
				'yume_tome_id'   => $yume_e2e_tome,
				'yume_numero'    => 1,
				'yume_nature'    => 'chapitre',
			),
		)
	);
}

echo wp_json_encode( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sortie console (JSON).
	array(
		'oeuvre'  => $yume_e2e_oeuvre,
		'fiche'   => get_permalink( $yume_e2e_oeuvre ),
		'nouveau' => \Yume\Core\Planning\url_nouveau_tome( $yume_e2e_oeuvre ),
		'publier' => yume_url_page( 'publier' ),
	)
) . "\n";
