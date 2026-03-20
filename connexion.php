<?php
// Importation du fichier d'accès global
require 'inc/backend.inc.php';

// Vérification de l'existence d'une session
if (User::isLogged()) {
  Redirection::target($url_site . '/espace-client');
}

// Instantiation de la classe User
$user = new User($agp);

/* Exécution de la connexion */
if (isset($_POST['connec'])) {
  if (isset($_POST['cmail']) && isset($_POST['cpass'])) {
    // On récupère les donnèes utilisateur
    $cmail = safe($_POST['cmail']);
    $cpass = User::cryptPassword($_POST['cpass']); // On fait le hashage du mot de passe avec la méthode cryptPassword() se trouvant dans users/user.class.php
    // On vérifie si les champs sont vides
    if (empty($cmail) || empty($cpass)) {
      $error = "Merci de remplir les champs vides";
    } else {
      // On vérifie si les informations saisient sont correctes (réponse = 1 si c'est vrai)
      $row = $user->checkingLoginCredidentials($cmail, $cpass); // la methode checkingLoginCredidentials() se trouve dans classes/user.class.php
      if ($row < 1) {
        $error = "Adresse mail ou mot de passe invalide";
      } else {
        // On initie la session avec l'adresse e-mail de l'utilisateur
        $_SESSION['mail'] = $cmail;
        $_SESSION['pass'] = $cpass;
        Redirection::target($url_site . '/espace-client?p');
      }
    }
  }
}

// Nom de la page
$name = "Connexion";

// Importation du header
include('assets/tpl/header.php')
?>

<main id="main">
  <section style="margin-top:70px;" id="about" class="about">
    <div class="container">

      <div class="section-title">
        <h2>Connexion</h2>
        <?PHP if (isset($error)) { ?>
          <p class="alert alert-danger animated shake" role="alert">
            <?PHP echo $error; ?>
          </p>
        <?PHP } else { ?>
          <p>Veuillez renseigner une adresse e-mail et un mot de passe pour vous connecter sur la plateforme.</p>
        <?PHP } ?>
      </div>

      <form method="post">
        <input type="mail" type="text" class="form-control" data-rule="email" name="cmail" data-msg="Merci de renseigner un mail" placeholder="Adresse e-mail" value="<?PHP if (isset($cmail)) {
                                                                                                                                                                        echo $cmail;
                                                                                                                                                                      } ?>"> <br>
        <input type="password" class="form-control" data-rule="minlen:4" name="cpass" placeholder="Mot de passe"> <br>
        <center> <input type="submit" style="border:0;" name="connec" class="btn-about" value="Connexion"> </center>
      </form>
      <br>
      <p>Vous n'avez pas encore de compte? <a href="<?php echo $url_site ?>/inscription">Inscrivez-vous</a>
      </p>

    </div>
  </section>

  <?php
  // Importation du footer
  include('assets/tpl/footer.php')
  ?>