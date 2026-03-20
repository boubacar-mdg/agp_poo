<?php
// Importation du fichier d'accès global
require 'inc/backend.inc.php';

// Nom de la page
$name = "Accueil";

// Importation du header
include('assets/tpl/header.php')
?>
  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex flex-column justify-content-center">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xl-8">
          <h1>Bienvenue sur <?php echo $nom_site ?></h1>
          <h2>Nous sommes ravi de vous voir parmi nous!</h2>
          <a href="#a-propos-de-nous" class="btn-about">En savoir plus &raquo;</a>
        </div>
      </div>
    </div>
  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= About Us Section ======= -->
    <section id="a-propos-de-nous" class="features">


        <div class="container">


          <div class="section-title">
            <h2>A propos de nous</h2>
            </div>
          <div class="row">
            <div class="col-lg-6 order-2 order-lg-1">
              <div style="margin-left:-60px" class="icon-box mt-5 mt-lg-0">
                <!-- <i class="bx bx-receipt"></i> -->
                <h4>AGPSENEGAL</h4>
                <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem. Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur? At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi, id est laborum et dolorum fuga.</p>
              </div>

            </div>
            <div class="image col-lg-6 order-1 order-lg-2" style='background-image: url("https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=crop&w=750&q=80");'></div>
          </div>

        </div>
    </section><!-- End About Us Section -->


    <!-- ======= Services Section ======= -->
    <section style="background:url('assets/img/acp.jpg');background-position:47% 8%;" id="acquisition" class="services">
      <div class="container">

        <div class="section-title">
          <h2 style="color:white;">Acquisition</h2>
          </div>

        <div class="row">
          <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
            <div class="icon-box">
              <h4 style="margin-top:30px;"><a href="">Appartement</a></h4>
              <p>Etes-vous intéresser par l'acquisition d'un appartement?</p>
              <div class="btn-wrap-1">
                <a href="<?php echo $url_site; ?>/logement?type=appartement" class="btn-acq">Acquérir</a>
              </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-md-0">
            <div class="icon-box">

            <h4 style="margin-top:30px;"><a href="">Villa</a></h4>
            <p>Etes-vous intéresser par l'acquisition d'une villa?</p>
            <div class="btn-wrap-1">
              <a href="<?php echo $url_site; ?>/logement?type=villa" class="btn-acq">Acquérir</a>
            </div>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 d-flex align-items-stretch mt-4 mt-lg-0">
            <div class="icon-box">
            <h4 style="margin-top:30px;"><a href="">Studio</a></h4>
            <p>Etes-vous intéresser par l'acquisition d'un studio?</p>
            <div class="btn-wrap-1">
              <a href="<?php echo $url_site; ?>/logement?type=studio" class="btn-acq">Acquérir</a>
            </div>
            </div>
          </div>



        </div>

      </div>
    </section><!-- End Services Section -->

    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact">
      <div class="container">

        <div class="section-title">
          <h2>Contactez-nous</h2>
          <p>Si vous avez une demande d'information ou un retour à nous faire, veuillez remplir le formulaire cu-dessous</p>
        </div>
      </div>

      <div class="container">

        <div class="row mt-5">

          <div class="col-lg-8 mt-5 mt-lg-0">

    <center>
            <form action="forms/contact.php" method="post" role="form" class="php-email-form">
              <div class="form-row">
                <div class="col-md-6 form-group">
                  <input type="text" name="name" class="form-control" id="name" placeholder="Nom" data-rule="minlen:4" data-msg="Entrer au moins 4 caractères" />
                  <div class="validate"></div>
                </div>
                <div class="col-md-6 form-group">
                  <input type="email" class="form-control" name="email" id="email" placeholder="Email" data-rule="email" data-msg="Merci de renseigner une adresse e-mail valide" />
                  <div class="validate"></div>
                </div>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Sujet" data-rule="minlen:4" data-msg="Merci de renseigner un sujet" />
                <div class="validate"></div>
              </div>
              <div class="form-group">
                <textarea class="form-control" name="message" rows="5" data-rule="required" data-msg="Que voulez-vous nous dire?" placeholder="Message"></textarea>
                <div class="validate"></div>
              </div>
              <div class="mb-3">
                <div class="loading">Loading</div>
                <div class="error-message"></div>
                <div class="sent-message">Your message has been sent. Thank you!</div>
              </div>
              <div class="text-center"><button type="submit">Envoyer</button></div>
            </form>

          </div>

        </div>

      </div>
    </section><!-- End Contact Section -->

<?php
// Importation du footer
include('assets/tpl/footer.php')
?>
