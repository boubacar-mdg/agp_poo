<?PHP
setlocale(LC_TIME, 'fr_FR.utf8', 'fra');
@session_start();

// FONCTIONS GENERALES
require_once("function.inc.php");
require_once("config/site.php");

// IMPORTATION DES CLASSES
spl_autoload_register(function ($class) {
  ## on importe la classe correspondante lorsqu'il y a une instantiation ou lors de l'appel d'une méthode static
  require_once 'classes/' . $class . '.class.php';
});

// INSTANTIATION ET CONNEXION A LA BASE DE DONNES
$database = new Database();
$agp = $database->getConnection();

// Instantiation des classes

// RECUPERATION DES DONNES DE LA SESSION DE L'UTILISATEUR
if (isset($_SESSION['mail'])) {
  $mail = safe($_SESSION['mail']);
  $query = $agp->prepare("SELECT * FROM users WHERE email = :mymail LIMIT 1");
  $query->bindValue(":mymail", $mail, PDO::PARAM_STR);
  $query->execute();
  $row = $query->rowCount();
  if ($row > 0) {
    $compte = $query->fetch(PDO::FETCH_ASSOC);
    $userIP = $_SERVER["REMOTE_ADDR"];
    $update = $agp->prepare("UPDATE users SET ip = :myip WHERE id = :myid LIMIT 1");
    $update->bindValue(":myip", $userIP, PDO::PARAM_STR);
    $update->bindValue(':myid', $compte['id'], PDO::PARAM_INT);
    $update->execute();
  } else {
    session_destroy();
    Redirection::target($url_site . '/connexion');
    exit();
  }
}
