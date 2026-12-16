<?php

namespace App\View;

/**
 * LegalView.php
 *
 * Affichage de la page des mentions légales,
 * présentée comme un dossier de l'étude de Maître Delacroix
 * (style de la maquette : cartes « papier », accents violets).
 *
 * @author Manal BARTAL
 * @author Kawthar CHAIB EDDOUR
 * @author Gabriel GOUIN
 * @author Alexandre SBEGHEN
 */
class LegalView {
    /**
     * Afficher la page des mentions légales en HTML
     *
     * @return void
     */
    public function show(): void {
        TemplateView::htmlBegin(
            'Mentions Légales',
            'Consultez les mentions légales du site pour en savoir plus sur l\'éditeur du site, l\'hébergement, la propriété intellectuelle et vos droits.',
                ['reset.css', 'fonts.css', 'main.css']
        );
        TemplateView::pageHeader();

        // Contenu des mentions légales (HTML maîtrisé, non échappé).
        // Les informations inconnues sont signalées par « [À COMPLÉTER : …] ».
        $todo = static fn (string $text): string => '<strong>[À COMPLÉTER : ' . $text . ']</strong>';

        $ext = 'target="_blank" rel="noopener noreferrer"';

        $cards = [
            [
                'id' => 'editeur',
                'title' => 'Éditeur du site',
                'content' => [
                    'Le site « Le Testament d’Odile Vigenère » (CYBER Cigales, projet <em>Ateliers Cybersécurité</em>) est un escape game numérique à vocation pédagogique, destiné aux lycéennes afin de les sensibiliser à la protection de leurs données personnelles.',
                    'Il a été réalisé dans le cadre de la SAE S3.01, en deuxième année de BUT Informatique, à l’<a href="https://iut.univ-amu.fr/fr" ' . $ext . '>IUT d’Aix-Marseille</a> (<a href="https://www.univ-amu.fr/fr" ' . $ext . '>Aix-Marseille Université</a>).',
                    'Éditeur du site : BARTAL Manal, CHAIB EDDOUR Kawthar, GOUIN Gabriel, SBEGHEN Alexandre, étudiants auteurs du projet. ' . $todo('préciser si l’éditeur est l’équipe étudiante, l’IUT d’Aix-Marseille ou Aix-Marseille Université'),
                    'Adresse de l’éditeur : IUT d’Aix-Marseille, site de Gaston Berger (siège de l’IUT), 413, avenue Gaston Berger, 13625 Aix-en-Provence cedex 1. ' . $todo('confirmer cette adresse postale comme adresse de l’éditeur'),
                    'Pilotage et direction de projet : ANNI Samuel, enseignant / maître de conférences à Aix-Marseille Université.',
                ],
                'footer' => null,
            ],
            [
                'id' => 'directeur-publication',
                'title' => 'Directeur·rice de la publication',
                'content' => [
                    'Directeur·rice de la publication : ' . $todo('nom et qualité du directeur ou de la directrice de la publication'),
                ],
                'footer' => null,
            ],
            [
                'id' => 'contact',
                'title' => 'Contact',
                'content' => [
                    'Pour toute question relative au site ou à vos données personnelles, vous pouvez écrire à : <a href="mailto:ateliers-cybersecurite@alwaysdata.net">ateliers-cybersecurite@alwaysdata.net</a>.',
                    $todo('confirmer l’adresse de contact : le lien « Contact » du pied de page renvoie vers ateliers-cybersecurite@alwaysdata.net, alors que l’ancienne version de cette page renvoyait vers cybercigales@alwaysdata.net'),
                ],
                'footer' => null,
            ],
            [
                'id' => 'hebergeur',
                'title' => 'Hébergeur',
                'content' => [
                    'Le site est hébergé par la société ALWAYSDATA, SARL au capital de 200 000 €, immatriculée au RCS de Paris sous le numéro 492 893 490.',
                    'Siège social : 91 rue du Faubourg Saint-Honoré, 75008 Paris, France.',
                    'Téléphone (contact commercial) : <a href="tel:+33184162340">+33 1 84 16 23 40</a>.',
                    'Site web : <a href="https://www.alwaysdata.com/fr/" ' . $ext . '>www.alwaysdata.com</a>.',
                ],
                'footer' => null,
            ],
            [
                'id' => 'conception',
                'title' => 'Conception et réalisation du site',
                'content' => [
                    'Pilotage et direction de projet : ANNI Samuel - Enseignant / Maître de conférences à <a href="https://www.univ-amu.fr/fr" ' . $ext . '>Aix-Marseille Université</a>.',
                    'Conception graphique et UI/UX Design : BARTAL Manal, CHAIB EDDOUR Kawthar, GOUIN Gabriel, SBEGHEN Alexandre.',
                    'Développement technique et intégration : BARTAL Manal, CHAIB EDDOUR Kawthar, GOUIN Gabriel, SBEGHEN Alexandre.',
                    'Ce site a été conçu et développé par : BARTAL Manal, CHAIB EDDOUR Kawthar, GOUIN Gabriel, SBEGHEN Alexandre dans le cadre d’un projet pédagogique, en deuxième année de BUT informatique — <a href="https://iut.univ-amu.fr/fr" ' . $ext . '>IUT d’Aix-Marseille</a>.',
                ],
                'footer' => null,
            ],
            [
                'id' => 'propriete-intellectuelle',
                'title' => 'Propriété intellectuelle',
                'content' => [
                    'L’ensemble des contenus du site (textes, énigmes, éléments graphiques, illustrations, mise en page et code) est protégé par le droit d’auteur. Toute reproduction, représentation, modification ou diffusion, totale ou partielle, sans autorisation préalable des auteurs est interdite, hors exceptions prévues par le Code de la propriété intellectuelle (notamment la copie à usage privé).',
                    'Les polices de caractères utilisées sur le site sont hébergées sur le serveur du site et distribuées sous licence libre :',
                    '<ul>'
                        . '<li>Playfair Display, IBM Plex Mono, Caveat, Gasoek One, Plus Jakarta Sans et JetBrains Mono : licence SIL Open Font License, version 1.1 ;</li>'
                        . '<li>Special Elite : licence Apache, version 2.0.</li>'
                        . '</ul>',
                    'L’histoire, les personnages et les lieux de l’escape game (« Le Testament d’Odile Vigenère », l’étude de Maître Delacroix, etc.) sont des éléments de fiction. Toute ressemblance avec des personnes existantes ou ayant existé serait fortuite. Blaise de Vigenère (1523-1596) est un personnage historique, dont le nom est associé au chiffre de Vigenère.',
                    'Les marques, noms et logos de tiers éventuellement cités ou liés (Aix-Marseille Université, IUT d’Aix-Marseille, alwaysdata) appartiennent à leurs titulaires respectifs.',
                ],
                'footer' => null,
            ],
            [
                'id' => 'donnees-personnelles',
                'title' => 'Données personnelles',
                'content' => [
                    '<strong>Responsable du traitement :</strong> ' . $todo('identité du responsable du traitement (équipe étudiante, IUT d’Aix-Marseille ou Aix-Marseille Université) et, le cas échéant, coordonnées du délégué à la protection des données') . '.',
                    '<strong>Données collectées :</strong> lors de la création d’un compte, le site enregistre votre nom, votre prénom, votre adresse e-mail, la date de création du compte, ainsi que votre mot de passe, qui n’est jamais conservé en clair mais sous forme hachée. En cas de demande de réinitialisation du mot de passe, un jeton temporaire, valable 10 minutes, est enregistré et un lien vous est envoyé par e-mail.',
                    '<strong>Finalités :</strong> création et gestion de votre compte, authentification, réinitialisation du mot de passe.',
                    '<strong>Base légale :</strong> l’exécution du service que vous demandez en créant un compte (article 6.1.b du RGPD). ' . $todo('confirmer la base légale retenue'),
                    '<strong>Destinataires :</strong> les données sont accessibles aux membres de l’équipe du projet et sont hébergées par alwaysdata. Elles ne sont ni vendues ni cédées à des tiers. Le service d’envoi d’e-mails utilisé pour la réinitialisation du mot de passe : ' . $todo('indiquer le prestataire d’envoi des e-mails, s’il est distinct de l’hébergeur') . '.',
                    '<strong>Durée de conservation :</strong> ' . $todo('durée de conservation des comptes, par exemple jusqu’à leur suppression par l’utilisateur ou jusqu’à la fin de l’année universitaire') . '. Les jetons de réinitialisation expirent au bout de 10 minutes et sont supprimés après utilisation du lien.',
                    '<strong>Vos droits :</strong> conformément au RGPD et à la loi « Informatique et Libertés », vous disposez d’un droit d’accès, de rectification, d’effacement, de limitation, d’opposition et de portabilité de vos données. Pour les exercer, contactez-nous à l’adresse indiquée dans la rubrique Contact. Vous pouvez également supprimer définitivement votre compte, une fois connecté·e, depuis votre profil puis la page <a href="/delete-account">Supprimer mon compte</a>.',
                    '<strong>Réclamation :</strong> si vous estimez, après nous avoir contactés, que vos droits ne sont pas respectés, vous pouvez adresser une réclamation à la Commission nationale de l’informatique et des libertés (CNIL), <a href="https://www.cnil.fr" ' . $ext . '>www.cnil.fr</a>.',
                ],
                'footer' => null,
            ],
            [
                'id' => 'cookies',
                'title' => 'Cookies',
                'content' => [
                    'Le site utilise uniquement le cookie de session de PHP (généralement nommé <code>PHPSESSID</code>), déposé lors de votre visite. Il sert à maintenir votre connexion, à afficher les messages des formulaires et à assurer le fonctionnement du site.',
                    'Ce cookie est strictement nécessaire à la fourniture du service que vous demandez. Conformément aux recommandations de la CNIL, il est donc exempté de consentement. Il est supprimé à la fermeture du navigateur ou lors de la déconnexion.',
                    'Le site n’utilise aucun cookie de mesure d’audience, de publicité ou de réseau social, ni aucun outil de suivi.',
                ],
                'footer' => null,
            ],
            [
                'id' => 'liens-externes',
                'title' => 'Liens externes',
                'content' => [
                    'Le site peut contenir des liens vers des sites tiers, notamment ceux d’Aix-Marseille Université, de l’IUT d’Aix-Marseille et d’alwaysdata. L’équipe du projet n’exerce aucun contrôle sur ces sites et ne peut être tenue responsable de leur contenu, de leur disponibilité ni de leur politique en matière de données personnelles.',
                ],
                'footer' => null,
            ],
            [
                'id' => 'responsabilite',
                'title' => 'Responsabilité et droit applicable',
                'content' => [
                    '<em>Ateliers Cybersécurité</em> est un projet pédagogique : un escape game numérique destiné aux lycéennes afin de les sensibiliser à la protection de leurs données. Les informations mises à disposition sur le site ont une valeur indicative et pédagogique.',
                    'L’équipe du projet s’efforce d’assurer l’exactitude et la mise à jour des informations diffusées, sans pouvoir en garantir l’exhaustivité. Elle ne saurait être tenue responsable des dommages résultant de l’utilisation du site, d’une indisponibilité ou d’une erreur technique.',
                    'Le site et les présentes mentions légales sont soumis au droit français. En cas de litige, et à défaut de résolution amiable, les tribunaux français sont compétents.',
                ],
                'footer' => 'Dernière mise à jour : <time datetime="2026-12-14">14 décembre 2026</time>.',
            ],
        ];
        ?>
    <main class="home">
        <section class="welcome" aria-labelledby="legal-title">
            <div class="welcome__inner">
                <header class="welcome__heading">
                    <p class="section-index">Étude de Maître Delacroix <span aria-hidden="true">·</span> Notaire</p>
                    <h1 class="hero__title" id="legal-title">Mentions légales</h1>
                    <p>Le Testament d’Odile Vigenère <span aria-hidden="true">·</span> CYBER Cigales</p>
                </header>

                <nav class="auth-card" aria-labelledby="legal-toc-title">
                    <div class="auth-card__body">
                        <h2 class="room-note__title" id="legal-toc-title">Sommaire du dossier</h2>
                        <ol>
<?php foreach ($cards as $i => $card): ?>
                            <li class="bottom-link">
                                <a href="#<?= $card['id'] ?>"><?= sprintf('%02d', $i + 1) ?> <span aria-hidden="true">·</span> <?= $card['title'] ?></a>
                            </li>
<?php endforeach; ?>
                        </ol>
                    </div>
                </nav>

<?php foreach ($cards as $i => $card): ?>
                <section class="auth-card" id="<?= $card['id'] ?>" aria-labelledby="<?= $card['id'] ?>-title">
                    <div class="auth-card__body">
                        <p class="auth-card__folio" aria-hidden="true">MENTIONS LÉGALES · PIÈCE <?= sprintf('%02d', $i + 1) ?></p>
                        <div>
                            <h2 class="room-note__title" id="<?= $card['id'] ?>-title"><?= $card['title'] ?></h2>
                        </div>
<?php if (!empty($card['content'])): ?>
                        <div class="infos__item-content">
<?php foreach ($card['content'] as $j => $paragraph): ?>
<?php $isList = str_starts_with($paragraph, '<ul>'); ?>
                            <?= $isList ? $paragraph : '<p>' . $paragraph . '</p>' ?>
<?php if ($j !== count($card['content']) - 1): ?>
                            <hr class="infos__item-hr hr">
<?php endif; ?>
<?php endforeach; ?>
                        </div>
<?php endif; ?>
<?php if (!is_null($card['footer'])): ?>
<?php if (!empty($card['content'])): ?>
                        <hr class="infos__item-hr hr">
<?php endif; ?>
                        <p><?= $card['footer'] ?></p>
<?php endif; ?>
                    </div>
                </section>
<?php endforeach; ?>
            </div>
        </section>
    </main>
<?php
        TemplateView::pageFooter();
        TemplateView::htmlEnd();
    }
}
