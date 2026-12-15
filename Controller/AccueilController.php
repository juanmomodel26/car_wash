<?php

class AccueilController
{
    public function index(): void
    {
        $produits    = (new ProduitModel())->getAll();
        $coffrets    = (new CoffretModel())->getAll();
        $prestations = (new PrestationModel())->getAll();

        require __DIR__ . '/../View/accueil.php';
    }
}
