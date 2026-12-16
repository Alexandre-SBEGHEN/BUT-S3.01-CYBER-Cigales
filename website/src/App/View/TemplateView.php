<?php

namespace App\View;

/**
 * TemplateView.php
 *
 * Template pour les pages du site web.
 *
 * Inclue notamment le header avec le menu de navigation,
 * ainsi que le footer avec les mentions légales et les autres
 * informations obligatoires.
 *
 * Header et footer repris de la maquette Figma Make
 * (« Étude de Maître Delacroix · Notaire »).
 *
 * @author Manal BARTAL
 * @author Kawthar CHAIB EDDOUR
 * @author Gabriel GOUIN
 * @author Alexandre SBEGHEN
 */
class TemplateView {

    /**
     * Adresse de contact affichée dans le pied de page.
     */
    private const CONTACT_MAIL = 'mailto:ateliers-cybersecurite@alwaysdata.net';

    /**
     * Chemin de la page courante, sans paramètres ni slash final.
     *
     * Exemples : '/', '/login', '/legal'.
     *
     * @return string Chemin courant.
     */
    private static function currentPath(): string {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $path = is_string($path) ? $path : '/';
        return rtrim($path, '/') ?: '/';
    }

    /**
     * Indique si un lien correspond à la page courante.
     *
     * @param string $href Lien à tester.
     * @param array $aliases Autres chemins considérés comme la même page.
     * @return bool true si le lien est la page courante.
     */
    private static function isCurrent(string $href, array $aliases = []): bool {
        return in_array(self::currentPath(), array_merge([$href], $aliases), true);
    }

    /**
     * Attribut aria-current="page" si le lien est la page courante.
     *
     * @param string $href Lien à tester.
     * @param array $aliases Autres chemins considérés comme la même page.
     * @return string Attribut HTML, ou chaîne vide.
     */
    private static function ariaCurrent(string $href, array $aliases = []): string {
        return self::isCurrent($href, $aliases) ? ' aria-current="page"' : '';
    }

    /**
     * Indique si un utilisateur est connecté.
     *
     * @return bool true si la session contient un utilisateur.
     */
    private static function isLoggedIn(): bool {
        return isset($_SESSION['user_id']);
    }

    /**
     * Ouverture d'une page HTML
     *
     * L'insertion s'arrête après la balise <code>body</code>,
     * suivie du lien d'évitement vers le contenu principal.
     *
     * Les feuilles reset.css, fonts.css et main.css sont toujours
     * chargées (même si la vue ne les liste pas), puis les autres
     * feuilles demandées par la vue.
     *
     * @param string $title Titre de la page.
     * @param string $description Meta description de la page.
     * @param array $cssNames Facultatif, lien vers les styles CSS.
     * @return void
     */
    public static function htmlBegin(string $title, string $description, array $cssNames=[]): void {
        // Feuilles communes à toutes les pages, dans cet ordre
        $styles = ['reset.css', 'fonts.css', 'main.css'];
        // Anciennes feuilles qui n'existent pas (header.css, footer.css…) :
        // le header et le footer sont désormais dans main.css
        $obsolete = ['header.css', 'footer.css', 'fonts-home.css'];
        foreach ($cssNames as $name) {
            if (!in_array($name, $styles, true) && !in_array($name, $obsolete, true))
                $styles[] = $name;
        }
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
            <meta name="description" content="<?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?>">
            <link rel="icon" type="image/x-icon" href="/favicon.ico">
            <?php foreach ($styles as $name): ?>
                <link rel="stylesheet" href="/assets/styles/<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
            <?php endforeach; ?>
        </head>
        <body>
        <a class="skip-link" href="#contenu">Aller au contenu principal</a>
        <?php
    }

    /**
     * Fermeture d'une page HTML.
     *
     * Insère le script commun (menu burger) puis les balises
     * de fermeture de <code>body</code> et <code>html</code>.
     *
     * @return void
     * @see htmlBegin()
     */
    public static function htmlEnd(): void { ?>
        <script src="/assets/scripts/template.js" defer></script>
        </body>
        </html>
        <?php
    }

    /**
     * Insère un header dans la page.
     *
     * Contient l'en-tête de la page avec notamment
     * le menu de navigation, le logo, etc.
     *
     * @return void
     */
    public static function pageHeader(): void {
        $loggedIn = self::isLoggedIn();
        $accountHref = $loggedIn ? '/profile' : '/login';
        $accountLabel = $loggedIn ? 'Mon dossier' : 'Connexion';
        ?>
        <header class="topbar">
            <nav class="navbar" aria-label="Navigation principale">
                <a class="navbar__brand" href="/">
                    <span class="navbar__brand-mark" aria-hidden="true">MD</span>
                    <span class="navbar__brand-name">
                    Étude de Maître Delacroix <i aria-hidden="true">·</i> Notaire
                </span>
                </a>

                <button class="navbar__toggle" type="button"
                        aria-expanded="false" aria-controls="navbar-menu">
                    <span class="navbar__toggle-bar" aria-hidden="true"></span>
                    <span class="navbar__toggle-bar" aria-hidden="true"></span>
                    <span class="navbar__toggle-bar" aria-hidden="true"></span>
                    <span class="sr-only">Menu</span>
                </button>

                <ul class="navbar__list" id="navbar-menu">
                    <li class="navbar__item">
                        <a class="navbar__item-link<?= self::isCurrent('/') ? ' navbar__item-link--current' : '' ?>"
                           href="/"<?= self::ariaCurrent('/') ?>>Accueil</a>
                    </li>
                    <?php if (!$loggedIn): ?>
                        <li class="navbar__item">
                            <a class="navbar__item-link<?= self::isCurrent('/register') ? ' navbar__item-link--current' : '' ?>"
                               href="/register"<?= self::ariaCurrent('/register') ?>>Inscription</a>
                        </li>
                    <?php endif; ?>
                    <li class="navbar__item">
                        <a class="navbar__item-link<?= self::isCurrent($accountHref, $loggedIn ? [] : ['/forgot-password', '/reset-password']) ? ' navbar__item-link--current' : '' ?>"
                           href="<?= $accountHref ?>"<?= self::ariaCurrent($accountHref, $loggedIn ? [] : ['/forgot-password', '/reset-password']) ?>><?= $accountLabel ?></a>
                    </li>
                    <?php if ($loggedIn): ?>
                        <li class="navbar__item">
                            <a class="navbar__item-link" href="/logout">Déconnexion</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>
        <span id="contenu" tabindex="-1"></span>
        <?php
    }

    /**
     * Insère un footer dans la page.
     *
     * Contient le bas de page avec notamment
     * les mentions légales.
     *
     * @return void
     */
    public static function pageFooter(): void {
        $loggedIn = self::isLoggedIn();
        $accountHref = $loggedIn ? '/profile' : '/login';
        ?>
        <footer class="bottom">
            <a class="bottom__stamp" href="/legal"<?= self::ariaCurrent('/legal') ?>>
                Mentions<br>
                légales
            </a>

            <blockquote class="bottom__quote">
                <p>« Personne de sérieux ne vous demandera<br>
                    jamais votre mot de passe. »</p>
            </blockquote>

            <div class="bottom__right">
                <nav class="bottom__nav" aria-label="Liens de pied de page">
                    <ul class="bottom__list">
                        <li class="bottom__item">
                            <a class="bottom__link bottom__text<?= self::isCurrent('/') ? ' bottom__link--current' : '' ?>"
                               href="/"<?= self::ariaCurrent('/') ?>>Accueil</a>
                        </li>
                        <li class="bottom__item">
                            <a class="bottom__link bottom__text<?= self::isCurrent($accountHref) ? ' bottom__link--current' : '' ?>"
                               href="<?= $accountHref ?>"<?= self::ariaCurrent($accountHref) ?>><?= $loggedIn ? 'Mon dossier' : 'Connexion' ?></a>
                        </li>
                        <li class="bottom__item">
                            <a class="bottom__link bottom__text<?= self::isCurrent('/legal') ? ' bottom__link--current' : '' ?>"
                               href="/legal"<?= self::ariaCurrent('/legal') ?>>Mentions légales</a>
                        </li>
                        <li class="bottom__item">
                            <a class="bottom__link bottom__text" href="<?= self::CONTACT_MAIL ?>">Contact</a>
                        </li>
                    </ul>
                </nav>
                <p class="bottom__text bottom__text--tiny">©2026 CYBER Cigales · Le Testament d’Odile Vigenère</p>
            </div>
        </footer>
        <?php
    }
}
