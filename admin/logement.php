<?PHP
require 'global.php';
$admin = "logement";

$w = $_GET['w'];
$user = $_GET['user'];

require 'require/navigator.php'
?>

<div id="content" class="app-content">
  <ul class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">SECRETAIRE</a></li>
    <li class="breadcrumb-item active">LISTE DES LOGEMENTS</li>
  </ul>
  <h1 class="page-header">
    Recherche un logement par son adresse <small style="font-size:11px;">appuyez sur entrer après saisie pour valider</small>
  </h1>

  <div class="search-result">

    <form>
      <input type="text" value="" placeholder="" name="user" class="form-control" id="typeahead" />
      <input type="submit" style="display:none;" value="">
    </form>


    <div class="search-result">

      <div class="search-result-list">


        <div class="search-result-item">
          <div class="search-result-content">

            <table class="table table-bordered">
              <tr class="thead-light">
                <th>Adresse</th>
                <th>Bailleur</th>
                <th>Locataire</th>
                <th>Action</th>
              </tr>

              <?php

              //  if(isset($_POST['recherche'])) {
              $query = $agp->query("SELECT * FROM logement WHERE adresse LIKE '%" . $user . "%' ORDER BY adresse ASC");
              //}
              while ($a =  $query->fetch()) {

                $query3 = $agp->query("SELECT * FROM users WHERE id = " . $a['id_bailleur'] . "");
                $recup = $query3->fetch();

                $query2 = $agp->query("SELECT * FROM users WHERE id = " . $a['id_user'] . "");
                $recup1 = $query2->fetch();

                if (isset($_POST[$a['id']])) {
                  $idu = $_POST['u'];
                  //insérer les données dans la base de donnée
                  //execution de la requete
                  $agp->query("UPDATE logement SET id_user = $idu, ifRented = 1 WHERE id = " . $a['id'] . "");

                  Redi("logement?w=s&user=none");
                }

              ?>

                <tr class="thead-light">
                  <td> <?php echo $a['adresse']; ?>, <?php echo $a['quartier']; ?>, <?php echo $a['commune']; ?></td>



                  </td>
                  <td> #<?php echo $recup['id']; ?> - <?php echo $recup['nom']; ?> </td>

                  <?php if ($a['ifRented'] == "0") { ?>
                    <td> Non loué</td>
                  <?php } else { ?>
                    <td> #<?php echo $recup1['id']; ?> - <?php echo $recup1['nom']; ?></td>
                  <?php }  ?>

                  <td>
                    <?php if ($a['ifRented'] == "0") { ?>
                      <input type="submit" style="color:white;" class="btn btn-primary" data-toggle="modal" data-target="#modal<?php echo $a['id']; ?>" value="Attribuer ce logement à un locataire">
                    <?php } ?>
                  </td>
                </tr>


                <div class="modal fade" id="modal<?php echo $a['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Attribution à un locataire</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">

                        <form method="post">
                          <div class="form-group">
                            <label for="rank">Locataire:</label>

                            <select class="form-control" name="u">
                              <?php
                              $query4 = $agp->query("SELECT * FROM users WHERE rank = 1 ORDER BY nom ASC");
                              while ($cour =  $query4->fetch()) {
                              ?>

                                <option value="<?php echo $cour['id']; ?>"><?php echo $cour['nom']; ?> - <?php echo $cour['email']; ?></option>

                              <?php } ?>

                            </select>

                          </div>






                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                        <input type="submit" name="<?php echo $a['id']; ?>" class="btn btn-primary" value="Louer ce logement">
                      </div>
                    </div>
                  </div>
                  </form>

                </div>



              <?php } ?>

          </div>
        </div>
        </table>


        <?PHP if ($w == "s") { ?>
          <p class="alert alert-success animated fadein" role="alert">
            Le logement a bien été attribué
          </p>
        <?PHP } ?>

      </div>


    </div>

  </div>

</div>


<a href="#" data-click="scroll-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>

</div>


<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="assets/js/app.min.js" type="c626bf297a22c733ff52101b-text/javascript"></script>

<script type="c626bf297a22c733ff52101b-text/javascript">
  (function(i, s, o, g, r, a, m) {
    i['GoogleAnalyticsObject'] = r;
    i[r] = i[r] || function() {
      (i[r].q = i[r].q || []).push(arguments)
    }, i[r].l = 1 * new Date();
    a = s.createElement(o),
      m = s.getElementsByTagName(o)[0];
    a.async = 1;
    a.src = g;
    m.parentNode.insertBefore(a, m)
  })(window, document, 'script', 'https://www.google-analytics.com/analytics.js', 'ga');

  ga('create', 'UA-53034621-1', 'auto');
  ga('send', 'pageview');
</script>
<script src="https://ajax.cloudflare.com/cdn-cgi/scripts/7089c43e/cloudflare-static/rocket-loader.min.js" data-cf-settings="c626bf297a22c733ff52101b-|49" defer=""></script>
</body>

</html>