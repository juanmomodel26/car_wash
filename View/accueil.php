<?php
/** @var array $produits    from ProduitModel::getAll() */
/** @var array $coffrets    from CoffretModel::getAll() */
/** @var array $prestations from PrestationModel::getAll() */
?>

<html lang="fr">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/jpeg" href="img/accueil/affronte_les_arbres.jpg">
    <title>car wash</title>
    <link href="../style.css" rel="stylesheet">
</head>

<body>
    <header>
        <nav class="navbar">
            <a href="devis.php">Réaliser mon devis</a>
            <div class="dropdown">
                <button class="dropbutton">Services</button>
                <div class="dropdown-content">
                    <a href="#produits">produits</a>
                    <a href="#coffrets">Coffrets</a>
                    <a href="#prestations">prestations</a>
                </div>
            </div>
        </nav>
    </header>

    <section class="parallax_carwash">
        <div class="content">
            <h1>CAR WASH</h1>
            <p>mama la bagnole eh brille</p>
        </div>
    </section>

    <h1>NOS OFFRES</h1>

    <div class="container">
        <div class="produit">
            <div class="img">
                <h2>Nos produits</h2>
                <a href="#produits"><img src="../img/prestations/exterieur.png"></a>
                <div class="text">
                    <a href="#produits">Regardez nos offres</a>
                </div>
            </div>
        </div>

        <div class="bundle">
            <div class="img">
                <h2>Nos bundles</h2>
                <a href="#coffrets"><img src="../img/prestations/image.png"></a>
                <div class="text">
                    <a href="#coffrets">Regardez nos offres</a>
                </div>
            </div>
        </div>

        <div class="prestation">
            <div class="img">
                <h2>Nos prestations</h2>
                <a href="#prestations"><img src="../img/prestations/lavage_interieur.png"></a>
                <div class="text">
                    <a href="#prestations">Regardez nos offres</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ///////////////////////////// Produits ///////////////////////////// -->

    <h2 id="produits">Produits</h2>
    <hr>

    <div class="container">
        <?php foreach ($produits as $produit) { ?>
            <div class="carteproduit">
                <div class="img">
                    <h2><?= e($produit['nom']) ?></h2>
                    <img src="<?= e($produit['img'] ?? '../img/prestations/exterieur.png') ?>">
                </div>
                <br>
                <p><?= e($produit['categorie']) ?></p>
                <hr>
                <p><?= e($produit['caracteristiques']) ?></p>
                <hr>
                <p><?= e($produit['prix']) ?> €</p>
                <hr>
                <p><?= e($produit['description_devis']) ?></p>
                <hr>
            </div>
        <?php } ?>
    </div>

    <!-- ///////////////////////////// Coffrets ///////////////////////////// -->

    <h2 id="coffrets">Coffrets</h2>
    <hr>

    <div class="container">
        <?php foreach ($coffrets as $coffret) { ?>
            <div class="carteproduit">
                <div class="img">
                    <h2><?= e($coffret['nom']) ?></h2>
                    <img src="<?= e($coffret['img'] ?? '../img/prestations/exterieur.png') ?>">
                </div>
                <br>
                <ul>
                    <?php foreach ($coffret['composants'] as $composant) { ?>
                        <li>
                            <?= e($composant) ?>
                            <hr>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>
    </div>

    <!-- ///////////////////////////// Prestations ///////////////////////////// -->

    <h2 id="prestations">Prestations</h2>
    <hr>

    <div class="container">
        <?php foreach ($prestations as $prestation) { ?>
            <div class="carteproduit">
                <div class="img">
                    <h2><?= e($prestation['nom']) ?></h2>
                    <img src="<?= e($prestation['img'] ?? '../img/accueil/affronte_les_arbres.jpg') ?>">
                </div>
                <p><br><?= e($prestation['detail_service']) ?></p>
                <hr>
                <p><?= e($prestation['caracteristiques']) ?></p>
                <hr>
                <p><?= e($prestation['prix']) ?> €</p>
                <hr>
                <p><?= e($prestation['description_devis']) ?></p>
                <hr>
            </div>
        <?php } ?>
    </div>
</body>

</html>
