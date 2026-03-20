<?php
// Importation du fichier d'accès global
require 'inc/backend.inc.php';

if(isset($_POST['recherche'])){
  
}

 $req = 'SELECT * FROM users';
 $statement = $agp->prepare($req);
 $statement->execute();
 $users = $statement->fetchAll(PDO::FETCH_OBJ);

 ?>


<?php require 'assets/tpl/admin/header.php'; ?>
        <div class="container" >
            <div class="card mt-5" >
                <div class="card-header" >
                  <!-- Search form -->
                  <h3>Rechercher un utilisateur par son nom</h3>
                  <form method="post">
                       <input class="form-control" type="text" name="name" placeholder="Nom complet" aria-label="Search">
                  </form>
                </div>
                    <div class="card-body" >
                        <table class="table table-bordered">
                            <tr>
                                <th>ID</th>
                                <th>Rank</th>
                                <th>Nom</th>
                                <th>Prenom</th>
                                <th>Email</th>
                                <th>Adresse</th>
                                <th>Telephone</th>
                                <th>IP</th>
                                <th>Action</th>
                            </tr>
                            <?php foreach($users as $person): ?>
                            <tr>
                                <td> <?= $person->id; ?></td>
                                <td> <?= $person->rank ;?></td>
                                <td> <?= $person->nom; ?></td>
                                <td> <?= $person->prenom; ?></td>
                                <td> <?= $person->email; ?></td>
                                <td> <?= $person->adresse; ?></td>
                                <td> <?= $person->num;?></td>
                                <td> <?= $person->ip;?></td>
                                <td>
                                    <a href="modifierutilisateur.php?id=<?= $person->id; ?>" class="btn btn-info">modifier</a>
                                    <a onclick="return confirm ('Are you sure to want delete the entry?')" href="supprimerutilisateur.php?id=<?= $person->id; ?>" class="btn btn-danger">supprimer</a>
                                </td>
                            </tr>
                            <?php endforeach;?>
                        </table>
                    </div>
            </div>
        </div>
<?php require 'assets/tpl/admin/footer.php'; ?>
