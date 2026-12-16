<?php

namespace App\View;

/**
 * MiniGamesView.php
 *
 * Affichage d'un mini-jeu.
 *
 * @author Manal BARTAL
 */
class MiniGamesView {

    public function show(): void {

        // /minigames?jeu=2 affiche le mini-jeu 2
        $jeu = (int) ($_GET['jeu'] ?? 0);

        TemplateView::htmlBegin(
            title: 'Mini-jeux',
            description: 'Les mini-jeux de l’escape game.',
            cssNames: ['reset.css', 'fonts.css', 'main.css']
        );

        TemplateView::pageHeader(); ?>

        <main class="profil">
            <div class="container">

                <?php if ($jeu >= 1 && $jeu <= 5): ?>
                    <h1>Mini-jeu <?= $jeu ?></h1>
                    <p>Le contenu du mini-jeu <?= $jeu ?> sera ajouté ici.</p>
                <?php else: ?>
                    <h1>Aucun mini-jeu choisi</h1>
                    <p>Choisissez une pièce sur le plan de la maison.</p>
                <?php endif; ?>

                <a class="btn" style="display: inline-block; margin-top: 1.5rem;" href="/#maison">
                    Retour à la maison
                </a>

            </div>
        </main>

        <?php
        TemplateView::pageFooter();
        TemplateView::htmlEnd();
    }
}