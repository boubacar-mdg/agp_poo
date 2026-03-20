<?php
/*=====================================*\
|  AGP SENEGAL GESTION DES UTILISATEURS |
\*=====================================*/

class User
{

  // variable de stockage de la connexion à la base de données
  private $conn;

  // constructeur
  public function __construct($db)
  {
    $this->conn = $db;
  }

  public function query($str)
  {

    $stmt = $this->conn->prepare($str);
    $stmt->execute();

    return $stmt;
  }


  public function rowCount($str)
  {

    $stmt = $this->conn->prepare($str);
    $stmt->execute();
    $row = $stmt->rowCount();

    return $row;
  }

  /*----------------------Vérification de l'existence du mail lors de l'inscription---------------------------*/
  public function existingUser($mail)
  {
    $rand0 = $this->conn->prepare("SELECT id FROM users WHERE email = :myRegMail LIMIT 1");
    $rand0->bindValue(":myRegMail", $mail, PDO::PARAM_STR);
    $rand0->execute();
    $eU = $rand0->rowCount();
    return $eU;
  }

  /*-------------Insertion des informations du compte lors de l'inscription ou de la création---------------*/
  public function registeringUser($pass, $mail, $nom)
  {
    $sql_register = $this->conn->prepare("INSERT INTO users (password,email,rank,nom) VALUES (:regPass,:regMail,:regRank,:regN)");
    $sql_register->bindValue(':regPass', $pass, PDO::PARAM_STR);
    $sql_register->bindValue(':regMail', $mail, PDO::PARAM_STR);
    $sql_register->bindValue(':regRank', 1, PDO::PARAM_INT);
    $sql_register->bindValue(':regN', $nom, PDO::PARAM_STR);
    //$sql_register->bindValue(':regDate', strftime('%A %d %B %Y, %H:%M'), PDO::PARAM_STR);
    $sql_register->execute();
    return $sql_register;
  }

  public function staffRegisteringUser($mail, $pass, $nom, $prenom, $num, $adresse)
  {
    $req = "insert into users (rank,nom,prenom,email,password,num,adresse) values (:rank,:nom,:prenom,:email,:password,:num,:adresse)";
    //execution de la requete
    $statement = $this->conn->prepare($req);
    $statement->bindValue(':rank', $rank, PDO::PARAM_INT);
    $statement->bindValue(':nom', $nom, PDO::PARAM_STR);
    $statement->bindValue(':prenom', $prenom, PDO::PARAM_STR);
    $statement->bindValue(':email', $mail, PDO::PARAM_STR);
    $statement->bindValue(':password', $pass, PDO::PARAM_STR);
    $statement->bindValue(':num', $num, PDO::PARAM_INT);
    $statement->bindValue(':password', $adresse, PDO::PARAM_STR);
    $statement->execute();

    return $statement;

    // if($statement->execute([$rank => $rank, '$nom'=>$nom,  '$prenom'=>$prenom, '$email'=>$email, '$password'=> $password, $num => $num, '$adresse'=> $adresse, $ip=>  $ip])) {
    //     $message = 'utilisateur a ete bien ajouter';
    // }
  }

  /*--------------------------------------Vérification des informations de connexion------------------------------------------*/
  public function checkingLoginCredidentials($mail, $pass)
  {
    $sql = $this->conn->prepare("SELECT id FROM users WHERE email = :mymail AND password = :mypass LIMIT 1");
    $sql->bindValue(':mymail', $mail, PDO::PARAM_STR);
    $sql->bindValue(':mypass', $pass, PDO::PARAM_STR);
    $sql->execute();
    $row = $sql->rowCount();
    return $row;
  }

  /*--------------------------------------Hashage du mot de passe------------------------------------------*/
  public static function cryptPassword($str)
  {
    $config_hash = "xCg532%@%gdvf^5DGaa6&*rFTfg^FD4\$OIFThrR_gh(ugf*/";
    $str = sha1($str . $config_hash);
    return $str;
  }


  /*-------------------------------Vérification de l'addresse mail saisie-------------------------------------*/
  public static function validEmail($email)
  {
    return preg_match("/^[a-z0-9_\.-]+@([a-z0-9]+([\-]+[a-z0-9]+)*\.)+[a-z]{2,7}$/i", $email);
  }


  /*-------------------------------Vérification de l'existence de session-------------------------------------*/
  public static function isLogged()
  {
    if (isset($_SESSION['mail'])) {
      return true;
    }
    return false;
  }
}
