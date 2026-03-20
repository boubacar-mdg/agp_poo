<?php
// Importation du fichier d'accès global
require 'inc/backend.inc.php';

// Vérification de l'existence d'une session
if (User::isLogged()) {
  Redirection::target($url_site . '/espace-client');
}

// Instantiation de la classe User
$user = new User($agp);

/* Exécution de l'inscription */
if (isset($_POST['insc'])) {

  // Récupération des données utilisateur
  $name = safe($_POST['nom']);
  $prenom = safe($_POST['prenom']);
  $mail = safe($_POST['mail']);
  $pass = safe($_POST['pass']);
  $repass = safe($_POST['repass']);
  $nom = "" . $prenom . " " . $name . "";

  // Vérification de validité de la synthaxe du mail
  $mailCheck = User::validEmail($mail); // la methode validEmail() se trouve dans classes/user.class.php (retourne 1 si c'est vrai)

  // Vérification de l'existence d'un compte dans la base de données avec l'e-mail saisit
  $alreadyExist = $user->existingUser($mail); // la methode existingUser() se trouve dans classes/user.class.php (retourne 1 si c'est vrai)

  if (isset($name) && isset($prenom) && isset($mail) && isset($pass) && isset($repass)) {

    // On vérifie si les champs sont vides
    if (empty($name) || empty($prenom) || empty($mail) || empty($pass) || empty($repass)) {
      $error = "Merci de remplir les champs vides";
      $fail = true;
    } else {
      if ($alreadyExist > 0) {
        $error = "Cet adresse e-mail a déjà été utilisée";
        $fail = true;
      }
      if ($pass !== $repass) {
        $error = "Les mots de passe ne correspondent pas";
        $fail = true;
      } elseif (strlen($pass) < 6) {
        $error = "Le mot de passe saisits est trop court";
        $fail = true;
      }
      if (strlen($mail) < 6) {
        $error = "Merci d'entrer une adresse e-mail valide";
        $fail = true;
      } elseif ($mailCheck !== 1) {
        $error = "Merci d'entrer une adresse e-mail valide";
        $fail = true;
      }
      if ($fail == false) {

        // On fait le hashage le mot de passe avec la méthode cryptPassword() se trouvant dans users/user.class.php
        $crypt = User::cryptPassword($pass);

        // On insère les informations de l'utilisateur dans la base de données
        $user->registeringUser($crypt, $mail, $nom); // la methode registeringUser() se trouve dans classes/user.class.php

        // On initie la session avec l'adresse e-mail de l'utilisateur
        $_SESSION['mail'] = $mail;
        $_SESSION['pass'] = $pass;
        Redirection::target($url_site . '/espace-client?p');
        exit();
      }
    }
  }
}

// Nom de la page
$name = "Inscription";

// Importation du header
include('assets/tpl/header.php')

?>

<main id="main">
  <section style="margin-top:70px;" id="about" class="about">
    <div class="container">

      <div class="section-title">
        <h2>Inscription</h2>
        <?PHP if (isset($error)) { ?>
          <p class="alert alert-danger animated shake" role="alert">
            <?PHP echo $error; ?>
          </p>
        <?PHP } else { ?>
          <p>Veuillez remplir les champs ci-après pour vous inscrire.</p>
        <?PHP } ?>
      </div>

      <form method="post">
        <input type="mail" type="text" class="form-control" data-rule="email" name="nom" data-msg="Merci de renseigner un mail" placeholder="Saisir votre nom" value="<?PHP if (isset($nom)) {
                                                                                                                                                                        echo $nom;
                                                                                                                                                                      } ?>"> <br>
        <input type="mail" type="text" class="form-control" data-rule="email" name="prenom" data-msg="Merci de renseigner un mail" placeholder="Saisir votre prénom" value="<?PHP if (isset($prenom)) {
                                                                                                                                                                              echo $prenom;
                                                                                                                                                                            } ?>"> <br>
        <input type="mail" type="mail" class="form-control" data-rule="email" name="mail" data-msg="Merci de renseigner un mail" placeholder="Saisir votre adresse e-mail" value="<?PHP if (isset($mail)) {
                                                                                                                                                                                    echo $mail;
                                                                                                                                                                                  } ?>"> <br>
        <input type="password" class="form-control" data-rule="minlen:4" name="pass" placeholder="Saisir un mot de passe"> <br>
        <input type="password" class="form-control" data-rule="minlen:4" name="repass" placeholder="Confirmer le mot de passe"> <br>
        <center> <input type="submit" style="border:0;" name="insc" class="btn-about" value="Incription"> </center>
      </form><br>
      <p>Vous avez déjà un compte? <a href="<?php echo $url_site ?>/connexion">Connectez-vous</a>
      </p>

    </div>
  </section>

  <?php
  // Importation du footer
  include('assets/tpl/footer.php')
  ?>