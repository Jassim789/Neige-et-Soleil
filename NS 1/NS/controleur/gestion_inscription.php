<?php
// Vérifie si le formulaire a été soumis
if (isset($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['mot_de_passe'], $_POST['confirmer_mot_de_passe'])) {

    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $confirmer = $_POST['confirmer_mot_de_passe'];
    $telephone = $_POST['telephone'] ?? null;

    // Vérification des mots de passe
    if ($mot_de_passe !== $confirmer) {
        $message = "<p class='text-danger text-center mt-3'>Les mots de passe ne correspondent pas.</p>";
    } else {
        // Vérifie si l'email est déjà utilisé
        $userExist = $unControleur->getModele()->select_user_by_email($email);

        if ($userExist) {
            $message = "<p class='text-danger text-center mt-3'>Cet email est déjà utilisé.</p>";
        } else {
            // Hash du mot de passe
            $mdpHash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

            // Insertion de l'utilisateur
            $unControleur->getModele()->insertUser($nom, $prenom, $email, $mdpHash, $telephone);

            $message = "<p class='text-success text-center mt-3'>Inscription réussie ! <a href='index.php?page=login'>Connectez-vous ici</a>.</p>";
        }
    }
}

// Affiche la vue
require_once("vue/vue_inscription.php");

// Affiche le message si présent
if (isset($message)) echo $message;
?>
