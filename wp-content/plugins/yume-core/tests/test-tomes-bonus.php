<?php
/**
 * Tomes bonus (« 14+ », « 14++ ») et intermédiaires (« 16,5 ») : lecture du numéro, création et
 * modification dans l'espace équipe, doublons, ordre, adresses, REST, publication, listes.
 *
 * @package Yume\Core
 */

use Yume\Core\Publication\Service;
use function Yume\Core\Planning\ajouter_tome;
use function Yume\Core\Planning\formulaire_nouveau_tome;
use function Yume\Core\Planning\modifier_tome;
use function Yume\Core\Planning\tomes_des_oeuvres;
use function Yume\Core\Planning\valeurs_tome;

defined( 'ABSPATH' ) || exit;

/**
 * Œuvre publiée et éditeur connecté.
 *
 * @return array{0:int,1:int} Œuvre, éditeur.
 */
function yume_ttb_contexte(): array {
	$oeuvre  = yume_factory_post(
		array(
			'post_type'   => 'yume_oeuvre',
			'post_title'  => 'Grimgar of Fantasy and Ash',
			'post_name'   => 'grimgar-bonus',
			'post_status' => 'publish',
		)
	);
	$editeur = yume_factory_user( 'yume_editeur' );
	wp_set_current_user( $editeur );
	return array( $oeuvre, $editeur );
}

/**
 * Crée les tomes demandés (numéros saisis) et renvoie leurs ID, par numéro saisi.
 *
 * @param int      $oeuvre  Œuvre.
 * @param int      $editeur Éditeur.
 * @param string[] $numeros Numéros saisis.
 * @return array<string,int>
 */
function yume_ttb_tomes( int $oeuvre, int $editeur, array $numeros ): array {
	$ids = array();
	foreach ( $numeros as $numero ) {
		$id = ajouter_tome(
			array(
				'oeuvre_id' => $oeuvre,
				'nature'    => 'tome',
				'numero'    => $numero,
			),
			$editeur
		);
		yume_assert_false( is_wp_error( $id ), $numero . ' : ' . ( is_wp_error( $id ) ? $id->get_error_message() : '' ) );
		$ids[ 'n' . $numero ] = (int) $id;
	}
	return $ids;
}

yume_test(
	'tomes bonus : lecture du numéro saisi (nombre, virgule ou point, un à trois « + »), refus du reste',
	function () {
		$attendus = array(
			'14'     => array( 14.0, '' ),
			'14+'    => array( 14.0, '+' ),
			'14++'   => array( 14.0, '++' ),
			' 14 + ' => array( 14.0, '+' ),
			'16.5'   => array( 16.5, '' ),
			'16,5'   => array( 16.5, '' ),
			'16,5+'  => array( 16.5, '+' ),
			'0'      => array( 0.0, '' ),
		);
		foreach ( $attendus as $saisi => $attendu ) {
			$lu = yume_lire_numero_tome( (string) $saisi );
			yume_assert_same( $attendu, null === $lu ? null : array( $lu['numero'], $lu['suffixe'] ), (string) $saisi );
			yume_assert_same( 1, preg_match( '/^(?:' . \Yume\Core\Core\MOTIF_NUMERO_TOME . ')$/', trim( (string) $saisi ) ), 'motif du champ : ' . $saisi );
		}
		foreach ( array( '', '+', '++', '14++++', '14+1', '14bis', 'abc', '14+a', '1,2,3', array( 14 ), null, true ) as $refuse ) {
			yume_assert_same( null, yume_lire_numero_tome( $refuse ), (string) wp_json_encode( $refuse ) );
		}
	}
);

yume_test(
	'tomes bonus : création (libellé, titre, métadonnées), doublons par suffixe, ordre 14 < 14+ < 14++ < 15 < 16,5 partout',
	function () {
		list( $oeuvre, $editeur ) = yume_ttb_contexte();
		// Créés dans le désordre : ni la date ni l'ID ne peuvent donner le bon ordre.
		$t = yume_ttb_tomes( $oeuvre, $editeur, array( '16.5', '14++', '15', '14+', '14' ) );

		yume_assert_same( 'Tome 14+', yume_libelle_tome( $t['n14+'] ) );
		yume_assert_same( 'T.14++', yume_libelle_tome( $t['n14++'], true ) );
		yume_assert_same( 'Tome 16,5', yume_libelle_tome( $t['n16.5'] ) );
		yume_assert_same( 'Tome 14', yume_libelle_tome( $t['n14'] ) );
		yume_assert_same( 'Grimgar of Fantasy and Ash — Tome 14+', get_post_field( 'post_title', $t['n14+'] ) );
		yume_assert_same( 14.0, (float) get_post_meta( $t['n14+'], 'yume_numero', true ) );
		yume_assert_same( '+', get_post_meta( $t['n14+'], 'yume_numero_suffixe', true ) );
		yume_assert_false( metadata_exists( 'post', $t['n14'], 'yume_numero_suffixe' ), 'aucune méta pour un tome ordinaire' );

		foreach ( array(
			'14+'   => 'n14+',
			'14 ++' => 'n14++',
			'16,5'  => 'n16.5',
			'14,0'  => 'n14',
		) as $saisi => $cle ) {
			$double = ajouter_tome(
				array(
					'oeuvre_id' => $oeuvre,
					'numero'    => (string) $saisi,
				),
				$editeur
			);
			yume_assert_true( is_wp_error( $double ), 'doublon : ' . $saisi );
			yume_assert_same( 'yume_tome_existe', $double->get_error_code() );
			yume_assert_same( $t[ $cle ], (int) $double->get_error_data()['tome_id'] );
		}

		$ordre = array( $t['n14'], $t['n14+'], $t['n14++'], $t['n15'], $t['n16.5'] );
		$ids   = static fn( array $tomes ): array => array_map( 'intval', wp_list_pluck( $tomes, 'ID' ) );
		yume_assert_same( $ordre, $ids( yume_get_tomes( $oeuvre, array( 'status' => 'any' ) ) ), 'yume_get_tomes()' );
		yume_assert_same(
			array_reverse( $ordre ),
			$ids(
				yume_get_tomes(
					$oeuvre,
					array(
						'status' => 'any',
						'order'  => 'DESC',
					)
				)
			),
			'ordre décroissant'
		);
		yume_assert_same( $ordre, $ids( tomes_des_oeuvres( array( $oeuvre ) )[ $oeuvre ] ), 'liste des œuvres' );

		// Liste de l'administration (tri SQL).
		foreach ( array(
			'ASC'  => $ordre,
			'DESC' => array_reverse( $ordre ),
		) as $sens => $attendu ) {
			$requete = new WP_Query(
				array(
					'post_type'      => 'yume_tome',
					'post_status'    => 'any',
					'posts_per_page' => -1,
					'post__in'       => $ordre,
					'yume_tri'       => 'yume_numero',
					'order'          => $sens,
				)
			);
			yume_assert_same( $attendu, $ids( $requete->posts ), 'tri SQL ' . $sens );
		}
	}
);

yume_test(
	'tomes bonus : formulaire « Nouveau tome » (champ texte, motif), numéro refusé avec un message clair',
	function () {
		list( $oeuvre, $editeur ) = yume_ttb_contexte();
		$html                     = formulaire_nouveau_tome( array(), null, $oeuvre );
		yume_assert_true( 1 === preg_match( '/<input[^>]*id="yn-nt-numero"[^>]*>/', $html, $m ), 'champ Numéro présent' );
		yume_assert_contains( 'type="text"', $m[0], 'un champ « number » refuserait 14+' );
		yume_assert_contains( 'pattern="' . esc_attr( \Yume\Core\Core\MOTIF_NUMERO_TOME ) . '"', $m[0] );
		foreach ( array( '14bis', '14++++', '-1', '10000+' ) as $numero ) {
			$erreur = ajouter_tome(
				array(
					'oeuvre_id' => $oeuvre,
					'numero'    => $numero,
				),
				$editeur
			);
			yume_assert_true( is_wp_error( $erreur ), $numero );
			yume_assert_same( 'yume_numero_invalide', $erreur->get_error_code() );
			yume_assert_contains( '14++', $erreur->get_error_message() );
		}
	}
);

yume_test(
	'tomes bonus : « Modifier le tome » (14 → 14+ → 14, sous-titre gardé, doublon refusé)',
	function () {
		list( $oeuvre, $editeur ) = yume_ttb_contexte();
		$t                        = yume_ttb_tomes( $oeuvre, $editeur, array( '13', '14+' ) );
		$id                       = $t['n13'];
		yume_assert_same( '14+', valeurs_tome( $t['n14+'] )['numero'] );

		// Réenregistrer sans rien changer ne touche pas à l'identité.
		$retour = modifier_tome( $t['n14+'], valeurs_tome( $t['n14+'] ), null, $editeur );
		yume_assert_false( is_wp_error( $retour ) );
		yume_assert_false( in_array( 'identite', $retour['changements'], true ), 'identité inchangée' );
		yume_assert_same( 'Tome 14+', yume_libelle_tome( $t['n14+'] ) );

		$saisie = array_merge(
			valeurs_tome( $id ),
			array(
				'numero' => '14++',
				'titre'  => 'Un jour de plus',
			)
		);
		yume_assert_false( is_wp_error( modifier_tome( $id, $saisie, null, $editeur ) ) );
		yume_assert_same( 'Grimgar of Fantasy and Ash — Tome 14++ : Un jour de plus', get_post_field( 'post_title', $id ) );
		yume_assert_same( 'Un jour de plus', valeurs_tome( $id )['titre'] );
		yume_assert_same( '14++', valeurs_tome( $id )['numero'] );

		$erreur = modifier_tome( $id, array_merge( valeurs_tome( $id ), array( 'numero' => '14+' ) ), null, $editeur );
		yume_assert_true( is_wp_error( $erreur ) );
		yume_assert_same( 'yume_tome_existe', $erreur->get_error_code() );

		yume_assert_false( is_wp_error( modifier_tome( $id, array_merge( valeurs_tome( $id ), array( 'numero' => '14' ) ), null, $editeur ) ) );
		yume_assert_same( 'Tome 14', yume_libelle_tome( $id ) );
		yume_assert_false( metadata_exists( 'post', $id, 'yume_numero_suffixe' ), 'suffixe retiré' );
	}
);

yume_test(
	'tomes bonus : REST du planning et de la publication, tome retrouvé par son numéro complet, adresses distinctes',
	function () {
		list( $oeuvre, $editeur ) = yume_ttb_contexte();
		$t                        = yume_ttb_tomes( $oeuvre, $editeur, array( '14', '16.5' ) );
		$reponse                  = yume_rest(
			'POST',
			'/yume/v1/planning/tomes',
			array(
				'oeuvre_id' => $oeuvre,
				'numero'    => '14+',
			),
			$editeur
		);
		yume_assert_same( 201, $reponse->get_status() );
		$t['n14+'] = (int) $reponse->get_data()['tome_id'];
		yume_assert_same( 'Tome 14+', $reponse->get_data()['tome']['tome'] );

		yume_assert_same( $t['n14'], (int) Service::trouver_tome( $oeuvre, 'tome', 14.0 )->ID );
		yume_assert_same( $t['n14+'], (int) Service::trouver_tome( $oeuvre, 'tome', 14.0, '+' )->ID );
		yume_assert_same( null, Service::trouver_tome( $oeuvre, 'tome', 14.0, '++' ) );

		yume_assert_same( 'tome-14', Service::slug_tome_existant( $t['n14'] ) );
		yume_assert_same( 'tome-14-plus', Service::slug_tome_existant( $t['n14+'] ) );
		yume_assert_same( 'tome-16-5', Service::slug_tome_existant( $t['n16.5'] ) );

		// Mis en ligne : chaque tome a sa propre adresse, qui mène au bon tome.
		add_filter( 'yume_core_notifier', '__return_false' );
		try {
			foreach ( $t as $id ) {
				wp_update_post(
					array(
						'ID'          => $id,
						'post_status' => 'publish',
					)
				);
			}
		} finally {
			remove_filter( 'yume_core_notifier', '__return_false' );
		}
		yume_assert_same( 'tome-14', get_post_field( 'post_name', $t['n14'] ) );
		yume_assert_same( 'tome-14-plus', get_post_field( 'post_name', $t['n14+'] ) );
		yume_assert_same( 'tome-16-5', get_post_field( 'post_name', $t['n16.5'] ) );
		yume_assert_same( 3, count( array_unique( array_map( 'get_permalink', $t ) ) ), 'trois adresses' );
	}
);

yume_test(
	'tomes bonus : fiche publique de l’œuvre (14++, 14+, 14 affichés, groupe des tomes précédents)',
	function () {
		list( $oeuvre, $editeur ) = yume_ttb_contexte();
		$t                        = yume_ttb_tomes( $oeuvre, $editeur, array( '1', '2', '14', '14+', '14++', '15', '16', '16.5', '17', '18' ) );
		add_filter( 'yume_core_notifier', '__return_false' );
		try {
			foreach ( $t as $id ) {
				wp_update_post(
					array(
						'ID'          => $id,
						'post_status' => 'publish',
					)
				);
			}
		} finally {
			remove_filter( 'yume_core_notifier', '__return_false' );
		}
		$bloc = new WP_Block(
			array(
				'blockName'    => 'yume/tome-list',
				'attrs'        => array(),
				'innerBlocks'  => array(),
				'innerHTML'    => '',
				'innerContent' => array(),
			),
			array(
				'postId'   => $oeuvre,
				'postType' => 'yume_oeuvre',
			)
		);
		$html = (string) $bloc->render();
		$html = str_replace( "\u{00A0}", ' ', wp_strip_all_tags( $html ) );
		foreach ( array( 'Tome 14++', 'Tome 14+', 'Tome 16,5' ) as $libelle ) {
			yume_assert_contains( $libelle, $html );
		}
		yume_assert_contains( 'Tomes 1 à 14++', $html, 'groupe des tomes précédents' );
	}
);
