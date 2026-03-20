<?PHP
/*=======================================================*\
|  Connexion au serveur de la base de données en PDO-POO  |
\*======================================================*/

class Database{

    private $agp;

    public function getConnection(){

      // importation du fichier de configuration
      include_once('config/database.php');

      $this->agp = null;

       try {
        // on se connecte à la base de données en PDO-PHP
        $this->agp = new PDO('mysql:host='.$agp_host.';
                              port='.$agp_port.';
                              dbname='.$agp_database, $agp_user, $agp_pass
                            );
        // on demande de vraies requêtes préparées au serveur et non des requêtes préparées émulées
        $this->agp->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        } catch (Exception $e) {

        die('<p style=\"font:14px calibri;\">La connexion à la base de donnée est impossible: </p> ' . $e->getMessage());

        }
    return $this->agp;
   }

}
?>
