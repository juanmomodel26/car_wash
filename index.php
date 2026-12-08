<html>

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/jpeg" href="img/accueil/affronte_les_arbres.jpg">
    <title>car wash</title>
    <link href="style.css" rel="stylesheet">

</head>

<body>
    <header>
        <nav class="navbar">
            <a href="frontend/gen_devis.php">Réaliser mon devis</a>
            <div class="dropdown">
                <button class="dropbutton">Services</button>
                <div class="dropdown-content">
                    <a href="#produits">produits</a>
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
                <a href="#produits"><img src="img/prestations/exterieur.png"></a>
                <div class="text">
                    <a href="#produits">Regardez nos offres</a>
                </div>
            </div>
        </div>

        <div class="bundle">
            <div class="img">
                <h2>Nos bundles</h2>
                <a href="#coffrets"><img src="img/prestations/image.png"></a>
                <div class="text">
                    <a href="#produits">Regardez nos offres</a>
                </div>
            </div>
        </div>

        <div class="prestation">
            <div class="img">
                <h2>Nos prestations</h2>
                <a href="#prestations"><img src="img/prestations/lavage_interieur.png"></a>
                <div class="text">
                    <a href="#produits">Regardez nos offres</a>
                </div>
            </div>
        </div>

    </div>

    <!-- ////////////////////////////////////////////////////////////////////////// tableau Produits ////////////////////////////////////////////////////////////////////////// -->

    <h2 id="produits">Produits</h2>
    <hr>

    <?php
    $bdd = new PDO('mysql:host=localhost;dbname=projet_lavage;charset=utf8', 'root', 'caribou');
    $stmt = $bdd->prepare("select * from produits;");

    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="container">
        <?php foreach ($result as $ligne) { ?>

            <div class="carteproduit">
                <div class="img">
                    <h2><?= $ligne['nom'] ?></h2>
                    <img src="<?= ($ligne['img'] ?? 'img/prestations/exterieur.png') ?>">
                </div>
                <br>
                <p><?= $ligne['categorie'] ?></p>
                <hr>
                <p><?= $ligne['caracteristiques'] ?></p>
                <hr>
                <p><?= $ligne['prix'] ?> €</p>
                <hr>
                <p><?= $ligne['description_devis'] ?></p>
                <hr>

            </div>

        <?php } ?>
    </div>



    <!-- ////////////////////////////////////////////////////////////////////////// tableau coffrets ////////////////////////////////////////////////////////////////////////// -->

    <h2 id="coffrets">Coffrets</h2>
    <hr>

    <?php
    $bdd = new PDO('mysql:host=localhost;dbname=projet_lavage;charset=utf8', 'root', 'caribou');
    $stmt = $bdd->prepare("SELECT p.nom AS coffret, c.nom AS composant, cc.coffret_id AS id_coffret FROM produits p, composition_coffret cc, composants c WHERE cc.coffret_id = p.id AND c.id = cc.composant_id ORDER BY p.id, c.id;");

    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $coffrets = [];
    foreach ($result as $ligne) {
        $id = $ligne['id_coffret'];
        $coffrets[$id]['nom'] = $ligne['coffret'];
        $coffrets[$id]['composants'][] = $ligne['composant'];
    }
    ?>

    <div class="container">
        <?php foreach ($coffrets as $coffret) { ?>
            <div class="carteproduit">
                <div class="img">
                    <h2><?= $coffret['nom'] ?></h2>
                    <img src="<?= ($ligne['img'] ?? 'img/prestations/exterieur.png') ?>">
                </div>
                <br>
                <p>
                    <?php foreach ($coffret['composants'] as $composant) { ?>
                        <li><?= $composant ?>
                            <hr>
                        </li>
                    <?php } ?>
                </p>
            </div>

        <?php } ?>
    </div>

    <!-- ////////////////////////////////////////////////////////////////////////// tableau prestations ////////////////////////////////////////////////////////////////////////// -->

    <h2 id="prestations">Prestations</h2>
    <hr>
    <?php
    $bdd = new PDO('mysql:host=localhost;dbname=projet_lavage;charset=utf8', 'root', 'caribou');
    $stmt = $bdd->prepare("select * from prestations;");

    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>


    <div class="container">
        <?php foreach ($result as $ligne) { ?>

            <div class="carteproduit">
                <div class="img">
                    <h2><?= $ligne['nom'] ?></h2>
                    <img src="<?= ($ligne['img'] ?? 'img/accueil/affronte_les_arbres.jpg') ?>">
                </div>
                <p>
                    <br><?= $ligne['detail_service'] ?>
                </p>
                <hr>
                <?= $ligne['caracteristiques'] ?></p>
                <hr>
                <?= $ligne['prix'] ?> €</p>
                <hr>
                <?= $ligne['description_devis'] ?></p>
                <hr>
                </p>
            </div>

        <?php } ?>
    </div>
</body>

</html>