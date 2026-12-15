<html>

<head>
    <meta charset="utf-8">
    <title>car wash</title>
    <link href="../style.css" rel="stylesheet">
</head>

<body>
    <header>
        <nav class="navbar">
            <a href="../index.php">Retourner a l'accueil</a>
        </nav>
    </header>

    <form class="test" method="POST">

        <input type="text" placeholder="Nom" name="nom">
        <input type="text" placeholder="Prenom" name="prenom">
        <input type="email" placeholder="Email" name="email">
        <input type="text" placeholder="telephone" name="tel">


        <?php
        $bdd = new PDO('mysql:host=localhost;dbname=projet_lavage;charset=utf8', 'root', 'caribou');
        $stmt = $bdd->prepare("select * from produits;");

        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        ?>
        <select name="produit[]" class="selectproduit">
            <option value="" selected disabled hidden>Choisir un produit</option>
            <?php foreach ($result as $ligne) 
            { ?>
                <option value=<?= $ligne['nom'] ?>>
                    <?= $ligne['nom'] ?>
                </option><?php 
            } ?>
        </select>
        
        
        <input type="text" placeholder="marque voiture" name="watu">
        <input type="text" placeholder="imatriculation" name="imat">




    </form>
</body>

</html>