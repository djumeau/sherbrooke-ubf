<?php

/*
 * Text used only on this page (resources/views/pages/privacy/index.blade.php), as __('pages/privacy.key').
 * Text shared by several pages stays in lang/fr_CA.json. Keep it true to what the site does: change the page
 * whenever the way the site handles personal information changes, and update its date (Feature 07).
 */

return [

    'descriptionLabel' => 'Comment CBU Sherbrooke traite vos renseignements personnels, conformément à la Loi 25 du Québec.',
    'lastUpdatedLabel' => 'Dernière mise à jour : le :date',
    'introductionLabel' => 'Nous nous engageons à traiter vos renseignements personnels de façon transparente et sécuritaire, conformément à la Loi 25 du Québec (Loi sur la protection des renseignements personnels dans le secteur privé). Nous recueillons le moins de renseignements possible. Le site n’affiche aucune publicité, n’utilise aucun service de mesure d’audience ni d’analyse, et ne dépose aucun témoin (cookie) autre que ceux dont il a besoin pour fonctionner. Cette politique décrit ce que le site fait réellement de vos renseignements.',

    'collectedHeadingLabel' => '1. Les renseignements que nous recueillons',
    'collectedIntroductionLabel' => 'Vous pouvez consulter toutes les pages publiques sans compte et sans nous donner de renseignements personnels. Nous recueillons des renseignements seulement dans les cas suivants :',
    'collectedItemsLabel' => [
        'Formulaire de contact : votre nom, votre adresse courriel, la catégorie choisie, votre message, si vous avez coché « Je souhaite m’inscrire », la langue de la page et la date d’envoi. Lorsque nous le traitons, nous notons aussi quand il a été ouvert, notre réponse et la date de celle-ci. Votre adresse IP sert à limiter le nombre de messages envoyés en peu de temps : elle est conservée une heure seulement et n’est pas enregistrée avec votre message.',
        'Compte : l’inscription n’est pas ouverte au public. Un administrateur crée votre compte lorsque vous en faites la demande avec le formulaire de contact (« Je souhaite m’inscrire »). Il contient votre nom, votre adresse courriel, votre profil (invité, membre, responsable ou administrateur, qui détermine ce que vous pouvez voir), la langue des courriels que nous vous envoyons, si le compte est suspendu, et votre mot de passe, sous une forme chiffrée (hachée) que personne ne peut lire. Si vous les activez, l’authentification à deux facteurs et les clés d’accès sont enregistrées sous une forme protégée.',
        'Témoins (cookies) : seulement ceux dont le site a besoin. L’un garde votre visite ouverte et protège les formulaires contre les requêtes falsifiées; il expire après 2 heures d’inactivité. Si vous cochez « Se souvenir de moi » en vous connectant, un second vous garde connecté jusqu’à ce que vous vous déconnectiez. Aucun témoin ne sert à la publicité ni aux statistiques.',
        'Préférence d’affichage : sur les pages du compte, votre choix d’affichage clair ou sombre est enregistré dans votre propre navigateur, et non sur nos serveurs.',
        'Données techniques : chaque visite ouvre une session sur notre serveur, qui enregistre votre adresse IP et le type de navigateur, et qui est supprimée lorsqu’elle expire. Notre hébergeur conserve aussi les journaux habituels du serveur (adresse IP, pages demandées, erreurs) pour assurer le bon fonctionnement et la sécurité du site.',
        'Galerie de médias : lorsque vous, ou un enfant dont vous êtes le parent, êtes reconnaissable sur une photo, une vidéo ou un document du ministère, nous notons votre nom, votre adresse courriel, la langue de notre demande et votre réponse (accordée ou refusée) avec sa date. Les photos sont enregistrées sans les données inscrites par l’appareil, comme le lieu de la prise de vue.',
    ],

    'purposesHeadingLabel' => '2. Pourquoi nous utilisons vos renseignements',
    'purposesIntroductionLabel' => 'Nous utilisons vos renseignements uniquement pour :',
    'purposesItemsLabel' => [
        'répondre par courriel aux messages que vous nous envoyez avec le formulaire de contact, dans la langue dans laquelle vous avez écrit;',
        'créer le compte que vous avez demandé, vous y connecter et envoyer les courriels dont il a besoin : un lien pour choisir votre mot de passe lors de sa création, et la réinitialisation du mot de passe. Aucun mot de passe n’est jamais envoyé par courriel;',
        'vous demander la permission avant d’utiliser publiquement une photo, une vidéo ou un document qui vous montre, et conserver votre réponse;',
        'afficher le site dans la langue que vous avez choisie;',
        'protéger le site contre le pourriel et les abus : le formulaire de contact utilise un champ caché et une limite de 5 messages par heure, sans service de vérification externe (CAPTCHA).',
    ],

    'accessHeadingLabel' => '3. Qui peut voir vos renseignements',
    'accessTextLabel' => 'Seuls les administrateurs du site peuvent voir les messages envoyés avec le formulaire de contact. Les responsables et les administrateurs peuvent voir la liste des comptes (nom, adresse courriel, profil et si le compte est suspendu); seuls les administrateurs peuvent changer un profil, suspendre un compte ou le supprimer. Vos messages ne sont jamais publiés sur le site. Les responsables et les administrateurs peuvent voir les noms, adresses courriel et réponses des personnes de la galerie de médias. Les autres comptes connectés n’y voient une photo, une vidéo ou un document que si toutes les personnes que nous y avons identifiées ont donné leur permission, et le public, seulement si cet élément est aussi choisi pour la page d’accueil.',

    'retentionHeadingLabel' => '4. Où vos renseignements sont conservés, et pendant combien de temps',
    'retentionIntroductionLabel' => 'Vos messages et votre compte sont conservés chez notre hébergeur Web, HostPapa, qui envoie aussi les courriels du site; ses serveurs peuvent se trouver à l’extérieur du Québec. Une copie de chaque message, avec votre nom et votre adresse courriel, est aussi envoyée à la boîte de réception de notre ministère, un compte Gmail fourni par Google, dont les serveurs se trouvent à l’extérieur du Québec.',
    'retentionItemsLabel' => [
        'Messages du formulaire de contact, et leur copie dans notre boîte de réception : conservés seulement le temps nécessaire pour y répondre et en assurer le suivi, puis supprimés par un administrateur. Vous pouvez nous demander de les supprimer plus tôt (voir la section 7).',
        'Compte : conservé tant qu’il est ouvert, y compris pendant une suspension. Vous pouvez le supprimer vous-même en tout temps dans les paramètres de votre compte, ou un administrateur peut le supprimer.',
        'Sessions : supprimées après 2 heures d’inactivité. L’adresse IP utilisée pour limiter les messages : une heure.',
        'Galerie de médias : votre nom, votre adresse courriel et votre réponse sont conservés tant que la photo, la vidéo ou le document est dans la galerie, comme preuve de votre permission, et sont supprimés en même temps. Vous pouvez retirer votre permission en tout temps, avec le lien de notre courriel ou en nous écrivant; cet élément n’est alors plus montré publiquement.',
    ],

    'sharingHeadingLabel' => '5. Services externes et liens',
    'sharingIntroductionLabel' => 'Nous ne vendons, ne louons ni ne communiquons vos renseignements personnels. Le site ne charge aucun script de publicité, de suivi ou de réseaux sociaux, et ses polices et icônes sont servies par notre propre serveur. Vos renseignements sont transmis uniquement aux fournisseurs dont nous avons besoin : notre hébergeur et Google (Gmail), comme décrit à la section 4.',
    'sharingItemsLabel' => [
        'Liens externes : certaines pages mènent à d’autres services, comme Instagram. Rien ne leur est transmis avant que vous suiviez le lien; ils peuvent alors recueillir des renseignements selon leurs propres politiques de confidentialité.',
    ],

    'securityHeadingLabel' => '6. Comment nous protégeons vos renseignements',
    'securityTextLabel' => 'Le site est servi par une connexion chiffrée (HTTPS). Les mots de passe sont enregistrés sous une forme chiffrée (hachée) et ne peuvent être lus par personne, pas même par nous. Vous pouvez ajouter l’authentification à deux facteurs ou une clé d’accès à votre compte. Les pages d’administration sont réservées aux administrateurs et, pour certaines, aux responsables, et chaque formulaire est protégé contre les requêtes falsifiées.',

    'rightsHeadingLabel' => '7. Vos droits selon la Loi 25',
    'rightsIntroductionLabel' => 'Vous gardez le contrôle de vos renseignements. Une fois connecté, vous pouvez corriger votre nom et votre adresse courriel, changer votre mot de passe ou supprimer votre compte dans les paramètres de votre compte. Vous pouvez aussi nous demander de :',
    'rightsItemsLabel' => [
        'vous donner accès aux renseignements que nous détenons à votre sujet, et vous en remettre une copie dans un format électronique d’usage courant;',
        'corriger les renseignements inexacts ou incomplets;',
        'supprimer votre compte ou les messages que vous nous avez envoyés;',
        'cesser d’utiliser vos renseignements, en retirant votre consentement.',
    ],

    'changesHeadingLabel' => '8. Modifications de cette politique',
    'changesTextLabel' => 'Nous mettons cette politique à jour dès que le traitement des renseignements personnels par le site change. La date en haut de la page indique la version la plus récente.',

    'officerHeadingLabel' => '9. Notre responsable de la protection des renseignements personnels',
    'officerTextLabel' => 'Pour exercer vos droits ou poser une question, écrivez à la personne responsable de la protection des renseignements personnels. Nous répondons aux demandes écrites dans un délai de 30 jours. Si notre réponse ne vous satisfait pas, vous pouvez porter plainte auprès de la Commission d’accès à l’information du Québec (cai.gouv.qc.ca).',
    'officerTitleLabel' => 'Développeur',

];
