<?php

namespace App\Controller;

use App\View\MiniGamesView;

class MiniGamesController extends Controller {

    public const ROUTABLE = true;

    public function request2(array $args): void {
        $view = new MiniGamesView();
        $view->show();
        exit;
    }

    public function execute(): void {
        parent::execute();

        $view = new MiniGamesView();
        $view->show();
    }
}