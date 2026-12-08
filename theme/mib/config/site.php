<?php
/**
 * Configuration statique du site MIB — Manager in Busines.
 *
 * Tout ce qui change moins d'une fois par an vit ici, pas en base :
 * le fichier est compilé une fois par OPcache puis servi depuis la RAM,
 * sans aucune requête MySQL.
 *
 * Textes : vouvoiement, mots du dirigeant de TPE/PME, aucun chiffre non démontré.
 */

defined( 'ABSPATH' ) || exit;

return array(

	'brand' => array(
		'name'        => 'MIB',
		'long_name'   => 'Manager in Business',
		'promise'     => 'Voir plus tôt. Comprendre plus vite. Agir au bon endroit.',
		'signature'   => array( "Gagnez en temps, en sérénité", 'et en rentabilité chaque mois.' ),
		'description' => "MIB simplifie votre organisation et vos outils quotidiens pour libérer vos heures, fluidifier votre activité et accroître votre rentabilité.",
		'hero_lead'   => 'Un collaborateur dédié à vos côtés avec des points réguliers pour alléger votre charge mentale, attirer de nouveaux clients et développer votre chiffre d\'affaires.',
		'email'       => 'contact@managerinbusiness.com',
		'cal_url'     => 'https://cal.com/mibcontact/15min',
		'city'        => 'Toulouse',
		'postal_code' => '31200',
		'country'     => 'FR',
	),

	// Appel à l'action unique du site.
	'cta' => array(
		'label' => 'Réserver mon diagnostic gratuit',
		'note'  => '15 min · offert · sans engagement',
	),

	/*
	 * Pastilles d'en-tête. Une valeur null masque la pastille :
	 * on n'affiche que des chiffres réellement mesurés et datés.
	 */
	'metrics' => array(
		'co2'       => null,             // ex. '0.03g' après mesure EcoIndex / Website Carbon
		'co2_date'  => null,             // ex. '29/10/2026'
		'rgaa'      => null,             // ex. 'conforme' après audit ; null = masqué
		'rgaa_page' => '/accessibilite/',
	),

	'home' => array(

		'problem' => array(
			'label' => 'Votre quotidien',
			'title' => 'Trop d’outils, pas assez de temps : reprenez le contrôle',
			'text'  => 'Vos outils numériques doivent vous faire gagner des heures et des clients, jamais alourdir votre charge mentale.',
			'more'  => array(
				"Logiciels dispersés, tâches répétitives, arrivée de l'IA : sans accompagnement humain, le numérique crée de la fatigue et vous éloigne de votre cœur de métier.",
				"Un outil mal adapté ou mal compris par vos équipes ne rapporte rien. C'est pourquoi votre collaborateur dédié aligne vos outils et votre organisation pour sécuriser votre rentabilité.",
			),
			'pains' => array(
				array( 'q' => 'Je veux gagner du temps grâce à l’IA, mais je ne sais pas par où commencer..', 'to' => 'ingenierie-data-ia' ),
				array( 'q' => 'Mes équipes sont sous pression et j’aimerais plus de fluidité au quotidien.', 'to' => 'performance-humaine' ),
				array( 'q' => 'Je veux structurer mon entreprise pour grandir sereinement, sans m’épuiser.', 'to' => 'rse-qualite-de-vie-au-travail' ),
				array( 'q' => 'Mon site ne m’apporte pas assez de clients qualifiés et je perds des opportunités.', 'to' => 'web-design-communication' ),
				
			),
		),

		'answer' => array(
			'label' => 'La réponse MIB',
			'title' => 'Vos outils et vos équipes avancent enfin au même rythme.',
			'text'  => 'Nous alignons votre organisation humaine et vos outils numériques pour libérer votre temps et sécuriser votre rentabilité.',
			'more'  => array(
				"Un site performant ne sert à rien si vos équipes sont débordées, et un bon logiciel ne rapporte rien s'il est mal utilisé. Nous relions les deux pour débloquer votre quotidien avant que la surcharge ne s'installe.",
				"Votre collaborateur dédié ajuste vos outils et vos méthodes au bon moment, puis mesure vos gains chaque mois. Pas de grandes théories : uniquement des actions concrètes qui rapportent.",
			),
			'loop'  => array(
				array( 't' => '1. Écoute & Diagnostic', 'd' => 'Identifier vos freins et vos priorités'  ),
				array( 't' => '2. Plan d’action clair', 'd' => 'Choisir les bons outils et le bon expert' ),
				array( 't' => '3. Mise en place', 'd' => 'Déployer sans perturber votre activité' ),
				array( 't' => '4. Suivi mensuel', 'd' => 'Mesurer vos gains et ajuster en continu' ),
			),
			'loop_note' => 'Observer · comprendre · intervenir · mesurer · adapter',
		),

		'method' => array(
			'label' => 'Notre méthode',
			'title' => 'On ne mesure pas pour faire un rapport. On mesure pour faire grandir votre activité.',
			'steps' => array(
				array( 't' => '1. Mesurer', 'd' => 'Nous évaluons l’essentiel : votre site, vos outils, votre organisation et la charge de vos équipes.' ),
				array( 't' => '2. Comprendre', 'd' => 'Votre collaborateur dédié identifie les vrais blocages avant qu’ils ne vous coûtent du temps ou des clients.' ),
				array( 't' => '3. Intervenir', 'd' => 'Nous mobilisons le bon spécialiste et mettons en place la solution sur mesure, sans perturber votre quotidien.' ),
				array( 't' => '4. Adapter', 'd' => 'Nous faisons des points réguliers pour mesurer vos gains et ajuster nos actions en continu.' ),
			),
			'demo'  => 'Lors de votre diagnostic gratuit de 15 min, nous analysons ensemble votre situation en direct.',
		),

		'action' => array(
			'label' => "Sur le terrain",
			'title' => 'Nous ne nous arrêtons pas aux conseils : nous agissons à vos côtés.',
			'text'  => 'Votre collaborateur dédié mobilise le bon spécialiste, sur place ou à distance pour libérer votre temps dès le premier jour.',
		),

		'about' => array(
			'label' => 'Qui sommes-nous',
			'title' => 'Les Man in Back.',
			'punch' => 'Votre équipe d’élite en coulisses. Votre longueur d’avance sur le terrain.',
			'text'  => 'On ne nous voit pas. On voit vos résultats.',
			'more'  => array(
				"La performance de votre entreprise mérite une équipe d’élite, sans la complexité. Les outils numériques devraient alléger votre charge mentale, jamais l’alourdir.",
				"MIB réunit le meilleur de la technologie et de l'accompagnement humain pour vous faire gagner du temps, libérer votre rentabilité et accélérer votre productivité.",
				"Un point de contact unique : votre collaborateur dédié pilote les meilleures compétences pour votre activité, avec des points réguliers pour mesurer vos avancées.",
			),
		),

		'trust' => array(
			'label' => 'Nos garanties',
			'title' => 'Un cadre clair et confidentiel. Des résultats mesurés chez vous.',
			'items' => array(
				array( 't' => 'Confidentialité totale', 'd' => 'Vos données sont utilisées uniquement pour votre diagnostic, puis supprimées.' ),
				array( 't' => 'Respect de vos équipes', 'd' => 'Nous analysons les tendances globales, jamais les individus.' ),
				array( 't' => 'Accompagnement transparent', 'd' => 'Vous savez exactement où nous allons dès le premier échange.' ),
				array( 't' => 'Gains réels et mesurés', 'd' => 'Pas de promesses vagues : nous suivons vos progrès lors de points réguliers.' ),
			),
		),
	),

	/*
	 * Les 4 leviers d'intervention. La clé est le slug de la page WordPress.
	 */
	'groups' => array(
		'humain'  => 'Humain',
		'digital' => 'Digital',
	),
	'expertises' => array(
		'performance-humaine' => array(
			'group' => 'humain',
			'title' => 'Performance & Énergie humaine',
			'tags'  => 'Coaching dirigeant · Cohésion d’équipe · Gestion du stress · Préparation mentale',
			'desc'  => 'Accompagnement individuel et collectif, gestion du stress et préparation mentale pour décider plus sereinement et renforcer l’engagement de vos équipes.',
			'lead'  => 'Retrouvez votre énergie, libérez votre charge mentale et fédérez une équipe engagée du lundi au vendredi.',
		),
		'rse-qualite-de-vie-au-travail' => array(
			'group' => 'humain',
			'title' => 'Organisation & Qualité de vie au travail',
			'tags'  => 'Qualité de vie au travail · Accompagnement managers · Démarche RSE · Fluidité interne',
			'desc'  => 'Amélioration de votre organisation, qualité de vie au travail et démarche RSE concrète pour fidéliser vos talents et fluidifier votre quotidien.',
			'lead'  => 'Structurez votre entreprise pour grandir sereinement avec des équipes qui adhèrent au changement.',
		),
		'ingenierie-data-ia' => array(
			'group' => 'digital',
			'title' => 'Automatisation, Outils & IA',
			'tags'  => 'Intelligence artificielle · Automatisation · Outils métiers · Sécurité des données · Réseaux',
			'desc'  => 'Mise en place de l’IA utile, automatisation de vos tâches répétitives et sécurisation de vos outils pour éliminer les pertes de temps chaque semaine.',
			'lead'  => 'Gagnez des heures précieuses chaque semaine grâce à des outils simples, fiables et adaptés à votre métier.',
		),
		'web-design-communication' => array(
			'group' => 'digital',
			'title' => 'Site Web, Image & Acquisition clients',
			'tags'  => 'Sites web performants · Identité visuelle · Référencement Google · Marketing digital',
			'desc'  => 'Création de sites web rapides, image de marque haut de gamme et visibilité sur Google pour attirer régulièrement de nouveaux clients qualifiés.',
			'lead'  => 'Transformez votre présence en ligne en un véritable commercial qui vous apporte des clients en continu.',
		),
	),

	'footer' => array(
		'cta_title' => 'Et si on faisait le point sur vos leviers de croissance ?',
		'cta_text'  => 'Visibilité en ligne, automatisation des tâches, sérénité des équipes : échangez 15 minutes avec un collaborateur dédié pour identifier vos gains rapides.',
		'reply'     => 'Réponse garantie sous 24 heures ouvrées · Sans engagement',
	),

	'legal' => array(
		'publisher'    => 'SEREGE JUNIOR',
		'status'       => 'Entrepreneur individuel',
		'trade_name'   => 'Manager In Business (MIB)',
		'siret'        => '525 404 695 00039',
		'address'      => '21 rue Simone Boudet, 31200 Toulouse, France',
		'director'     => 'SEREGE JUNIOR',
		'host_name'    => 'OVH SAS',
		'host_address' => '2 rue Kellermann, 59100 Roubaix, France',
		'host_phone'   => '1007',
		'host_note'    => 'Hébergé en France par OVHcloud',
	),

	'pages' => array(
		'legal'         => '/mentions-legales/',
		'privacy'       => '/confidentialite/',
		'accessibility' => '/accessibilite/',
	),
);
