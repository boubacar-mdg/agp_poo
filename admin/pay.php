<?PHP
require 'global.php';
$admin = "local";

require 'require/navigator.php';
?>


<div id="content" class="app-content">
<ul class="breadcrumb">
<li class="breadcrumb-item"><a href="#">COMPTABLE</a></li>
<li class="breadcrumb-item active">VOIR LA LISTE DES PAIEMENTS DES SALARIES</li>
</ul>




    <table class="table table-bordered">
                                <tr class="thead-light">
                                  <th>#</th>
                                    <th>Nom du salarié</th>
                                    <th>Montant payé</th>
                                    <th>Numéro de chèque</th>
                                    <th>Date de paiment</th>
                                </tr>

  <?php
  $query = $agp->query("SELECT * FROM salaire WHERE fulfilled = 1");
  while($a =  $query->fetch()) {

      $query1 = $agp->query("SELECT * FROM users WHERE id = ".$a['id_user_salarie']."");
      $recup = $query1->fetch();
  ?>

                              <tr>
                                <td> <?php echo $a['id']; ?> </td>
                                  <td> <?php echo $recup['nom']; ?></td>
                                  <td> <?php echo $a['amount']; ?> FCFA</td>
                                  <td> <?php echo $a['cheque']; ?></td>

                                  <td> <?php echo date("jS F, Y", $a['date']); ?></td>
                                  <!-- <td>

                                      <button data-toggle="modal" data-target="#modal<?php echo $a['id']; ?>" class="btn btn-primary">accepter la demande</button>
                                      <form method="post">

                                      <input type="submit" name="<?php echo $a['id']; ?>del" style="color:white;margin-top:4px;" class="btn btn-danger" value="supprimer la demande">
  </form>

                                  </td> -->
                              </tr>


                                  <div class="modal fade" id="modal<?php echo $a['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <form method="post">
                                    <div class="modal-dialog" role="document">
                                      <div class="modal-content">
                                        <div class="modal-header">

                                          <h5 class="modal-title" id="exampleModalLabel">Voulez-vous accepter cette demande de rendez-vous?</h5>

                                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                          </button>
                                        </div>
                                       <div class="modal-body">

                                         <!-- default html -->
                                         <input type="text" class="form-control" name="<?php echo $a['id']; ?>date_viste" id="datepicker" placeholder="Date de RV (ex: jj/mm/aaaa)" /> <br>
                                         <input type="text" class="form-control" name="<?php echo $a['id']; ?>h_visite" id="datepicker" placeholder="Heure de RV (entre 9h et 13h / 15 et 17h)" /> <br>

                                         <div class="form-group">
                      <label for="rank">Courtier chargé de cette visite:</label>
                         <select class="form-control" name="<?php echo $a['id']; ?>courtier">
                           <?php
                           $query4 = $agp->query("SELECT * FROM users WHERE rank = 5");
                           while($cour =  $query4->fetch()) {
                           ?>

                             <option value="<?php echo $cour['id']; ?>"><?php echo $cour['nom']; ?></option>

                           <?php } ?>
                          </select>
                  </div>

                              </div>

                                        <div class="modal-footer">
                                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                          <input type="submit" name="<?php echo $a['id']; ?>" class="btn btn-primary" value="Valider le RV à date">
                                        </div>
                                      </div>
                                    </div>
                                  </form>
                                  </div>





<?php }  ?>

    </table>

<a href="#" data-click="scroll-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>

</div>


<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/app.min.js" type="c626bf297a22c733ff52101b-text/javascript"></script>

<script type="c626bf297a22c733ff52101b-text/javascript">
	  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
	  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
	  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
	  })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

	  ga('create', 'UA-53034621-1', 'auto');
	  ga('send', 'pageview');

	</script>
<script src="https://ajax.cloudflare.com/cdn-cgi/scripts/7089c43e/cloudflare-static/rocket-loader.min.js" data-cf-settings="c626bf297a22c733ff52101b-|49" defer=""></script></body>
</html>
