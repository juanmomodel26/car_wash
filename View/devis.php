<?php

declare(strict_types=1);

require_once __DIR__ . '/../Config/Database.php';

/** Échappe pour le HTML (texte et attributs). */
function e(?string $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** 69.0 -> "69,00 €" */
function euro($v): string
{
    return number_format((float) $v, 2, ',', "\u{202F}") . "\u{00A0}€";
}

$erreur      = null;
$prestations = [];
$produits    = [];

try {
    $pdo = Database::getConnection();

    // Prestations + nom du prérequis éventuel (lavage extérieur pour céramique / lustrage)
    $prestations = $pdo->query('SELECT p.*, pr.nom AS prerequis_nom FROM prestations p LEFT JOIN prestations pr ON pr.id = p.prerequis_id ORDER BY p.id')->fetchAll();

    // Produits + contenu des coffrets (MySQL : GROUP_CONCAT ... SEPARATOR)
    $produits = $pdo->query("SELECT p.*,GROUP_CONCAT(c.nom ORDER BY c.id SEPARATOR ' ; ') AS contenu FROM produits p LEFT JOIN composition_coffret cc ON cc.coffret_id = p.id LEFT JOIN composants c ON c.id = cc.composant_id GROUP BY p.id ORDER BY p.categorie, p.id")->fetchAll();
} catch (PDOException $ex) {
    $erreur = 'Impossible de charger le catalogue. Vérifiez la connexion à la base de données.';
    // error_log($ex->getMessage());
}

// Regroupement des produits par catégorie pour les <optgroup>
$parCategorie = [];
foreach ($produits as $p) {
    $parCategorie[$p['categorie']][] = $p;
}

$numeroDevis = 'DV-' . date('Ymd-His');
$dateDevis   = date('d/m/Y');
?>

<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouveau devis</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../devis.css">
</head>

<body>

    <header>
        <nav class="navbar">
            <a href="../index.php">Retourner a l'accueil</a>
        </nav>
    </header>

    <header class="entete">
        <h1>Nouveau devis</h1>
        <p>Choisissez les prestations et les produits : le devis se met à jour à droite.</p>
    </header>

    <?php if ($erreur): ?>
        <p class="erreur" role="alert"><?= e($erreur) ?></p>
    <?php endif; ?>

    <main class="page">

        <!-- ============ FORMULAIRE ============ -->
        <div class="formulaire">

            <section class="bloc">
                <h2>Client</h2>
                <div class="champs">
                    <label class="champ">
                        <span>Nom du client</span>
                        <input type="text" id="client" autocomplete="name">
                    </label>
                    <label class="champ">
                        <span>Véhicule</span>
                        <input type="text" id="vehicule" placeholder="Modèle ou immatriculation">
                    </label>
                </div>
            </section>

            <section class="bloc">
                <h2>Prestations</h2>
                <div class="prestations" id="prestations">
                    <?php foreach ($prestations as $p): ?>
                        <label class="prestation">
                            <input type="checkbox"
                                value="<?= (int) $p['id'] ?>"
                                data-nom="<?= e($p['nom']) ?>"
                                data-prix="<?= number_format((float) $p['prix'], 2, '.', '') ?>"
                                data-duree="<?= (int) $p['duree_heures'] ?>"
                                data-desc="<?= e($p['description_devis']) ?>"
                                data-prerequis="<?= (int) $p['prerequis_id'] ?>"
                                data-prerequis-nom="<?= e($p['prerequis_nom']) ?>">
                            <span class="prestation__corps">
                                <span class="prestation__tete">
                                    <span class="prestation__nom"><?= e($p['nom']) ?></span>
                                    <span class="prestation__prix"><?= euro($p['prix']) ?></span>
                                </span>
                                <span class="prestation__texte"><?= e($p['caracteristiques']) ?></span>
                                <?php if ($p['detail_service']): ?>
                                    <span class="prestation__detail"><?= e($p['detail_service']) ?></span>
                                <?php endif; ?>
                                <span class="prestation__note" hidden></span>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="bloc">
                <h2>Produits</h2>
                <div class="ajout-produit">
                    <label class="champ champ--large">
                        <span>Produit</span>
                        <select id="produit-select">
                            <option value="">Choisir un produit…</option>
                            <?php foreach ($parCategorie as $categorie => $liste): ?>
                                <optgroup label="<?= e($categorie) ?>">
                                    <?php foreach ($liste as $p): ?>
                                        <option value="<?= (int) $p['id'] ?>"
                                            data-nom="<?= e($p['nom']) ?>"
                                            data-prix="<?= number_format((float) $p['prix'], 2, '.', '') ?>"
                                            data-desc="<?= e($p['description_devis']) ?>"
                                            data-caract="<?= e($p['caracteristiques']) ?>"
                                            data-contenu="<?= e($p['contenu']) ?>">
                                            <?= e($p['nom']) ?> — <?= euro($p['prix']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="champ champ--qte">
                        <span>Quantité</span>
                        <input type="number" id="produit-qty" value="1" min="1" max="99" inputmode="numeric">
                    </label>
                    <button type="button" id="produit-ajouter" class="btn btn--principal" disabled>Ajouter au devis</button>
                </div>
                <div class="apercu" id="produit-apercu" hidden></div>
            </section>
        </div>

        <!-- ============ DEVIS ============ -->
        <aside class="devis-zone">
            <article class="devis" id="devis" aria-live="polite">
                <header class="devis__tete">
                    <div>
                        <h2>Devis</h2>
                        <p class="devis__meta">N° <?= e($numeroDevis) ?> du <?= e($dateDevis) ?></p>
                    </div>
                    <dl class="devis__client">
                        <dt>Client</dt>
                        <dd id="devis-client">—</dd>
                        <dt>Véhicule</dt>
                        <dd id="devis-vehicule">—</dd>
                    </dl>
                </header>

                <div class="devis__tableau">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Désignation</th>
                                <th scope="col" class="num">Qté</th>
                                <th scope="col" class="num">Prix unit.</th>
                                <th scope="col" class="num">Total</th>
                                <th scope="col" class="no-print"><span class="sr-only">Retirer</span></th>
                            </tr>
                        </thead>
                        <tbody id="lignes-prestations"></tbody>
                        <tbody id="lignes-produits"></tbody>
                    </table>
                </div>

                <footer class="devis__pied">
                    <dl class="sous-totaux">
                        <div>
                            <dt>Prestations</dt>
                            <dd id="total-prestations">0,00 €</dd>
                        </div>
                        <div>
                            <dt>Produits</dt>
                            <dd id="total-produits">0,00 €</dd>
                        </div>
                        <div>
                            <dt>Durée estimée des prestations</dt>
                            <dd id="total-duree">0 h</dd>
                        </div>
                    </dl>
                    <p class="total">
                        <span>Total</span>
                        <strong id="total-general">0,00 €</strong>
                    </p>
                </footer>
            </article>

            <div class="actions no-print">
                <button type="button" id="btn-imprimer" class="btn btn--principal">Imprimer / enregistrer en PDF</button>
                <button type="button" id="btn-reset" class="btn">Tout effacer</button>
            </div>
        </aside>

    </main>

    <script src="../Controller/devis.js"></script>
</body>

</html>