<!-- *******************************************************
Nom......... : avis.php
Rôle ....... : Page dynamique stylée gérant un formulaire d'avis. Le script PHP
               récupère, nettoie et insère les données saisies par l'utilisateur
               dans une base de données MySQL, puis affiche les avis existants.
Auteur ..... : Jade Colombo
Version .... : V2.0 du 07/12/2026
Licence .... : Réalisé dans le cadre du cours HTML & CSS
Compilation : Interprété côté serveur (PHP)
Usage       : Nécessite un serveur web avec PHP et MySQL (ex: XAMPP ou InfinityFree)
******************************************************* -->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Laissez votre avis - Équitation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <nav>
        <ul id="acc">
            <li><a href="index.html">Page d'accueil sans CSS</a></li>
            <li><a href="avis.php">Laissez un avis</a></li>
            <li><a href="index2.html">Page avec CSS</a></li>
            <li><a href="index3.html">Page avec JS/DOM</a></li>
        </ul>
    </nav>

    <h1>Laissez votre avis</h1>
    <p>Vous avez des questions ou des remarques sur la différence entre le filet et le licol ?
       Partagez votre expérience !</p>

<?php
    /* Fonction de nettoyage des données */
    function nettoyer($x) {
        if ($x) {
            $x = trim($x);
            $x = stripslashes($x);
            $x = htmlspecialchars($x);
        }
        return $x;
    }

    /* Paramètres de connexion à la base de données InfinityFree */
    $server = "sql108.infinityfree.com";
    $user   = "if0_43513924";
    $passe  = "*************";
    $base   = "if0_43513924_avis";

    /* Traitement du formulaire si soumis avec POST */
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        /* Récupération et nettoyage des champs */
        $nom             = nettoyer($_POST['nom']);
        $email           = nettoyer($_POST['email']);
        $date_decouverte = nettoyer($_POST['date_decouverte']);
        $niveau_galop    = isset($_POST['niveau_galop']) ? nettoyer($_POST['niveau_galop']) : "";
        $avis            = nettoyer($_POST['avis']);

        /* Vérification des champs obligatoires */
        if (!$nom || !$email || !$date_decouverte || !$avis) {
            echo "<p class='alert alert-danger'>Merci de remplir tous les champs obligatoires (nom, email, date, avis).</p>";
        } else {

            /* Connexion à MySQL */
            $con = new mysqli($server, $user, $passe, $base);

            if ($con->connect_errno) {
                echo "<p class='alert alert-danger'>Échec de connexion à MySQL : ("
                     . $con->connect_errno . ") " . $con->connect_error . "</p>";
            } else {

                /* Insertion dans la table avec INSERT INTO */
                $commande = "INSERT INTO avis (nom, email, date_decouverte, niveau_galop, avis)
                             VALUES ('$nom', '$email', '$date_decouverte', '$niveau_galop', '$avis')";

                if ($con->query($commande)) {
                    echo "<p class='alert alert-success'>Merci " . $nom . ", votre avis a bien été enregistré !</p>";
                } else {
                    echo "<p class='alert alert-danger'>Erreur : " . $con->error . "</p>";
                }
                $con->close();
            }
        }
    }
?>

    <!-- Formulaire HTML -->
    <h2>Votre avis</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="mb-4">

        <!-- Champ 1 : Nom (type text) -->
        <div class="mb-3">
            <label for="nom" class="form-label">Nom * :</label>
            <input type="text" id="nom" name="nom" class="form-control" required />
        </div>

        <!-- Champ 2 : Email (type email, HTML5) -->
        <div class="mb-3">
            <label for="email" class="form-label">Adresse email * :</label>
            <input type="email" id="email" name="email" class="form-control" required />
        </div>

        <!-- Champ 3 : Date de découverte (type date, HTML5) -->
        <div class="mb-3">
            <label for="date_decouverte" class="form-label">Date de découverte de l'équitation * :</label>
            <input type="date" id="date_decouverte" name="date_decouverte" class="form-control" required />
        </div>

        <!-- Champ 4 : Niveau de galop - boutons radio -->
        <div class="mb-3">
            <label class="form-label d-block">Votre niveau de galop :</label>
            <input type="radio" name="niveau_galop" value="galop1-2" /> Galop 1-2
            <input type="radio" name="niveau_galop" value="galop3-4" class="ms-2" /> Galop 3-4
            <input type="radio" name="niveau_galop" value="galop5-6" class="ms-2" /> Galop 5-6
            <input type="radio" name="niveau_galop" value="galop7+" class="ms-2" /> Galop 7 et plus
        </div>

        <!-- Champ 5 : Avis (textarea, texte long) -->
        <div class="mb-3">
            <label for="avis" class="form-label">Votre avis * :</label>
            <textarea id="avis" name="avis" rows="4" class="form-control"
                      placeholder="Partagez votre expérience avec le filet ou le licol..." required></textarea>
        </div>

        <p><input type="submit" value="Envoyer mon avis" class="btn btn-primary" /></p>

    </form>

    <!-- Affichage des avis avec SELECT * -->
    <h2>Les avis de la communauté</h2>

<?php
    /* Nouvelle connexion pour la lecture */
    $con = new mysqli($server, $user, $passe, $base);

    if ($con->connect_errno) {
        echo "<p class='alert alert-danger'>Impossible de charger les avis.</p>";
    } else {
        /* SELECT pour récupérer toutes les lignes */
        $resultat = $con->query("SELECT * FROM avis ORDER BY date_avis DESC");

        if ($resultat->num_rows == 0) {
            echo "<p>Aucun avis pour l'instant. Soyez le premier !</p>";
        } else {
            /* Boucle while sur fetch_assoc pour afficher chaque ligne */
            while ($ligne = $resultat->fetch_assoc()) {
                echo "<div class='card mb-3 p-3'>";
                echo "<div class='fw-bold'>" . $ligne['nom'] . "</div>";
                echo "<div class='text-muted small'>";
                echo "Date de découverte : " . $ligne['date_decouverte'] . " | ";
                echo "Niveau : " . $ligne['niveau_galop'];
                echo "</div>";
                echo "<div class='mt-2'>\"" . $ligne['avis'] . "\"</div>";
                echo "</div>";
            }
        }
        $resultat->free();
        $con->close();
    }
?>

</div>
</body>
</html>