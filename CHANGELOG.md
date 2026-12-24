# Journal des versions

Une entrée par version ; une version par commit (tools/build/version.php, docs/guide-developpeur.md).

## 2.10.0 — 2026-12-24

- Yume Novel 2.10.0 : tomes bonus « 14+ », « 14++ » et numéros intermédiaires (16,5) dans tous les formulaires de l’équipe, compatibilité avec WordPress 7.2 (lien « Lire en ligne » des annonces)

## 2.10.0-dev.2 — 2026-12-24

- Tomes bonus : le numéro d’un tome accepte un suffixe « + », « ++ » ou « +++ » (14+, 14++) en plus des numéros intermédiaires (16,5) dans « Nouveau tome », « Modifier le tome », le formulaire de publication et l’administration ; ordre 14, 14+, 14++, 15 partout ; adresses tome-14-plus et tome-14-plus-plus ; un tome bonus n’est jamais confondu avec le tome principal (doublons, MangaDex, statistiques)

## 2.10.0-dev.1 — 2026-12-24

- Compatibilité WordPress 7.2 : le bouton « Lire en ligne » de l’annonce reçoit bien l’adresse définitive du tome à la publication (WordPress 7.2 enregistre « & » en « &#38; » dans les liens) ; tests indépendants de l’ordre des attributs HTML

## 2.9.0 — 2026-11-09

- Yume Novel 2.9.0 : mettre en page un chapitre sur le site (vue d’équipe « Mettre en page » : styles Récit / Dialogue / Pensée / Centré / Séparateur / Intertitre d’un clic, texte corrigé en place, enregistrement sans annonce avec révision), styles Word nommés et rapport des paragraphes à vérifier à l’import, maquettes

## 2.9.0-dev.4 — 2026-11-09

- Mise en page d’un chapitre sur le site : vue d’équipe « Mettre en page » (?vue=chapitre&id=ID, éditeurs et gérants), accessible depuis la fiche du tome et la vue Corrections ; styles Récit / Dialogue / Pensée / Centré / Séparateur / Intertitre d’un clic ou au clavier, texte corrigé en place (scinder, fusionner, nouveaux paragraphes, collage), actions groupées, annuler / rétablir, enregistrement sans annonce avec révision et protection contre les conflits (routes GET/PUT /yume/v1/chapitres/{id}/mise-en-page, POST …/presence)

## 2.9.0-dev.3 — 2026-11-09

- Import : styles Word nommés reconnus (Récit, Narration, Narratif → récit forcé ; Dialogue et « - Paragraphe » → dialogue même sans puce ; Centré) et rapport des « paragraphes à vérifier » (tiret tapé, liste sans tiret, italique sans style Pensée, centrage à la main) dans l’analyse du formulaire de publication, avec le lien « Mettre en page » des chapitres en ligne ; documents sans style nommé convertis à l’identique

## 2.9.0-dev.2 — 2026-11-09

- Maquettes 2.9.0 : vue « Mettre en page un chapitre » (bureau, mobile) et encart « paragraphes à vérifier » du formulaire de publication (design/maquettes, canvas.json)

## 2.9.0-dev.1 — 2026-11-09

- Cahier des charges 2.9.0 : vue d’équipe « Mettre en page un chapitre » (styles Récit / Dialogue / Pensée / Centré / Séparateur / Intertitre d’un clic, correction du texte en place, enregistrement sans annonce avec révision), styles Word nommés et rapport des paragraphes douteux à l’import, maquettes

## 2.8.0 — 2026-11-08

- Yume Novel 2.8.0 : lecteur manga (doubles pages plus larges que la colonne, zoom − / + / Auto, double clic), sous-chapitres (nature « Sous-chapitre », « Couper aux Titre 2 », libellés « Chapitre 2, partie 1 », sommaire groupé), programmation des sorties (calendrier sur mesure, répartition en N publications par nombre de mots, vue « Programmer les sorties », route /publications/{id}/calendrier), maquettes 2.8.0

## 2.8.0-dev.5 — 2026-11-08

- Programmation des sorties : choix « Calendrier sur mesure » (dates modifiables une à une, une annonce par publication), répartition automatique en N publications par nombre de mots (Service::repartir(), sans couper un chapitre ni un sous-chapitre), vue d’équipe « Programmer les sorties » (?vue=programmer) et route POST /yume/v1/publications/{id}/calendrier pour reprogrammer les chapitres déjà programmés

## 2.8.0-dev.4 — 2026-11-08

- Sous-chapitres : nature « Sous-chapitre » à l’import et à la publication (bouton « Couper aux Titre 2 (sous-chapitres) », marqueur [sous-chapitre] Titre, chapitre parent sans texte absorbé dans ses parties), libellés « Chapitre 2, partie 1 » / « Partie 1 », sommaire du tome groupé par chapitre, en-tête de partie avec surtitre du chapitre ; détection automatique inchangée

## 2.8.0-dev.3 — 2026-11-08

- Lecteur manga : les doubles pages (images paysage) s’affichent plus larges que la colonne, centrées sur la fenêtre en défilement et entières à l’écran en page par page ; nouveau zoom (− / + / Auto, 50 à 300 %, touches + − 0, double clic ou double appui Auto ↔ 200 %), l’image zoomée défilant dans son cadre, réglage gardé sur l’appareil (yn.manga) ; test de bout en bout tools/ci/manga-zoom.sh

## 2.8.0-dev.2 — 2026-11-08

- Maquettes 2.8.0 : lecteur manga (double page, zoom), découpage en sous-chapitres, panneau « Programmer les sorties », sommaire groupé du tome (design/maquettes, canvas.json)

## 2.8.0-dev.1 — 2026-11-08

- Cahier des charges 2.8.0 : lecteur manga (pages paysage plus larges, zoom), sous-chapitres à l’import et à la publication, programmation des sorties (calendrier sur mesure, répartition en N publications, vue dédiée)

## 2.7.3 — 2026-11-02

- Yume Novel 2.7.3 : ajout de chapitres — illustrations modifiées et galerie du tome comparées et remplaçables en place (images provisoires puis traduites) ; planning de l’accueil — encarts des tomes en cours retirés de « Chapitres en lecture », « Tomes en préparation » montre la première étape non terminée

## 2.7.3-dev.2 — 2026-11-02

- Planning sur l’accueil : plus d’encarts des tomes publiés chapitre par chapitre dans « Chapitres en lecture » (déjà dans « Dernières sorties » ; gardés sur la page Planning) ; « Tomes en préparation » montre la première étape non terminée (« Traduction 100 % » devient « Relecture 0 % »), barre et retard compris

## 2.7.3-dev.1 — 2026-11-02

- Ajout de chapitres : un chapitre dont seules les illustrations changent (images provisoires remplacées par leur traduction) est repéré « En ligne, illustrations modifiées » et peut être mis à jour en place ; la galerie d’illustrations du tome a sa ligne de comparaison avec le même choix Garder / Mettre à jour ; bouton « Mettre à jour la lecture en ligne (sans annonce) » quand rien de nouveau ne sort

## 2.7.2 — 2026-10-30

- Yume Novel 2.7.2 : tests indépendants de la date et de la langue, arbre décoratif sur les chapitres (dans la marge libre de la colonne de lecture, jamais sous le texte), anneau de focus du sous-menu de navigation réservé au clavier.

## 2.7.2-dev.2 — 2026-10-30

- Navigation : l'anneau de focus du sous-menu « Yume Novel » (et du menu Bibliothèque) est réservé au clavier ; au clic, Safari et Firefox le faisaient apparaître via le focus posé par programme par le script de menu de WordPress

## 2.7.2-dev.1 — 2026-10-30

- Arbre décoratif sur les chapitres : dans la marge libre à droite de la colonne de lecture (mesurée par yume.js, jamais sous le texte, masqué sous 160 px de marge), à pleine opacité

## 2.7.1 — 2026-10-30

- Tests : serie-a-venir demande au calendrier le mois de la date cible du tome (échec de la CI en fin de mois) ; comptes-fiche compare la moyenne des notes au format de la langue active (« 4,5 » en fr_FR, « 4.5 » sans fichiers de langue)

## 2.7.0 — 2026-10-30

- Yume Novel 2.7.0 : thèmes saisonniers. Le site change d'habillage selon la période (Printemps, Été, Automne, Hiver, Halloween en octobre, Noël en décembre) : un seul thème, une variante par saison programmée depuis Réglages → Thème saisonnier (calendrier à six lignes, fêtes prioritaires, mode manuel ou thème de base, aperçu ?yn-saison réservé aux gérants, vérification chaque nuit et purge des caches). Palettes Nuit et Papier par saison (Sépia et encres inchangés), logo d'en-tête et arbre décoratif en fond de page par saison, décors légers dans l'en-tête, assets versionnés par empreinte de fichier. Guide de l'équipe, contrat technique et design mis à jour (docs/07 et docs/08).

## 2.7.0-dev.5 — 2026-10-30

- Thèmes saisonniers : arbre décoratif d'automne (les six sprites sont livrés)

## 2.7.0-dev.4 — 2026-10-30

- Thèmes saisonniers : arbre décoratif en fond de page (sprites printemps, été, Halloween, hiver, Noël en WebP et AVIF, filigrane à 30 % sous 1 900 px, marge libre au-delà, jamais sur les chapitres, l'espace équipe, Sépia, le contraste renforcé ni sous 1 024 px ; réglage Arbre décoratif). L'arbre d'automne reste à déposer.

## 2.7.0-dev.3 — 2026-10-30

- Thèmes saisonniers : cahier des charges des sprites (arbre décoratif en fond de page, images à générer) et plan d'intégration (docs/08)

## 2.7.0-dev.2 — 2026-10-30

- Thèmes saisonniers : vrai logo de Noël (noel.webp, 320×263) à la place de la copie d'hiver.webp

## 2.7.0-dev.1 — 2026-10-30

- Thèmes saisonniers : module saisons (réglages Pilotage du thème / Thème choisi / Calendrier / Décors animés, type de champ saisons, API yume_saison_*, aperçu ?yn-saison, tâche quotidienne, événement yume_saison_changee et purge des caches), variantes du thème (attribut data-yn-saison, palettes Été / Automne / Halloween / Hiver / Noël en Nuit et Papier, logo saisonnier, décors légers, theme-color), assets versionnés par empreinte de fichier, documentation et guide de l'équipe. noel.webp est provisoirement une copie d'hiver.webp.

## 2.6.0 — 2026-10-24

- Yume Novel 2.6.0 : comptes inscrits dans l'espace équipe. Nouvelle vue « Comptes inscrits » (menu Équipe, gérants et administrateurs) : indicateurs, recherche par pseudo, nom Discord ou e-mail, filtres (rôle, source, Discord, activité, inscription), tri, fiche de chaque compte (identité, lecture, favoris, listes, notes, commentaires, coquilles, notifications) avec « Ajouter à l'équipe », export CSV journalisé (avec e-mail pour les administrateurs seulement), dernier jour d'activité relevé sans heure ni adresse IP. « Ajouter un membre » retrouve aussi un compte par son pseudo public ou son nom Discord (comptes créés depuis la 2.5.0, par le formulaire ou par Discord).

## 2.6.0-dev.8 — 2026-10-24

- Comptes inscrits : guide Word (chapitre, captures, question fréquente), marges des cartes de la fiche

## 2.6.0-dev.7 — 2026-10-24

- Comptes inscrits, lot B : vue liste dans le menu Équipe (indicateurs, recherche, filtres, tri, tableau paginé, export, journal des consultations)

## 2.6.0-dev.6 — 2026-10-24

- Guide de l'équipe : section Comptes inscrits (liste, filtres, fiche, Ajouter à l'équipe, export, RGPD)

## 2.6.0-dev.5 — 2026-10-24

- Comptes inscrits : modèle de données, guide du développeur, recette de mise en production (§13, texte Confidentialité), journal des décisions, démo Playground (activité et source des comptes fictifs)

## 2.6.0-dev.4 — 2026-10-24

- Comptes inscrits, lot D : export CSV journalisé (sans e-mail ; avec e-mail pour les administrateurs) et RGPD (dernière activité et source dans l'export et l'effacement)

## 2.6.0-dev.3 — 2026-10-24

- Comptes inscrits, lot C : fiche d'un compte (identité, lecture, favoris, listes, notes, commentaires, coquilles, notifications, Ajouter à l'équipe, consultation journalisée)

## 2.6.0-dev.2 — 2026-10-24

- Comptes inscrits, lot A : données (liste filtrée, triée et paginée en requêtes groupées, indicateurs, fiche complète, lecture estimée par lot)

## 2.6.0-dev.1 — 2026-10-24

- Comptes inscrits, lot 0 : socle (méta de dernière activité au jour près, source d'inscription, journal des consultations, ajout à l'équipe par compte)

## 2.5.2-dev.1 — 2026-10-24

- Équipe, Ajouter un membre : un compte se retrouve aussi par son pseudo public ou son nom Discord (les comptes créés depuis la 2.5.0, par le formulaire ou par Discord, ont un identifiant généré inconnu de leur titulaire) ; pseudo en double signalé

## 2.5.1 — 2026-10-20

- Yume Novel 2.5.1 : accueil allégé pour les lecteurs connectés. « Reprendre la lecture » et « Nouveaux chapitres depuis votre dernière lecture » ne font plus qu'un seul bloc de 3 cartes (dernière lecture en premier avec « Continuer », puis les séries avec de nouveaux chapitres) ; le bandeau du bas ne répète plus la lecture et garde « Rejoindre le Discord ». Dates au format du site (« 18 oct. »), boutons des cartes alignés.

## 2.5.1-dev.1 — 2026-10-20

- Accueil : « Reprendre la lecture » et le rattrapage fusionnés en un seul bloc de 3 cartes (dernière lecture en premier, bandeau du bas en repli Communauté), dates au format du site

## 2.5.0 — 2026-10-20

- Yume Novel 2.5.0 : fonctionnalités lecteurs. Signaler une coquille depuis le lecteur (sélection du passage, file « Corrections » de l'espace équipe, annonce Discord à l'équipe, lecteur remercié quand c'est corrigé) ; connexion et création de compte avec Discord (à mettre en service dans les réglages) ; recommandations « Si vous avez aimé… » sur les fiches et « Pour vous » dans Mon compte ; « Nouveaux chapitres depuis votre dernière lecture » sur l'accueil et « À rattraper » dans Mon compte ; inscription avec un pseudo public distinct de l'identifiant de connexion (connexion par e-mail). Alerte dans Santé du site quand les inscriptions sont fermées.

## 2.5.0-dev.9 — 2026-10-20

- Connexion Discord : Client ID et Client Secret saisis dans les réglages (Yume → Réglages ou Réglages de l'espace équipe), cas normal sur WordPress.com où wp-config.php n'est pas modifiable ; Santé du site ne le signale plus

## 2.5.0-dev.8 — 2026-10-19

- Lecteurs, intégration : e-mail « choisissez votre mot de passe » sans l'identifiant généré, connexion Discord sans écran d'autorisation répété (prompt=none, filtre yume_discord_prompt), doublon de pseudo avec « & » détecté, démo Playground (4 œuvres, favoris croisés, rattrapage, coquilles), contrat, guide de l'équipe et mise en service Discord

## 2.5.0-dev.7 — 2026-10-19

- Lecteurs, lot L2 : connexion avec Discord (OAuth2 + PKCE, création et liaison de compte, administrateurs exclus ; inactif tant que l'application Discord n'est pas configurée)

## 2.5.0-dev.6 — 2026-10-19

- Lecteurs, lot L1 : signaler une coquille (bouton sur sélection dans le lecteur, vue équipe Corrections, Discord équipe, lecteur remercié quand c'est corrigé)

## 2.5.0-dev.5 — 2026-10-19

- Lecteurs, intégration : les tests de la page Mon compte comptent les rubriques du module social seulement (Pour vous et À rattraper coupées)

## 2.5.0-dev.4 — 2026-10-19

- Lecteurs, lot L3 : recommandations « Si vous avez aimé… » (fiche œuvre, rubrique Pour vous)

## 2.5.0-dev.3 — 2026-10-19

- Lecteurs, lot L5 : rattrapage des nouveaux chapitres (accueil et Mon compte, lecteurs connectés)

## 2.5.0-dev.2 — 2026-10-19

- Lecteurs, lot L6 : pseudo public distinct de l'identifiant (inscription par pseudo public et e-mail, identifiant généré, connexion par e-mail, avis aux anciens comptes, registration_errors rétabli)

## 2.5.0-dev.1 — 2026-10-19

- Lecteurs, lot 0 : socle des comptes (création de compte unique, points d'extension du compte et des formulaires, RGPD, réglage secret, alerte inscriptions fermées)

## 2.4.0 — 2026-10-19

- Yume Novel 2.4.0 : statistiques d'audience dans l'espace équipe (menu Site → Statistiques). Toute l'équipe voit le trafic Jetpack (vues, visiteurs, contenus, référents, recherches, pays), les chiffres par œuvre (favoris, suiveurs alertés, lecteurs, chapitres lus estimés, listes), les classements et les chiffres des lecteurs, sur 7, 30 ou 90 jours ou 12 mois ; les gérants et administrateurs voient aussi la liste des lecteurs qui suivent chaque œuvre (pseudo, date, alertes), avec export CSV journalisé. Historique quotidien à partir de l'installation. Guide de l'équipe : « Statistiques d'audience ».

## 2.4.0-dev.7 — 2026-10-19

- Statistiques : la liste nominative précise que le pseudo affiché est celui des commentaires (souvent aussi l'identifiant de connexion, le pseudo d'inscription servant aux deux)

## 2.4.0-dev.6 — 2026-10-19

- Statistiques : documentation, guide de l'équipe, démo Playground, lien depuis les Indicateurs

## 2.4.0-dev.5 — 2026-10-19

- Statistiques, lot D : page Statistiques de l'espace équipe (menu Site, onglets Aperçu, Trafic, Œuvres, Lecteurs, fiche d'une œuvre, graphiques SVG accessibles, sans JavaScript)

## 2.4.0-dev.4 — 2026-10-19

- Statistiques, lot C : liste nominative des favoris et suiveurs d'une œuvre (pseudo, date, alertes ; gérants et administrateurs), export CSV du classement et de la liste, exports nominatifs journalisés

## 2.4.0-dev.3 — 2026-10-19

- Statistiques, lot B : compteurs par œuvre (favoris, suiveurs alertés, listes, lecteurs, chapitres lus), classements, historique quotidien (cron, rattrapage, rétention 400 jours)

## 2.4.0-dev.2 — 2026-10-19

- Statistiques, lot A : trafic Jetpack (vues, visiteurs, contenus, référents, recherches, pays ; cache, repli et données simulées hors production)

## 2.4.0-dev.1 — 2026-10-19

- Statistiques, lot 0 : socle du module (capacités, table d'historique, cron, routes REST)

## 2.3.1-dev.1 — 2026-10-18

- Documentation MangaDex : vérifications en production de la 2.3.0 (cache des images, stockage, sécurité), journal des décisions et des releases

## 2.3.0 — 2026-10-18

- Yume Novel 2.3.0 : lecture sur le site des mangas que l'équipe publie sur MangaDex (groupe Yume Novel). Les pages sont relayées par le site au moment de la lecture, aucune image n'est gardée. Lecteur en défilement ou page par page, qualité économie de données (par défaut) ou originale. Une œuvre « Manga » se lie à sa série par le champ « Lien MangaDex de la série » du formulaire équipe ; la synchronisation horaire (coupée par défaut, Réglages → Mangas (MangaDex)) crée tomes et chapitres, sans annonce au premier import. Garde-fous : œuvre « Licenciée » ignorée, chapitre mis en brouillon par l'équipe jamais remis en ligne, chapitres en double ignorés, retraits massifs suspendus, simulation sans écriture. Rapport et procédures : Yume → Mangas (MangaDex), docs/mangadex.md, guide de l'équipe.

## 2.3.0-dev.14 — 2026-10-17

- MangaDex : garde-fou des chapitres en double (un seul chapitre par numéro, doublons au rapport)

## 2.3.0-dev.13 — 2026-10-17

- MangaDex, recette 2.3.0-dev.12 : tome créé au planning (« Nouveau tome », sans fichier) repris et publié par la synchronisation à son premier chapitre ; tome retiré par l'équipe laissé hors ligne (alerte) ; chapitres hors ligne mis à jour comptés à part ; textes du réglage et du guide (pas de tome ni de chapitre à créer pour un manga, « Annoncer un tome de manga au planning »)

## 2.3.0-dev.12 — 2026-10-17

- MangaDex, étapes 7 et 8 : guide de l'équipe (chapitre « Les mangas (MangaDex) » : lier un manga, publier, vérifier la synchronisation, retirer ; « Lire un manga »), guide en ligne, guide développeur, prototype marqué comme remplacé ; recette de bout en bout sur la vraie API

## 2.3.0-dev.11 — 2026-10-17

- MangaDex, étape 6 : règles — œuvre « Licenciée » ignorée par la synchronisation (rien de créé, modifié ni remis en ligne, rapport), chapitre mis en brouillon par l'équipe jamais remis en ligne, rappel « publié sur MangaDex = public tout de suite » (page Mangas, boîte de l'œuvre, formulaire équipe), procédures de retrait (docs/mangadex.md)

## 2.3.0-dev.10 — 2026-10-17

- CI, contrôle de rendu : code de sortie du serveur PHP et lignes du noyau affichés quand il s'arrête en cours de route (plantage sans message à diagnostiquer)

## 2.3.0-dev.9 — 2026-10-17

- Normes de code : alignement corrigé dans le formulaire équipe des œuvres (PHPCS)

## 2.3.0-dev.8 — 2026-10-17

- Formulaire équipe des œuvres : champ « Lien MangaDex de la série » pour un manga (facultatif ; adresse de série ou identifiant ; refusé pour une adresse de chapitre ou d'un autre site, un type autre que Manga ou une série déjà liée ; vidé = œuvre déliée), pastilles « MangaDex » et « Lien MangaDex manquant »

## 2.3.0-dev.7 — 2026-10-16

- Lecteur MangaDex (recette 2.3.0-dev.6) : cadre d'une page pas encore chargée borné à l'écran en mode page (proportion gardée), page alignée sous la barre à l'ouverture en mode page, message et lien « Lire ce chapitre sur MangaDex » quand le lecteur est coupé

## 2.3.0-dev.6 — 2026-10-16

- MangaDex, étape 5 : lecteur des chapitres MangaDex dans le modèle « Chapitre » (défilement par défaut ou page par page, moitié droite = page suivante quel que soit le sens, qualité économie de données ou originale avec son poids, choix gardés dans yn.manga, suivi de lecture par page, crédits et repli « Lire sur MangaDex ») ; lecteur, proxy et synchronisation activables (yume_mangadex_lecteur_pret vrai)

## 2.3.0-dev.5 — 2026-10-16

- Tests mangadex : heure de référence des flux simulés figée par test (relance « sans effet » instable si une seconde passait entre deux reconstructions du flux)

## 2.3.0-dev.4 — 2026-10-16

- MangaDex, étape 4 : proxy des pages (/?yume_mdx_image=…) limité aux chapitres publiés de la base, image relayée sans rien garder, type vérifié, cache d'un an, pause après 429/403, signalement à MangaDex après la réponse avec coupe-circuit ; fermé tant que le lecteur n'est pas livré

## 2.3.0-dev.3 — 2026-10-16

- MangaDex, étape 3 : synchronisation horaire des chapitres du groupe (tomes par volume, import initial sans annonce, mises à jour et retraits, garde-fous, simulation, page Yume → Mangas (MangaDex)) ; coupée tant que le lecteur n'est pas livré

## 2.3.0-dev.2 — 2026-10-16

- Mangas MangaDex, étape 2 : modèle de données. Une œuvre peut être liée à une série MangaDex (boîte « MangaDex » de l'œuvre, adresse ou identifiant) ; un chapitre peut être hébergé sur MangaDex (identifiant, pages, version, groupes ; informations en lecture seule dans l'administration). Un volume MangaDex devient un tome, les chapitres sans volume vont dans un tome « Chapitres ». Rien de visible pour les lecteurs.

## 2.3.0-dev.1 — 2026-10-16

- Mangas MangaDex, étape 1 : module mangadex, client de l'API MangaDex (chapitres en français du groupe, paginés ; serveur d'images d'un chapitre gardé 10 min ; User-Agent réel, jamais de nouvel essai après une limite) et réglage « Groupe MangaDex » (Yume Novel par défaut). Rien de visible pour les lecteurs.

## 2.2.2 — 2026-10-16

- Yume Novel 2.2.2 : intégration du jeu WordEnd au site annulée avant sa mise en ligne. La page /jeu/, le bloc « Jeu WordEnd » et le lien du menu sont retirés ; l'easter egg (code Konami, papillon de SukaSuka) reste inchangé.

## 2.2.1 — 2026-10-16

- Yume Novel 2.2.1 : prototype jetable de lecture des mangas hébergés sur MangaDex (tools/mangadex-prototype, non livré avec Yume Core) : plugin de test (images relayées par WordPress, seuls les chapitres des séries de la liste blanche, lecteur, mesures), protocole d’essai sur un PC puis, au besoin, essai bref et réversible en production.

## 2.2.0 — 2026-10-16

- Yume Novel 2.2.0 : page officielle du jeu WordEnd (/jeu/, lien « Jeu WordEnd » du sous-menu Yume Novel). Elle affiche le jeu Yume-WordEnd (Godot, servi sur jeu.yumenovel.fr) dans une iframe créée au clic sur « Lancer le jeu », avec plein écran, ouverture dans un nouvel onglet, version Windows, commandes, sauvegarde et crédits. Après la mise à jour : « Recréer les pages manquantes » crée la page. Easter egg : « Seniorious » (et non « Seniolis »).

## 2.1.9 — 2026-10-16

- Yume Novel 2.1.9 : correctif de la publication. « Paramètre(s) invalide(s) : chapitres_prevus » ne bloque plus l'envoi quand « Chapitres prévus » est laissé vide (formulaire de publication et ajout d'un tome au planning par l'API) ; même correction pour l'intervalle entre deux chapitres, la couverture et le tome laissés vides. Une valeur saisie invalide reste refusée.

## 2.1.8 — 2026-10-07

- Yume Novel 2.1.8 : recette planning et Discord. Page Planning : parmi les tomes publiés, seuls ceux parus aujourd'hui (depuis minuit, heure de Paris) et ceux en cours de publication restent affichés. Discord : les annonces de chapitres ont leur propre canal, réglable (salon des sorties par défaut, salon dédié avec son webhook, ou aucune), visible et testable dans « Santé du site ».

## 2.1.7 — 2026-10-06

- Yume Novel 2.1.7 : recette du planning. Heure de sortie enregistrée avec la date cible du tome (elle n'était gardée qu'avec un rythme et revenait à 18:00), reprise par le rythme des chapitres et affichée partout (« sam. 10 oct. · 20 h », compte à rebours, ICS horodaté). Option « Série à venir » des œuvres : le Tome 1 paraît au planning public sous « Nouvelle série à venir » (nom modifiable), sans titre, couverture ni lien, jusqu'à la première publication ; pastille « Titre caché au public » pour l'équipe. Guide de l'équipe mis à jour.

## 2.1.6 — 2026-10-02

- Yume Novel 2.1.6 : section Planning de l'accueil sous « Dernières sorties » (prochain tome à la une avec compte à rebours et avancement, chapitres en lecture programmés et publiés récemment, tomes en préparation), page Planning enrichie (bandeau du prochain tome, vue « Chapitres », barres d'avancement, tomes publiés chapitre par chapitre « En cours · N chapitres sur M » avec prochain chapitre, cartes sur mobile, légende complétée), guide de l'équipe mis à jour.

## 2.1.5 — 2026-10-02

- Yume Novel 2.1.5 : publication chapitre par chapitre (Nouveau tome, Ajouter des chapitres avec sortie maintenant, au rythme ou à une date, liens PDF/EPUB avec le dernier chapitre ou tout publier maintenant), Modifier le tome et Tous les tomes dans l'espace équipe, état des tomes (Planifié, En cours de publication, Publié) et des œuvres (Licenciée réversible, En pause sans rappels), affichage « En cours · 3 sur 12 » pour les lecteurs, descriptions d'image Word ignorées à l'import, guide Word de l'équipe.

## 2.1.5-dev.9 — 2026-10-02

- Fin d'un tome : « Le tome est complet » publie tout maintenant (chapitres programmés compris) ; option « Publier les liens avec le dernier chapitre » (tome « Publié » à la sortie du dernier chapitre programmé) ; « Chapitres prévus » relevé d'office quand le fichier apporte plus de chapitres et modifiable dans le formulaire de publication et dans « Modifier le tome » ; docx2chapters --liens-dernier, --chapitres-prevus ; guide Word mis à jour.

## 2.1.5-dev.8 — 2026-10-01

- État du tome choisi par l'équipe (Planifié, En cours de publication, Publié) avec confirmations ; retour à « Planifié » retire la lecture ; guide Word de l'équipe aligné sur les écrans.

## 2.1.5-dev.7 — 2026-10-01

- État des œuvres modifiable depuis la liste « Œuvres » ; « Licenciée » retire la lecture en ligne et les liens (réversible) ; œuvre en pause, terminée, abandonnée ou licenciée : plus de rappels ni d'alertes.

## 2.1.5-dev.6 — 2026-10-01

- Guide de l'équipe en Word (docs/guide-equipe) : procédures illustrées, généré depuis procedures.md par tools/guide, vérifié en CI.

## 2.1.5-dev.5 — 2026-10-01

- États : libellés équipe d’un tome (Planifié, En cours de publication, Publié) et d’une œuvre, œuvres sans rappels de planning (socle).

## 2.1.5-dev.4 — 2026-10-01

- Publication chapitre par chapitre : « Nouveau tome » (remplace « Ajouter un tome au planning »), « Modifier le tome » dans l'espace équipe (plus d'écran wp-admin sans thème), « Tous les tomes » par parution, formulaire « Ajouter des chapitres » (comparaison au tome, sortie maintenant / au rythme / à une date, annonces de chapitre, « Tome complet » avec PDF et EPUB), affichage public « En cours · 3 sur 12 ».

## 2.1.5-dev.3 — 2026-10-01

- Tomes : parution (à paraître, en cours, complet), chapitres prévus et rythme de sortie (socle de la publication chapitre par chapitre).

## 2.1.5-dev.2 — 2026-10-01

- Import : les descriptions d’image générées par Word (« Une image contenant… », « Le contenu généré par l’IA peut être incorrect ») ne sont plus reprises comme texte alternatif ni comme titre des illustrations ; avertissement à l’import.

## 2.1.5-dev.1 — 2026-10-01

- Documentation : état de production au 1er octobre 2026, journal des décisions, règle de livraison d'après-lancement, contrôles CI obligatoires alignés sur ci.yml, modèle de données et guides remis à jour.

## 2.1.4 — 2026-09-30

- Easter egg WordEnd : mini-jeu caché « Chtholly – Bats-toi contre ton destin » (code Konami, appui long sur la bascule de thème, papillon de la fiche SukaSuka) : Chtholly contre des vagues de Timeres, décor peint, musique de fond réglable.

## 2.1.4-dev.8 — 2026-09-30

- WordEnd : cases de damier collées à Chtholly retirées (pose de repos), touche M (musique) reconnue en AZERTY.

## 2.1.4-dev.7 — 2026-09-30

- WordEnd : titre « Chtholly – Bats-toi contre ton destin ».

## 2.1.4-dev.6 — 2026-09-30

- WordEnd : Échap met la partie en pause, un second Échap ferme le jeu.

## 2.1.4-dev.5 — 2026-09-30

- WordEnd : décor peint (coucher de soleil sur les dunes) et musique de fond « Scarborough Fair » pendant la partie, avec volume et bouton muet (touche M), réglages mémorisés.

## 2.1.4-dev.4 — 2026-09-30

- WordEnd : un Timere n'attaque plus depuis l'extérieur de l'écran (il avance jusqu'à être à moitié visible).

## 2.1.4-dev.3 — 2026-09-30

- WordEnd : course du Timere alignée sur la tête (plus d'à-coup), ancres et images de coup vérifiées par les tests.

## 2.1.4-dev.2 — 2026-09-30

- WordEnd : Timere d'après la planche verte (repos, marche, fouet, morsure) et une planche complémentaire (course, dégâts, mort), à la même échelle ; portées et boîtes des attaques ajustées.

## 2.1.4-dev.1 — 2026-09-29

- Easter egg WordEnd : mini-jeu caché (code Konami, appui long sur la bascule de thème, papillon de la fiche SukaSuka) où Chtholly repousse des vagues de Timeres ; planches de sprites découpées depuis les planches générées (tools/wordend), Timeres restylés en pixel art vert.

## 2.1.3 — 2026-09-29

- Version 2.1.3 : contenu de la 2.1.2 (planning à jour pour les visiteurs, commentaires pleine largeur, reprise de migration) et relance manuelle de la Release.

## 2.1.3-dev.1 — 2026-09-29

- Release : relance manuelle sur un tag (Run workflow) si la pose du tag n'a pas créé de run

## 2.1.2 — 2026-09-29

- Version 2.1.2 : planning à jour pour les visiteurs (cache WordPress.com), commentaires pleine largeur sur les fiches, reprise de migration fiabilisée.

## 2.1.2-dev.3 — 2026-09-29

- Commentaires des fiches œuvre et tome : pleine largeur de la carte, marges intérieures rétablies

## 2.1.2-dev.2 — 2026-09-29

- Planning : pages publiques 60 s au plus dans le cache de WordPress.com, purgées à chaque mise à jour

## 2.1.2-dev.1 — 2026-09-29

- Migration : journal des catégories réconcilié en fin d'exécution (reprise après un arrêt brutal)

## 2.1.1 — 2026-09-29

- Version 2.1.1 : œuvres (création, modification, genres, cadrage des couvertures), menu de l'équipe en rubriques, fonds tirés des couvertures, découpage manuel des chapitres à l'import.

## 2.1.1-dev.4 — 2026-09-29

- Import : découpage manuel des chapitres, étiquettes DOCX (Prologue, 1, Bonus…), ouvertures illustrées

## 2.1.1-dev.3 — 2026-09-29

- Couvertures : cadrage réglable à la création et sur les œuvres existantes.

## 2.1.1-dev.2 — 2026-09-29

- Vue Œuvres : mise en page de la section Genres, intitulés et bouton de fichier.

## 2.1.1-dev.1 — 2026-09-29

- Espace équipe : modifier les œuvres, genres, menu en rubriques ; fonds tirés des couvertures ; ligne « Tomes 1 à N » qui disparaît à l'ouverture.

## 2.1.0 — 2026-09-29

- Espace équipe : vue « Œuvres » et formulaire « Nouvelle œuvre ».

## 2.0.2 — 2026-09-29

- Version 2.0.2 : correctifs de la recette (menus de l'œuvre, règles de réécriture, CI unique).

## 2.0.2-dev.1 — 2026-09-29

- Menus de la fiche œuvre visibles sous la bannière ; règles de réécriture rétablies si un vidage les a effacées ; CI une seule fois par changement.

## 2.0.1 — 2026-09-29

- Yume Novel 2.0.1 : correctifs de la recette (Tous les tomes, Mes tâches, remplacement de la lecture en ligne en deux temps, connexion en façade, images EMF, EPUB, dialogues, commentaires, Ko-fi, formulaires).

## 2.0.1-dev.8 — 2026-09-29

- Remplacement de la lecture en ligne en deux temps : vérifier (versions en attente, aperçus réservés à l'équipe, rien ne change en ligne), puis remplacer ou annuler ; nettoyage après 7 jours.

## 2.0.1-dev.7 — 2026-09-29

- Connexion en façade : /connexion/ ne passe plus par wp-login.php (erreurs affichées sur la page, limitation propre, administrateurs renvoyés vers la connexion WordPress).

## 2.0.1-dev.6 — 2026-09-29

- Espace équipe : vues « Tous les tomes » (publiés compris, remplacer la lecture en ligne par un nouveau DOCX ou EPUB) et « Mes tâches » ; remplacement de lecture en ligne annoncé clairement et sans nouvelle annonce.

## 2.0.1-dev.5 — 2026-09-29

- Import : images EMF/WMF des DOCX converties (bitmap extrait), EPUB : italique, gras et centrage lus dans les feuilles de style (pensées détectées), tiret de dialogue reconnu après tout espace.

## 2.0.1-dev.4 — 2026-09-29

- Commentaires : formulaire Jetpack / WordPress.com (Verbum) désactivé, le formulaire du thème Yume reprend sa place.

## 2.0.1-dev.3 — 2026-09-29

- Lecture : première lettre des dialogues alignée exactement sur celle des pensées (tiret isolé au rendu dans une boîte suspendue, quelle que soit la police).

## 2.0.1-dev.2 — 2026-09-29

- Lecture : dialogues décalés comme les pensées (tiret cadratin en retrait suspendu).

## 2.0.1-dev.1 — 2026-09-29

- Recette : bouton Ko-fi de l'en-tête aligné (cœur et texte centrés), champs du formulaire « Ajouter un membre » alignés quand un libellé passe sur deux lignes.

## 2.0.0 — 2026-09-29

- Yume Novel 2.0.0 : nouveau site (thème Yume, extension Yume Core), migration de l'ancien site, espace équipe, planning, lecture en ligne, glossaires, comptes lecteurs.

## 2.0.0-dev.14 — 2026-09-28

- Dernières corrections : vue Glossaires (liens soulignés, plus de débordement à 390 px, titres alignés sur les autres vues, repère nommé), identifiants _yn_nonce uniques dans les formulaires du compte.

## 2.0.0-dev.13 — 2026-09-28

- Revue de sécurité : abonnements Web Push liés à la session (révoqués à la déconnexion et au changement de mot de passe), purge des nouvelles tables à la désinstallation, brouillon de glossaire en base (plus en cache objet), détection de transaction compatible MySQL 8, pause d'un tome invalidant ICS et indicateurs, listes publiques à jeton aléatoire, purge Batcache, signalements pondérés par l'ancienneté et jamais de masquage automatique pour l'équipe.

## 2.0.0-dev.12 — 2026-09-28

- Corrections du parcours final : liens des commentaires soulignés, Échap des suggestions sans fermer le menu mobile, tableau du tableau de bord défilant à 390 px, « des »/« du » dans les titres d'annonce, messages de publication exacts sans DOCX.

## 2.0.0-dev.11 — 2026-09-28

- Glossaire : lecteur YAML en temps linéaire pour les chaînes entre guillemets et les listes en ligne sur plusieurs lignes (déni de service par le CPU corrigé).

## 2.0.0-dev.10 — 2026-09-28

- Santé du site intégrée à l'espace équipe (?vue=sante, design du site, dates en français) ; Yume → Santé redirige vers la vue ; prérequis affichés une seule fois ; libellés des tâches de notifications.

## 2.0.0-dev.9 — 2026-09-28

- Glossaire : nouvelle structure Yume-Trad (graphies_refusees en notes d'équipe, genre « ? », termes_source vide, termes anglais en lang="en", terme VO identique au nom non répété).

## 2.0.0-dev.8 — 2026-09-28

- Phase 3 nouvelles pages : glossaire par œuvre (format YAML de Yume-Trad, envoi ponctuel authentifié, téléversement et historique dans l'espace équipe, notes de traduction réservées à l'équipe) ; onglets de la fiche d'œuvre et actualités par œuvre ; page « Rejoindre l'équipe » et profils publics de contributeurs sur consentement ; listes de lecture, centre de notifications et notifications navigateur ; recherche avancée insensible aux accents avec suggestions (chapitres désactivés par défaut).

## 2.0.0-dev.7 — 2026-09-28

- Routage : sous-pages d'œuvre /oeuvres/{oeuvre}/{onglet}/ déclarées par le filtre yume_sous_pages_oeuvre (préparation des actualités et du glossaire).

## 2.0.0-dev.6 — 2026-09-28

- Phase 2 améliorations : flux ICS du planning, calendrier mensuel et RSS par œuvre ; vue Indicateurs et page Santé (crons, e-mails, test Discord) ; pause d'un tome, tri « en retard d'abord », export CSV, rappels plafonnés ; signalement et modération des commentaires, badge Équipe ; lecture hors ligne, police OpenDyslexic, contraste renforcé, statistiques de lecture ; matrice de sécurité REST, DOCX et EPUB piégés, axe-core en CI ; lecteur YAML pour le glossaire.

## 2.0.0-dev.5 — 2026-09-28

- Phase 1 corrections : accessibilité (liens du journal soulignés, repère de la barre de lecture, recherches nommées, titres de Nos réseaux), accueil avec h1, partenaires du pied de page suivant le réglage, lien Contactez-nous, libellés français quelle que soit la langue, liens d'auteur sans 404, Open Graph et Twitter Cards, requêtes N+1 supprimées, vues de l'espace équipe extensibles (yume_vues_equipe).

## 2.0.0-dev.4 — 2026-09-28

- Phase 0 sécurité : intégrité des mises à jour (SHA256SUMS, hôtes autorisés), points d'entrée WordPress (REST utilisateurs, XML-RPC, en-têtes, inscription et mot de passe oublié limités), gérant sans gestion directe des comptes, liste de mise en production et avis des prérequis, Dependabot et CODEOWNERS.

## 2.0.0-dev.3 — 2026-09-26

- Page « Illustrations » avant le chapitre 1 (/lire/{œuvre}/{tome}/illustrations/) : galerie du début du tome dans le lecteur, sommaire, navigation et bouton « Commencer la lecture ».

## 2.0.0-dev.2 — 2026-09-26

- Ajout au catalogue sans annonce (formulaire, REST, CLI : cochée par défaut pour un tome déjà en ligne) et page « Lecture à compléter » de l'espace équipe.

## 2.0.0-dev.1 — 2026-09-26

- Versionnage : une version par commit (tools/build/version.php, CHANGELOG.md, hook pre-commit, contrôle en CI).

## 2.0.0-dev — 2026-09-26

Refonte complète (audit, plan, maquettes, thème `yume`, extension `yume-core`, migration, outillage) ; historique des commits avant le versionnage par commit :

- Ajouter l'audit, le plan de refonte v2 et les maquettes (4848a40)
- Adapter le plan au plan WordPress.com actuel (d6f8c15)
- Revoir la direction visuelle : crépuscule sakura et accueil bibliothèque (e3b8340)
- Alléger l'accueil : bibliothèque en menu déroulant, bannière actuelle (cb441e2)
- Poser le socle du plugin yume-core et le contrat technique (dc8892c)
- Inscrire la règle de livraison : rien sur le site sans le Go de l'équipe (300b3e1)
- Point d'étape : thème yume en cours d'écriture (non vérifié) (5ae80c2)
- Point d'étape vague 1 : travail en cours des agents (non vérifié) (a2bad55)
- Point d'étape vague 1 : analyse de migration en cours (non vérifié) (993d87a)
- Point d'étape vague 1 : parseurs et fixtures de migration (non vérifié) (8a96954)
- Vague 1 vérifiée : cœur, thème, outillage, analyse de migration (0e134af)
- Aligner docs/05 sur l'outillage réellement livré (a668ef8)
- Vague 2 : import/publication, planning/équipe, lecteur/comptes, bibliothèque, migration (9dba155)
- Contrat : précisions de la vague 2 (routes, pages, métas, ancre de reprise) (8289518)
- Point d'étape : intégration en préproduction (non vérifié) (99d4e52)
- Revue croisée : correction des 53 constats confirmés (6469348)
- Restes de la revue hors périmètre des correcteurs (8f0cced)
- PHPCS : dépôt propre (le job Normes de la CI est bloquant) (54974a0)
- Lecture : barre unique ; test local avec Playground sur le clone (691d219)
- CI : contrôle de rendu du thème sous WordPress 6.6 et la dernière version (857e5d6)
- Espace équipe : page « Membres et rôles » pour les gérants (1ae7595)
- Démo : pages du menu « Yume Novel » et Contact (9a57c28)
- Guide de test local : ponctuation (9d5aa11)
- Menu : « Contact » ouvre le Discord de Yume (réglage discord_invite) (afd61ef)
- Scan fonctionnel : 22 manques corrigés (planning, espace équipe, publication, pages, lecteurs, partenaires) (23a0020)
- Documentation : contrat technique et guide de l'équipe à jour après le scan fonctionnel (cbdad34)
- Discord : invitation par défaut discord.gg/yumenovel (menu Contact, pied de page, bandeau, réglages) (54bcb9a)
- Partenaires : logos embarqués quand la médiathèque ne les a pas (485117b)
- Discord et X à jour, FAQ réécrite, pages réelles dans la démo (89b3802)
- Espace équipe : page « Réglages » intégrée (?vue=reglages) (c9e9212)
- Pages « Nos réseaux » et « Contact » réécrites (04a0083)
- Nos réseaux : image Discord retirée (ee5d923)
