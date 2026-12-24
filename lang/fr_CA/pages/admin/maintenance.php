<?php

/*
 * Text used only on this page (resources/views/pages/admin/⚡maintenance.blade.php), as __('pages/admin/maintenance.key').
 * Text shared by several pages stays in lang/fr_CA.json.
 */

return [

    'areaLabel' => 'Section',
    'areaListLabel' => [
        'accounts' => 'Comptes',
        'dashboard' => 'Tableau de bord',
        'public' => 'Site public',
        'technical' => 'Technique',
    ],
    'clearCachesLabel' => 'Vider les caches',
    'confirmPendingMigrationsLabel' => 'Lancer les migrations en attente? Sauvegardez d’abord la base de données.',
    'descriptionLabel' => 'À faire après une mise en ligne. Sauvegardez la base de données avant de lancer les migrations.',
    'downloadWordLabel' => 'Télécharger (Word)',
    'featureDescriptionLabel' => 'Description',
    'featureLabel' => 'Fonctionnalité',
    'featureListLabel' => [
        'accounts' => ['name' => 'Comptes et connexion', 'description' => 'Connexion, profils (Invité, Membre, Responsable, Administrateur), réinitialisation du mot de passe, authentification à deux facteurs, clés d’accès, paramètres et suppression du compte.'],
        'admin-dashboard' => ['name' => 'Tableau de bord d’administration', 'description' => 'Gestion du contenu du site à partir du tableau de bord (Fonctionnalité 08). La gestion des utilisateurs est déjà en place.'],
        'appearance' => ['name' => 'Affichage clair ou sombre', 'description' => 'Choix d’affichage sur les pages du compte, gardé dans le navigateur.'],
        'bible-studies' => ['name' => 'Études bibliques', 'description' => 'Séries d’études et leurs documents (Fonctionnalité 04).'],
        'contact-form' => ['name' => 'Page et formulaire de contact', 'description' => 'Coordonnées et formulaire, avec la demande « Je souhaite m’inscrire », la protection contre le pourriel et une copie dans la boîte du ministère (Gmail).'],
        'design-system' => ['name' => 'Système de design', 'description' => 'Couleurs, polices, logos et composants communs (Fonctionnalité 01); fichiers et décisions du propriétaire en attente.'],
        'events-calendar' => ['name' => 'Événements et calendrier', 'description' => 'Événements à venir et activités récurrentes, dans les deux langues (Fonctionnalité 03).'],
        'foundation' => ['name' => 'Site bilingue et hébergement', 'description' => 'Adresses en français et en anglais (/fr, /en), hébergement chez HostPapa, guides de mise en ligne et de retour en arrière.'],
        'homepage' => ['name' => 'Page d’accueil', 'description' => 'Accueil, culte du dimanche, événements en vedette et présentation du ministère.'],
        'inquiries' => ['name' => 'Boîte des demandes', 'description' => 'Messages du formulaire de contact : ouvrir, répondre par courriel, supprimer (administrateurs).'],
        'maintenance' => ['name' => 'Maintenance', 'description' => 'Vider les caches, lancer les migrations, cette liste des fonctionnalités (administrateurs).'],
        'media-library' => ['name' => 'Galerie de médias', 'description' => 'Photos, illustrations, vidéos et documents PDF par catégorie, avec les demandes de permission aux personnes montrées et les médias affichés sur la page d’accueil (Fonctionnalité 05).'],
        'privacy-policy' => ['name' => 'Politique de confidentialité', 'description' => 'Politique de confidentialité selon la Loi 25, /fr/confidentialite et /en/privacy.'],
        'resources' => ['name' => 'Ressources', 'description' => 'Documents et liens pour les membres et les visiteurs (Fonctionnalité 06).'],
        'seo' => ['name' => 'Moteurs de recherche (SEO)', 'description' => 'Titres et descriptions des pages, aperçus des liens, liens hreflang, plan du site et données structurées.'],
        'user-management' => ['name' => 'Gestion des utilisateurs', 'description' => 'Comptes créés par les administrateurs à partir des demandes d’inscription, profils, liens pour choisir le mot de passe, suspension et suppression.'],
    ],
    'featureStatusLabel' => 'État',
    'featuresDocumentTitleLabel' => 'Site web de :site : fonctionnalités',
    'featuresFileNameLabel' => 'Fonctionnalites du site CBU Sherbrooke',
    'featuresGeneratedLabel' => 'Généré le :date',
    'featuresHeadingLabel' => 'Fonctionnalités du site',
    'featuresIntroductionLabel' => 'Ce que fait le site, la date de mise en ligne de chaque fonctionnalité et si la politique de confidentialité la décrit. La liste se trouve dans config/site-features.php : ajoutez-y une fonctionnalité quand elle est prévue ou créée.',
    'liveSinceLabel' => 'En ligne depuis',
    'migrationStatusLabel' => 'État des migrations',
    'migrationsUpToDateLabel' => 'Toutes les migrations ont été lancées. Le bouton Lancer les migrations s’activera quand un nouveau fichier de migration sera mis en ligne.',
    'migrationsWaitingToRunLabel' => 'Migrations en attente :',
    'noLabel' => 'Non',
    'noMigrationsToRunLabel' => 'Aucune migration à lancer.',
    'openPrivacyPolicyLabel' => 'Ouvrir la politique de confidentialité',
    'personalDataLabel' => 'Renseignements personnels',
    'privacyCoveredLabel' => 'Décrite',
    'privacyNotLiveLabel' => 'À la mise en ligne',
    'privacyNotNeededLabel' => 'Non requise',
    'privacyPolicyDateLabel' => 'Dernière mise à jour de la politique de confidentialité : :date.',
    'privacyReviewedLabel' => 'Vérifiée, sans changement',
    'privacyUpToDateLabel' => 'La politique de confidentialité décrit toutes les fonctionnalités en ligne qui traitent des renseignements personnels.',
    'privacyUpdateHowLabel' => 'Modifiez le texte de la politique (lang/*/pages/privacy.php), puis sa date dans config/site-features.php (privacy_policy_updated). Si une fonctionnalité ne change rien à la politique, indiquez plutôt sa date privacy_reviewed.',
    'privacyUpdateNeededLabel' => 'À mettre à jour',
    'privacyUpdateNeededMessageLabel' => 'Mise à jour de la politique de confidentialité requise : :count fonctionnalité traite des renseignements personnels et a été mise en ligne après la date de la politique (:features).|Mise à jour de la politique de confidentialité requise : :count fonctionnalités traitent des renseignements personnels et ont été mises en ligne après la date de la politique (:features).',
    'resultLabel' => 'Résultat',
    'runMigrationsLabel' => 'Lancer les migrations',
    'statusListLabel' => [
        'in_progress' => 'En cours',
        'live' => 'En ligne',
        'planned' => 'Prévue',
    ],
    'yesLabel' => 'Oui',

];
