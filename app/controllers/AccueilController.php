<?php
namespace app\controllers;

class AccueilController extends Controller
{
    public function index(): void
    {
        $this->afficher('accueil', 'Accueil');
    }
}
