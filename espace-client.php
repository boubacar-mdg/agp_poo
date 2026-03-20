<?php
// Importation du fichier d'accès global
require 'inc/backend.inc.php';

// Vérification de l'existence d'une session
if(!User::isLogged()){Redirection::target($url_site.'/connexion');}

// Vérification d'accès
if($compte['rank'] >= 3){Redirection::target($url_site.'/admin/session?get='.$compte['email'].'');}

// Catégorie
$categ = "Espace Client";

// Nom de la page
$name = "Informations personnelles";
$id_page = "1";

// Importation du header
include('assets/tpl/header.php');

// Importation du sous-menu
include('assets/tpl/dashboard_nav.php');

$p = $_GET['p'];

if(isset($_POST['set'])){
$nom = $_POST['nom'];
$num =$_POST['num'];
$email =$_POST['mail'];
$adresse =$_POST['ad'];
//insérer les données dans la base de donnée
//execution de la requete
$agp->query("UPDATE users SET  nom = '$nom', email = '$email', num = '$num', adresse = '$adresse' WHERE id = ".$compte['id']."");
Redi($url_site.'/espace-client?p=s');

$error = "Vos informations on bien été mises à jour";
}

?>

            <h4>Modification de vos informations</h4>
            <?PHP if($p == "s") { ?>
             <p class="alert alert-success animated fadein" role="alert">
              Vos informations ont bien été mises à jour
             </p>
               <?PHP } ?>
            <form method="post">
              <input type="hidden" class="form-control" data-rule="email" data-msg="Merci de renseigner un mail" name="nom" placeholder="Saisir votre nom" value="<?php echo $compte['nom'] ?>">
              <input type="text" class="form-control" data-rule="email" data-msg="Merci de renseigner un mail" placeholder="Saisir votre nom" value="<?php echo $compte['nom'] ?>" disabled> <br>
              <input  type="mail" class="form-control" data-rule="email" name="mail" data-msg="Merci de renseigner un mail" placeholder="Saisir votre adresse e-mail" value="<?php echo $compte['email'] ?>"> <br>
              <input type="number" class="form-control" data-rule="email" name="num" data-msg="Merci de renseigner un mail" placeholder="Saisir votre numéro de téléphone" value="<?php echo $compte['num'] ?>"> <br>
              <input type="text" type="mail" class="form-control" data-rule="email" name="ad" data-msg="Merci de renseigner un mail" placeholder="Saisir votre adresse de domicile" value="<?php echo $compte['adresse'] ?>"> <br>
              <input type="submit" style="border:0;float:right;" name="set" class="btn-about" value="Mettre à jour">
           </form>
          </div>
        </div>

      </div>
  </section>

 <?php
 // Importation du footer
 include('assets/tpl/footer.php')
 ?>
