<?php

namespace App\View;

/**
 * HomeView.php
 *
 * Affichage de la page d'accueil :
 * « Le Testament d'Odile Vigenère » (maquette Figma Make).
 *
 * @author Manal BARTAL
 * @author Kawthar CHAIB EDDOUR
 * @author Gabriel GOUIN
 * @author Alexandre SBEGHEN
 */
class HomeView {

    /**
     * Pièces de la maison d'Odile, dans l'ordre du plan.
     *
     * Les noms et les notes encore vides sont ceux qui ne sont
     * pas encore écrits dans la maquette.
     */
    private const ROOMS = [
            1 => [
                    'name'      => '',
                    'class'     => 'attic',
                    'challenge' => '',
                    'notion'    => '',
                    'note'      => '',
                    'reflex'    => '',
            ],
            2 => [
                    'name'      => '',
                    'class'     => 'office',
                    'challenge' => 'Les confidences du journal',
                    'notion'    => 'Données personnelles',
                    'note'      => 'Une date, un nom, une habitude… voilà déjà bien des secrets.',
                    'reflex'    => 'Ne partagez que les informations strictement nécessaires.',
            ],
            3 => [
                    'name'      => '',
                    'class'     => 'library',
                    'challenge' => 'La bibliothèque de Hash',
                    'notion'    => 'Mots de passe robustes',
                    'note'      => 'Le nom du chat est charmant, mais certainement pas un bon mot de passe.',
                    'reflex'    => 'Utilisez une phrase longue, unique et un gestionnaire de mots de passe.',
            ],
            4 => [
                    'name'      => '',
                    'class'     => 'kitchen',
                    'challenge' => 'Le courrier égaré',
                    'notion'    => 'Pièces jointes & expéditeurs',
                    'note'      => 'Les mauvaises nouvelles arrivent parfois dans de très jolies enveloppes.',
                    'reflex'    => 'Contrôlez l’expéditeur avant d’ouvrir un lien ou une pièce jointe.',
            ],
            5 => [
                    'name'      => '',
                    'class'     => 'cellar',
                    'challenge' => 'Le secret de la cave',
                    'notion'    => 'Chiffrement',
                    'note'      => 'Un message sans sa clef n’est qu’un murmure entre les pierres.',
                    'reflex'    => 'Chiffrez les données sensibles, surtout lors de leur transmission.',
            ],
    ];

    /**
     * Échappe une chaîne pour l'affichage HTML.
     *
     * @param string $text Texte à échapper.
     * @return string Texte échappé.
     */
    private static function e(string $text): string {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Affiche le disque de chiffrement de César (SVG).
     *
     * @return void
     */
    private static function caesarDisk(): void {
        $letters = str_split('ABCDEFGHIJKLMNOPQRSTUVWXYZ');
        $inner   = str_split('DEFGHIJKLMNOPQRSTUVWXYZABC'); // décalage de 3
        ?>
        <figure class="caesar">
            <p class="caesar__orbit" aria-hidden="true">DÉCALEZ DE 3</p>
            <svg class="caesar__disk" viewBox="0 0 600 600" role="img" aria-labelledby="caesar-title">
                <title id="caesar-title">Disque de chiffrement de César, décalé de 3 lettres</title>
                <defs>
                    <radialGradient id="brass" cx="35%" cy="28%">
                        <stop offset="0%" stop-color="#f4d78b" />
                        <stop offset="55%" stop-color="#c79a45" />
                        <stop offset="100%" stop-color="#6f4822" />
                    </radialGradient>
                    <radialGradient id="violet" cx="38%" cy="35%">
                        <stop offset="0%" stop-color="#9b72ef" />
                        <stop offset="65%" stop-color="#6d28d9" />
                        <stop offset="100%" stop-color="#35116e" />
                    </radialGradient>
                    <filter id="discShadow">
                        <feDropShadow dx="0" dy="18" stdDeviation="14" flood-opacity=".5" />
                    </filter>
                </defs>
                <g filter="url(#discShadow)">
                    <circle cx="300" cy="300" r="250" fill="url(#brass)" stroke="#f0cf82" stroke-width="3" />
                    <circle cx="300" cy="300" r="211" fill="#231519" stroke="#5b391e" stroke-width="3" />
                    <circle cx="300" cy="300" r="180" fill="url(#violet)" stroke="#b792f4" stroke-width="3" />
                    <circle cx="300" cy="300" r="132" fill="#20121e" stroke="#c79a45" stroke-width="2" />
                    <circle cx="300" cy="300" r="50" fill="url(#brass)" stroke="#f1d589" stroke-width="3" />
                    <circle cx="300" cy="300" r="18" fill="#382017" />
                </g>
                <?php foreach ([$letters, $inner] as $ring => $alphabet):
                    $radius = ($ring === 0) ? 230 : 156;
                    $class  = ($ring === 0) ? 'caesar__outer-letter' : 'caesar__inner-letter';
                    foreach ($alphabet as $i => $letter):
                        $angle = $i * 360 / 26 - 90;
                        $rad   = deg2rad($angle);
                        $x     = round(300 + cos($rad) * $radius, 2);
                        $y     = round(300 + sin($rad) * $radius, 2); ?>
                        <text x="<?= $x ?>" y="<?= $y ?>" text-anchor="middle" dominant-baseline="middle"
                              transform="rotate(<?= $angle + 90 ?> <?= $x ?> <?= $y ?>)"
                              class="<?= $class ?>"><?= $letter ?></text>
                    <?php endforeach;
                endforeach; ?>
                <path d="M300 24l-11 24h22z" fill="#ffedb3" />
            </svg>
            <figcaption class="caesar__caption">Chiffre de César · III</figcaption>
        </figure>
        <?php
    }

    /**
     * Nom d'une pièce (chaîne vide tant qu'il n'est pas encore écrit).
     *
     * @param int $id Numéro de la pièce (1 à 5).
     * @return string Nom de la pièce.
     */
    private static function roomName(int $id): string {
        return self::ROOMS[$id]['name'];
    }

    /**
     * Affiche le bouton d'une pièce du plan de la maison.
     *
     * @param int $id Numéro de la pièce (1 à 5).
     * @param bool $active La pièce est-elle sélectionnée ?
     * @return void
     */
    private static function roomButton(int $id, bool $active): void {
        $room = self::ROOMS[$id];
        $name = self::roomName($id); ?>
        <button type="button"
                class="house__room house__room--<?= self::e($room['class']) ?><?= $active ? ' house__room--active' : '' ?>"
                data-room="<?= $id ?>"
                aria-pressed="<?= $active ? 'true' : 'false' ?>"
                aria-controls="room-note">
            <span class="house__room-number" aria-hidden="true"><?= $id ?></span>
            <span class="house__room-object" aria-hidden="true"></span>
            <span class="house__room-copy">
<?php if ($id !== 5): ?>
    <small>Épreuve <?= $id ?></small>
<?php endif; ?>
                                <strong><?= self::e($name) ?></strong>
                            </span>
            <span class="house__explore" aria-hidden="true">Explorer →</span>
            <span class="sr-only">Pièce <?= $id ?><?= $name !== '' ? ' : ' . self::e($name) : '' ?></span>
        </button>
        <?php
    }


    /**
     * Affiche la section « Dossier » : lettre d'Odile et disque de César.
     *
     * @return void
     */
    private static function dossier(): void {
        ?>
            <!-- ---------- Dossier : lettre d'Odile et disque de César ---------- -->
            <section class="dossier" id="dossier" aria-labelledby="dossier-title">
                <div class="dossier__inner">
                    <article class="letter">
                        <span class="letter__pin" aria-hidden="true">✦</span>
                        <p class="letter__eyebrow">
                            Dossier n° 1937-OV <span aria-hidden="true">·</span> Confidentiel
                        </p>
                        <div class="letter__rule" aria-hidden="true"></div>
                        <h1 class="letter__title" id="dossier-title">
                            Le Testament<br>
                            d’Odile Vigenère
                        </h1>
                        <p class="letter__intro">
                            Odile Vigenère a laissé derrière elle une maison pleine de secrets. Pour recevoir son
                            héritage, vous devrez déjouer les pièges de Gaston, son majordome numérique… désormais
                            compromis.
                        </p>
                        <blockquote class="letter__quote">
                            <p>« Prouvez que vous méritez<br>
                                de garder un secret. »</p>
                        </blockquote>
                        <div class="letter__actions">
                            <p class="timer">
                                <span class="timer__dot" aria-hidden="true"></span>
                                <span class="timer__value">60:00</span>
                                <small class="timer__label">Temps restant</small>
                            </p>
                            <a class="seal-button" href="#maison">
                                <span>Briser le sceau</span>
                                <b aria-hidden="true">→</b>
                            </a>
                        </div>
                        <div class="wax-seal" aria-hidden="true">
                            <span>OV</span>
                        </div>
                    </article>
                    <?php self::caesarDisk(); ?>
                </div>
                <p class="dossier__hint" aria-hidden="true">
                    Faites défiler le dossier <span>↓</span>
                </p>
            </section>
        <?php
    }

    /**
     * Affiche la section « Chapitre I » : indices, phrase secrète,
     * plan de la maison et note de la pièce active.
     *
     * @param int $activeId Pièce affichée au chargement.
     * @param int[] $visited Pièces déjà visitées.
     * @return void
     */
    private static function welcome(int $activeId, array $visited): void {
        ?>
            <!-- ---------- Chapitre I : indices, phrase secrète et plan de la maison ---------- -->
            <section class="welcome" id="maison" aria-labelledby="welcome-title">
                <div class="welcome__inner">
                    <div class="welcome__heading">
                        <span class="section-index">Chapitre I</span>
                        <h2 id="welcome-title">Bienvenue, héritière.</h2>
                        <p>Vous n’êtes pas seule dans la maison. Mais choisissez bien qui écouter.</p>
                    </div>

                    <div class="clues">
                        <article class="clues__card clues__card--odile">
                            <span class="clues__tag clues__tag--violet">Sceau violet</span>
                            <span class="clues__script" aria-hidden="true">O.</span>
                            <p class="clues__kicker">Les indices d’Odile</p>
                            <h3 class="clues__title">
                                Une aide honnête,<br>
                                mais qu’il faut mériter.
                            </h3>
                            <p class="clues__text">
                                Chaque indice d’Odile vous rapproche de la vérité sans jamais vous donner la
                                réponse.
                            </p>
                            <span class="clues__hand-note">Fiez-vous au sceau !</span>
                        </article>
                        <article class="clues__card clues__card--gaston">
                            <span class="clues__scanlines" aria-hidden="true"></span>
                            <span class="clues__tag clues__tag--red">Aucun sceau</span>
                            <p class="clues__status">
                                <span aria-hidden="true">●</span> GASTON_SYS // EN LIGNE
                            </p>
                            <h3 class="clues__title clues__title--terminal">
                                &gt; Les coups de pouce<br>
                                &nbsp; de Gaston_
                            </h3>
                            <p class="clues__text">
                                « Je suis là pour vous aider. Faites-moi confiance. Je connais tous les secrets de
                                cette maison. »
                            </p>
                            <p class="clues__warning">! Source compromise</p>
                        </article>
                    </div>

                    <?php
                    self::phrase($visited);
                    self::house($activeId);
                    self::roomNote($activeId);
                    ?>

                    <!-- Données des pièces lues par /assets/scripts/home.js -->
                    <script type="application/json" id="rooms-data"><?= json_encode(self::ROOMS, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
                </div>
            </section>
        <?php
    }

    /**
     * Affiche la phrase d'Odile et ses fragments.
     *
     * @param int[] $visited Pièces déjà visitées.
     * @return void
     */
    private static function phrase(array $visited): void {
        $found = count($visited);
        ?>
                    <div class="phrase">
                        <div class="phrase__heading">
                            <span class="section-index">Le secret final</span>
                            <h2>La Phrase d’Odile</h2>
                        </div>
                        <p class="phrase__text">Chaque pièce révèle un fragment. Rassemblez-les tous.</p>
                        <ol class="phrase__plates" id="phrase-plates"
                            aria-label="<?= $found ?> fragment<?= $found > 1 ? 's' : '' ?> trouvé<?= $found > 1 ? 's' : '' ?> sur 5">
                            <?php foreach (array_keys(self::ROOMS) as $id): $isFound = in_array($id, $visited, true); ?>
                                <li class="phrase__plate<?= $isFound ? ' phrase__plate--found' : '' ?>" data-fragment="<?= $id ?>">
                                    <span aria-hidden="true"><?= $isFound ? $id : '·····' ?></span>
                                    <span class="sr-only">Fragment <?= $id ?><?= $isFound ? ' trouvé' : ' à trouver' ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
        <?php
    }

    /**
     * Affiche le plan de la maison.
     *
     * @param int $activeId Pièce sélectionnée.
     * @return void
     */
    private static function house(int $activeId): void {
        ?>
                    <div class="house-frame">
                        <p class="house-frame__label" id="house-label">Plan de la propriété · Cliquez sur une pièce</p>
                        <div class="house" role="group" aria-labelledby="house-label">
                            <div class="house__roof">
                                <?php self::roomButton(1, $activeId === 1); ?>
                            </div>
                            <?php foreach ([2, 3, 4] as $id) self::roomButton($id, $activeId === $id); ?>
                            <aside class="house__landing">
                                <div class="cat" aria-hidden="true">
                                    <i></i>
                                    <b>•</b>
                                    <b>•</b>
                                </div>
                                <p>
                                    <strong>Hash,</strong> le chat d’Odile,<br>
                                    vous regarde depuis le palier.
                                </p>
                            </aside>
                            <?php self::roomButton(5, $activeId === 5); ?>
                        </div>
                    </div>
        <?php
    }

    /**
     * Affiche la note retrouvée dans la pièce active.
     *
     * @param int $activeId Pièce sélectionnée.
     * @return void
     */
    private static function roomNote(int $activeId): void {
        $active = self::ROOMS[$activeId];
        ?>
                    <article class="room-note" id="room-note" aria-live="polite">
                        <p class="room-note__number" id="note-number">0<?= $activeId ?></p>
                        <div class="room-note__main">
                            <span class="section-index">Note retrouvée dans la pièce</span>
                            <h3 class="room-note__title" id="note-title"><?= self::e($active['challenge']) ?></h3>
                            <p class="room-note__notion" id="note-notion"<?= $active['notion'] === '' ? ' hidden' : '' ?>>
                                Notion : <strong id="note-notion-value"><?= self::e($active['notion']) ?></strong>
                            </p>
                        </div>
                        <blockquote class="room-note__quote">
                            <p id="note-quote"><?= $active['note'] !== '' ? '« ' . self::e($active['note']) . ' »' : '' ?></p>
                        </blockquote>
                        <div class="room-note__reflex">
                            <small>Le réflexe à retenir</small>
                            <p id="note-reflex"><?= self::e($active['reflex']) ?></p>
                        </div>
                    </article>
        <?php
    }

    /**
     * Affiche la section « Registre des héritiers ».
     *
     * @param bool $loggedIn Un utilisateur est-il connecté ?
     * @param string $firstName Prénom de l'utilisateur connecté.
     * @return void
     */
    private static function registry(bool $loggedIn, string $firstName): void {
        ?>
            <!-- ---------- Registre des héritiers : connexion / inscription ---------- -->
            <section class="registry" id="registre" aria-labelledby="registry-title">
                <div class="registry__intro">
                    <span class="section-index">Accès réservé</span>
                    <h2 id="registry-title">Registre des héritiers</h2>
                    <?php if ($loggedIn): ?>
                        <p>Votre progression dans la maison est sauvegardée.</p>
                    <?php else: ?>
                        <p>Identifiez-vous pour sauvegarder votre progression dans la maison.</p>
                    <?php endif; ?>
                    <p class="registry__ornament" aria-hidden="true">◇─────── ⚿ ───────◇</p>
                </div>

                <?php
                if ($loggedIn) {
                    self::loggedCard($firstName);
                } else {
                    self::authCard();
                }
                ?>
            </section>
        <?php
    }

    /**
     * Affiche la carte de l'utilisateur connecté.
     *
     * @param string $firstName Prénom de l'utilisateur.
     * @return void
     */
    private static function loggedCard(string $firstName): void {
        ?>
                    <div class="auth-card auth-card--logged">
                        <div class="auth-card__body">
                            <p class="auth-card__folio">REGISTRE · FOLIO 27</p>
                            <p class="auth-card__hello">
                                Bonjour<?= $firstName !== '' ? ' ' . self::e($firstName) : '' ?>, votre dossier est ouvert.
                            </p>
                            <a class="auth-card__submit" href="/profile">Voir mon dossier <span aria-hidden="true">→</span></a>
                            <a class="auth-card__submit auth-card__submit--secondary" href="#maison">Explorer la maison <span aria-hidden="true">→</span></a>
                        </div>
                    </div>
        <?php
    }

    /**
     * Affiche les formulaires de connexion et d'inscription.
     *
     * @return void
     */
    private static function authCard(): void {
        ?>
                    <div class="auth-card">
                        <div class="auth-card__tabs" role="tablist" aria-label="Connexion ou inscription">
                            <button type="button" class="auth-card__tab auth-card__tab--selected" id="tab-login"
                                    role="tab" aria-selected="true" aria-controls="panel-login" data-mode="login">
                                Ouvrir mon dossier
                            </button>
                            <button type="button" class="auth-card__tab" id="tab-register"
                                    role="tab" aria-selected="false" aria-controls="panel-register" data-mode="register" tabindex="-1">
                                Inscrire mon nom
                            </button>
                        </div>

                        <!-- Connexion : mêmes champs que LoginView (mail, password) -->
                        <form class="auth-card__body" id="panel-login" role="tabpanel" aria-labelledby="tab-login"
                              action="/login" method="POST">
                            <p class="auth-card__folio">REGISTRE · FOLIO 27</p>
                            <label class="auth-card__field">
                                <span>Adresse mail</span>
                                <input type="email" name="mail" placeholder="heritiere@exemple.fr" autocomplete="email" required>
                            </label>
                            <label class="auth-card__field">
                                <span>Mot de passe</span>
                                <input type="password" name="password" placeholder="Votre phrase secrète" autocomplete="current-password" required>
                            </label>
                            <p class="auth-card__forgot"><a href="/forgot-password">Mot de passe oublié ?</a></p>
                            <button class="auth-card__submit" type="submit">
                                Se connecter <span aria-hidden="true">→</span>
                            </button>
                            <p class="auth-card__privacy">
                                Vos secrets restent les vôtres. Nous ne stockons jamais votre mot de passe en clair.
                            </p>
                        </form>

                        <!-- Inscription : mêmes champs que RegisterView (prenom, nom, mail, password) -->
                        <form class="auth-card__body" id="panel-register" role="tabpanel" aria-labelledby="tab-register"
                              action="/register" method="POST" hidden>
                            <p class="auth-card__folio">REGISTRE · FOLIO 28</p>
                            <div class="auth-card__row">
                                <label class="auth-card__field">
                                    <span>Prénom</span>
                                    <input type="text" name="prenom" placeholder="Votre prénom" autocomplete="given-name" required>
                                </label>
                                <label class="auth-card__field">
                                    <span>Nom</span>
                                    <input type="text" name="nom" placeholder="Votre nom" autocomplete="family-name" required>
                                </label>
                            </div>
                            <label class="auth-card__field">
                                <span>Adresse mail</span>
                                <input type="email" name="mail" placeholder="heritiere@exemple.fr" autocomplete="email" required>
                            </label>
                            <label class="auth-card__field">
                                <span>Mot de passe</span>
                                <input type="password" name="password" id="register-password" placeholder="Votre phrase secrète"
                                       autocomplete="new-password" minlength="12" required aria-describedby="strength-status">
                            </label>

                            <div class="strength">
                                <div class="strength__label">
                                    <span>Robustesse</span>
                                    <span id="strength-status">Non évaluée</span>
                                </div>
                                <div class="strength__bars" aria-hidden="true">
                                    <?php for ($level = 1; $level <= 4; ++$level): ?>
                                        <i class="strength__bar"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>

                            <div class="gaston-tip">
                                <b>GASTON :</b>
                                <span>
                            « Choisissez-en un facile à retenir. Si vous voulez, je le note pour vous ! »
                        </span>
                                <em>CONSEIL SUSPECT</em>
                            </div>
                            <button class="auth-card__submit" type="submit">
                                Inscrire mon nom <span aria-hidden="true">→</span>
                            </button>
                            <p class="auth-card__privacy">
                                Vos secrets restent les vôtres. Nous ne stockons jamais votre mot de passe en clair.
                            </p>
                        </form>
                        <noscript>
                            <p class="auth-card__noscript">
                                <a href="/login">Page de connexion</a> · <a href="/register">Page d’inscription</a>
                            </p>
                        </noscript>
                    </div>
        <?php
    }

    /**
     * Afficher la page d'accueil en HTML.
     *
     * @return void
     */
    public function show(): void {
        $loggedIn = isset($_SESSION['user_id']);
        $firstName = $loggedIn ? (string) ($_SESSION['user']['first_name'] ?? '') : '';

        // Pièce affichée au chargement, et fragments déjà trouvés
        $activeId = 1;
        $visited = [1];

        TemplateView::htmlBegin(
                'Le Testament d’Odile Vigenère — CYBER Cigales',
                'Escape game numérique sur la cybersécurité et la cryptographie : explorez la maison d’Odile Vigenère, déjouez les pièges de Gaston et retrouvez la phrase secrète.',
                ['reset.css', 'fonts.css', 'main.css']
        );
        TemplateView::pageHeader(); ?>
        <main class="home">
            <?php
            self::dossier();
            self::welcome($activeId, $visited);
            self::registry($loggedIn, $firstName);
            ?>
        </main>
        <script src="/assets/scripts/home.js" defer></script>
        <?php
        TemplateView::pageFooter();
        TemplateView::htmlEnd();
    }
}
