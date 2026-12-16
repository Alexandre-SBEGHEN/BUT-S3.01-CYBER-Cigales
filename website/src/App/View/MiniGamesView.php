<?php

namespace App\View;

/**
 * MiniGamesView.php
 *
 * Affichage de la page des mini jeux.
 *
 * @author Manal BARTAL
 */
class MiniGamesView {

    public function show(): void {

        TemplateView::htmlBegin(
            title: 'MiniGames',
            description: 'MiniGames',
            cssNames: ['reset.css', 'fonts.css', 'main.css']
        );

        TemplateView::pageHeader(); ?>

        <main class="minigames">

            <section class="minigames__hero">
                <h1>Mini jeux</h1>
                <p>
                    Découvrez nos mini-jeux et testez vos connaissances
                    à travers différentes épreuves.
                </p>
            </section>

            <section class="minigames__list" id="listeJeux">

                <h2>Nos mini-jeux</h2>

                <ul>
                    <?php
                    $games = [
                        ['name' => 'Mini-jeu 1', 'desc' => 'Bientôt disponible...'],
                        ['name' => 'Mini-jeu 2', 'desc' => 'Bientôt disponible...'],
                        ['name' => 'Mini-jeu 3', 'desc' => 'Bientôt disponible...'],
                        ['name' => 'Mini-jeu 4', 'desc' => 'Bientôt disponible...']
                    ];

                    foreach ($games as $i => $game): ?>

                        <li class="minigames__item">
                            <h3><?= $game['name'] ?></h3>
                            <p><?= $game['desc'] ?></p>

                            <?php if ($i === 1): ?>
                                <button type="button" class="button" onclick="afficherJeu2()">
                                    Jouer
                                </button>
                            <?php endif; ?>
                        </li>

                    <?php endforeach; ?>
                </ul>

            </section>

            <section class="minigames__list" id="jeu2" style="display: none;">

                <h2>Mini-jeu 2</h2>

                <div class="minigames__item">
                    <p>Bienvenue dans la deuxième épreuve !</p>

                    <p>Le contenu du deuxième mini-jeu sera ajouté ici.</p>

                    <button type="button" class="button" onclick="retourJeux()">
                        Retour aux mini-jeux
                    </button>
                </div>

            </section>

        </main>

        <script>
            function afficherJeu2() {
                document.getElementById('listeJeux').style.display = 'none';
                document.getElementById('jeu2').style.display = '';
            }

            function retourJeux() {
                document.getElementById('listeJeux').style.display = '';
                document.getElementById('jeu2').style.display = 'none';
            }
        </script>

        <?php
        TemplateView::pageFooter();
        TemplateView::htmlEnd();
    }
}
