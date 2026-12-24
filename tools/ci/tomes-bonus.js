#!/usr/bin/env node
/**
 * Parcours de bout en bout « tomes bonus » (2.10.0), dans Chromium (Playwright) : connexion,
 * « Nouveau tome » avec les numéros 14+, 14++ et 16.5 (saisies refusées comprises), doublon,
 * « Modifier le tome », publication d'un DOCX dans le tome 14+, puis pages publiques (fiche de
 * l'œuvre dans l'ordre de lecture, page du tome, chapitre, tome 14 toujours à son adresse).
 *
 *   node tools/ci/tomes-bonus.js --base URL --preparation JSON --docx FICHIER [--captures DOSSIER]
 *
 * tools/ci/tomes-bonus.sh fait tout. Code de sortie : 0 conforme, 1 écart, 2 erreur technique.
 * Aucune requête hors du site local. YUME_NAVIGATEUR=msedge|chrome : navigateur installé.
 */
'use strict';

const path = require( 'path' );

const options = {};
for ( let i = 2; i < process.argv.length; i += 2 ) {
	options[ process.argv[ i ].replace( /^--/, '' ) ] = process.argv[ i + 1 ];
}
if ( ! options.base || ! options.preparation || ! options.docx ) {
	console.error( 'Usage : node tools/ci/tomes-bonus.js --base URL --preparation JSON --docx FICHIER [--captures DOSSIER]' );
	process.exit( 2 );
}

const ecarts = [];
let controles = 0;

/** Vérifie une condition ; un écart est noté sans arrêter le parcours. */
function verifier( condition, message, detail ) {
	controles++;
	const suite = ! condition && undefined !== detail ? ` — obtenu : ${ JSON.stringify( detail ) }` : '';
	console.log( `  ${ condition ? '✓' : '✗' } ${ message }${ suite }` );
	if ( ! condition ) {
		ecarts.push( message + suite );
	}
}

const texte = ( s ) => String( s || '' ).replace( /\s+/g, ' ' ).trim();

async function principal() {
	const { chromium } = require( 'playwright' );
	const prep = JSON.parse( options.preparation );
	const navigateur = await chromium.launch( process.env.YUME_NAVIGATEUR ? { channel: process.env.YUME_NAVIGATEUR } : {} );
	const contexte = await navigateur.newContext( { viewport: { width: 1440, height: 1000 }, locale: 'fr-FR' } );
	const page = await contexte.newPage();
	const hote = new URL( options.base ).host;
	const erreursConsole = [];
	await contexte.route( '**/*', ( route ) => {
		const url = new URL( route.request().url() );
		return url.host === hote || 'data:' === url.protocol ? route.continue() : route.abort();
	} );
	page.on( 'pageerror', ( e ) => erreursConsole.push( String( e ) ) );
	page.on( 'console', ( m ) => {
		if ( 'error' === m.type() && ! /Failed to load resource/.test( m.text() ) ) {
			erreursConsole.push( m.text() );
		}
	} );
	page.on( 'dialog', ( d ) => d.accept() );
	const capture = async ( nom ) => {
		if ( options.captures ) {
			await page.screenshot( { path: path.join( options.captures, nom + '.png' ), fullPage: true } );
		}
	};
	const creer = async ( numero ) => {
		await page.goto( prep.nouveau );
		await page.fill( '#yn-nt-numero', numero );
		await Promise.all( [ page.waitForURL( /modifier=\d+/ ), page.click( '#yn-nouveau-tome-form button[value="fiche"]' ) ] );
		return Number( new URL( page.url() ).searchParams.get( 'modifier' ) );
	};

	try {
		console.log( '[tomes-bonus] connexion' );
		await page.goto( options.base + '/wp-login.php' );
		await page.fill( '#user_login', 'admin' );
		await page.fill( '#user_pass', 'admin' );
		await Promise.all( [ page.waitForNavigation(), page.click( '#wp-submit' ) ] );

		console.log( '[tomes-bonus] champ « Numéro »' );
		await page.goto( prep.nouveau );
		const valide = {};
		for ( const saisie of [ '14', '14+', '14++', '16.5', '16,5', '14bis', '14++++', 'abc' ] ) {
			await page.fill( '#yn-nt-numero', saisie );
			valide[ saisie ] = await page.$eval( '#yn-nt-numero', ( e ) => e.checkValidity() );
		}
		verifier( [ '14', '14+', '14++', '16.5', '16,5' ].every( ( s ) => valide[ s ] ), 'accepte 14, 14+, 14++, 16.5 et 16,5', valide );
		verifier( [ '14bis', '14++++', 'abc' ].every( ( s ) => ! valide[ s ] ), 'refuse 14bis, 14++++ et abc', valide );
		await page.fill( '#yn-nt-numero', '14+' );
		await capture( 'nouveau-tome' );

		console.log( '[tomes-bonus] création' );
		const ids = {};
		// Dans le désordre : l'ordre affiché doit venir du numéro.
		for ( const [ saisie, champ ] of [ [ '16.5', '16,5' ], [ '14++', '14++' ], [ '14+', '14+' ] ] ) {
			ids[ saisie ] = await creer( saisie );
			verifier( champ === await page.inputValue( '#yn-tome-numero' ), `tome ${ saisie } créé, sa fiche affiche ${ champ }`, await page.inputValue( '#yn-tome-numero' ) );
		}
		await capture( 'fiche-tome' );
		const double = await creer( '14+' );
		verifier( double === ids[ '14+' ] && /existe déjà/.test( await page.textContent( 'main' ) ), 'second 14+ : la fiche du tome existant s’ouvre, rien n’est créé', double );

		console.log( '[tomes-bonus] « Modifier le tome »' );
		await page.fill( '#yn-tome-titre', 'Histoire bonus' );
		await Promise.all( [ page.waitForNavigation(), page.click( '#yn-tome-form .yn-fiche__boutons button[type="submit"]' ) ] );
		verifier( '14+' === await page.inputValue( '#yn-tome-numero' ) && 'Histoire bonus' === await page.inputValue( '#yn-tome-titre' ), 'numéro et titre gardés après enregistrement' );

		console.log( '[tomes-bonus] publication dans le tome 14+' );
		await page.goto( prep.publier + ( prep.publier.includes( '?' ) ? '&' : '?' ) + 'tome=' + ids[ '14+' ] );
		await page.waitForSelector( '[data-yn-numero]', { state: 'attached' } );
		verifier( '14+' === await page.inputValue( '[data-yn-numero]' ), 'numéro 14+ repris dans « Ajouter des chapitres »', await page.inputValue( '[data-yn-numero]' ) );
		const analyse = page.waitForResponse( ( r ) => /publications\/analyse/.test( r.url() ) && 'POST' === r.request().method() );
		await page.setInputFiles( '#yn-publish-source', options.docx );
		const rapport = await analyse;
		verifier( 200 === rapport.status() && ids[ '14+' ] === ( await rapport.json() ).tome_existant.id, 'fichier comparé au tome 14+, pas au tome 14' );
		await page.check( '#yn-publish-sortie-maintenant' );
		const publication = page.waitForResponse( ( r ) => /publications\/\d+\/publier/.test( r.url() ), { timeout: 60000 } );
		await page.click( '[data-yn-etape="publier"]' );
		const sortie = await publication;
		verifier( 200 === sortie.status(), 'publication', sortie.status() );
		const lien = ( await sortie.json() ).tome.lien;
		verifier( /\/tome-14-plus\/$/.test( lien ), 'adresse du tome : …/tome-14-plus/', lien );

		console.log( '[tomes-bonus] pages publiques' );
		await page.goto( lien );
		verifier( /Tome 14\+/.test( texte( await page.textContent( 'main' ) ) ), 'page du tome : « Tome 14+ »' );
		await capture( 'tome-14-plus' );
		const chapitre = await page.$eval( '.yn-toc a[href]', ( a ) => a.href );
		const reponse = await page.goto( chapitre );
		verifier( 200 === reponse.status() && /\/tome-14-plus\//.test( chapitre ) && /Tome 14\+/.test( texte( await page.textContent( 'body' ) ) ), 'chapitre du tome 14+ lisible', chapitre );
		await page.goto( prep.fiche );
		const noms = await page.$$eval( '.yn-tome-list__nom', ( e ) => e.map( ( x ) => x.textContent.replace( /\s+/g, ' ' ).trim() ) );
		verifier( 3 === noms.length && /^Tome 15/.test( noms[ 0 ] ) && /^Tome 14\+/.test( noms[ 1 ] ) && /^Tome 14(?!\+)/.test( noms[ 2 ] ), 'fiche de l’œuvre : 15, 14+, 14', noms );
		await capture( 'oeuvre' );
		const ancien = await page.goto( prep.fiche.replace( /\/$/, '' ) + '/tome-14/' );
		verifier( 200 === ancien.status() && ! /Tome 14\+ ·/.test( await page.title() ), 'tome 14 toujours à son adresse', ancien.status() );
		verifier( 0 === erreursConsole.length, 'aucune erreur JavaScript', erreursConsole );
	} finally {
		await navigateur.close();
	}
	console.log( `[tomes-bonus] ${ controles - ecarts.length } contrôle(s) réussi(s), ${ ecarts.length } écart(s)` );
	return ecarts.length ? 1 : 0;
}

principal().then( ( code ) => process.exit( code ) ).catch( ( e ) => {
	console.error( `[tomes-bonus] erreur technique : ${ e && e.stack ? e.stack : e }` );
	process.exit( 2 );
} );
