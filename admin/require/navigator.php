<?php
function createPreview($text, $limit) {
	$text = preg_replace('/\[\/?(?:b|i|u|s|center|quote|url|ul|ol|list|li|\*|code|table|tr|th|td|youtube|gvideo|(?:(?:size|color|quote|name|url|img)[^\]]*))\]/', '', $text);

	if (strlen($text) > $limit) return substr($text, 0, $limit) . "...";
	return $text;
}
function Redi($url)
	{
		echo "<SCRIPT LANGUAGE=\"JavaScript\"> document.location.href=\"".$url."\" </SCRIPT>";
	}
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>Administration</title>
<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport" />
<meta content="" name="description" />
<meta content="" name="author" />

<link href="assets/css/app.min.css" rel="stylesheet" />
<script src="assets/js/font.js"></script>
<link href="https://seantheme.com/studio/assets/plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css" rel="stylesheet" />
<script src="https://seantheme.com/studio/assets/plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>

<link href="https://seantheme.com/studio/assets/plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css" rel="stylesheet" />
<link href="https://seantheme.com/studio/assets/plugins/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet" />
<link href="https://seantheme.com/studio/assets/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet" />
<link href="https://seantheme.com/studio/assets/plugins/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet" />
<link href="https://seantheme.com/studio/assets/plugins/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css" rel="stylesheet" />
<link href="https://seantheme.com/studio/assets/plugins/bootstrap-tagsinput/dist/bootstrap-tagsinput.css" rel="stylesheet" />
<link href="https://seantheme.com/studio/assets/plugins/bootstrap-slider/dist/css/bootstrap-slider.min.css" rel="stylesheet" />
<link href="https://seantheme.com/studio/assets/plugins/blueimp-file-upload/css/jquery.fileupload.css" rel="stylesheet" />
<link href="https://seantheme.com/studio/assets/plugins/summernote/dist/summernote.css" rel="stylesheet" />
<link href="https://seantheme.com/studio/assets/plugins/summernote/dist/summernote-bs4.css" rel="stylesheet" />
<script src="https://seantheme.com/studio/assets/plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/moment/min/moment.min.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/bootstrap-daterangepicker/daterangepicker.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/bootstrap-select/dist/js/bootstrap-select.min.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/bootstrap-slider/dist/bootstrap-slider.min.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/bootstrap-3-typeahead/bootstrap3-typeahead.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/jquery.maskedinput/src/jquery.maskedinput.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/pwstrength-bootstrap/dist/pwstrength-bootstrap.min.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/blueimp-file-upload/js/vendor/jquery.ui.widget.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/blueimp-tmpl/js/tmpl.min.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/blueimp-load-image/js/load-image.all.min.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/blueimp-canvas-to-blob/js/canvas-to-blob.min.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/blueimp-gallery/js/jquery.blueimp-gallery.min.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/blueimp-file-upload/js/jquery.iframe-transport.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/blueimp-file-upload/js/jquery.fileupload.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/blueimp-file-upload/js/jquery.fileupload-process.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/blueimp-file-upload/js/jquery.fileupload-image.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/blueimp-file-upload/js/jquery.fileupload-audio.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/blueimp-file-upload/js/jquery.fileupload-video.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/blueimp-file-upload/js/jquery.fileupload-validate.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/blueimp-file-upload/js/jquery.fileupload-ui.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/summernote/dist/summernote.min.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/summernote/dist/summernote-bs4.min.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/plugins/highlight.js/highlight.min.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/js/demo/highlightjs.demo.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>
<script src="https://seantheme.com/studio/assets/js/demo/form-plugins.demo.js" type="1ceb3b843d5edd3289b4c843-text/javascript"></script>


</head>
<body>

<div id="app" class="app">

<header id="header" class="app-header">

<div class="mobile-toggler">
<button type="button" class="menu-toggler" data-toggle="sidebar-mobile">
<span class="bar"></span>
<span class="bar"></span>
</button>
</div>


<div class="brand">
<div class="desktop-toggler">
<button type="button" class="menu-toggler" data-toggle="sidebar-minify">
<span class="bar"></span>
<span class="bar"></span>
</button>
</div>
<a href="#" class="brand-logo">
<img src="https://dewey.tailorbrands.com/production/brand_version_mockup_image/560/4214335560_e08912d8-885f-441e-be60-e1027062ff61.png?cb=1606750945" height="20px" />
</a>
</div>


<div class="menu">
<form class="menu-search" method="POST" name="header_search_form">
<div class="menu-search-icon"></div>
<div class="menu-search-input">
<input type="hidden" class="form-control" placeholder="Search menu..." />
</div>
</form>
<!-- <div class="menu-item dropdown">
<a href="#" data-toggle="dropdown" data-display="static" class="menu-link">
<div class="menu-icon"><i class="fa fa-bell nav-icon"></i></div>
<div class="menu-label">3</div>
</a>
<div class="dropdown-menu dropdown-menu-right dropdown-notification">
<h6 class="dropdown-header text-gray-900 mb-1">Notifications</h6>
<a href="#" class="dropdown-notification-item">
<div class="dropdown-notification-icon">
<i class="fa fa-receipt fa-lg fa-fw text-success"></i>
</div>
<div class="dropdown-notification-info">
<div class="title">Your store has a new order for 2 items totaling $1,299.00</div>
<div class="time">just now</div>
</div>
<div class="dropdown-notification-arrow">
<i class="fa fa-chevron-right"></i>
</div>
</a>
<a href="#" class="dropdown-notification-item">
<div class="dropdown-notification-icon">
<i class="far fa-user-circle fa-lg fa-fw text-muted"></i>
</div>
<div class="dropdown-notification-info">
<div class="title">3 new customer account is created</div>
<div class="time">2 minutes ago</div>
</div>
<div class="dropdown-notification-arrow">
<i class="fa fa-chevron-right"></i>
</div>
</a>
<a href="#" class="dropdown-notification-item">
<div class="dropdown-notification-icon">
<img src="assets/img/icon/android.svg" width="26px" alt="" />
</div>
<div class="dropdown-notification-info">
<div class="title">Your android application has been approved</div>
<div class="time">5 minutes ago</div>
</div>
<div class="dropdown-notification-arrow">
<i class="fa fa-chevron-right"></i>
</div>
</a>
<a href="#" class="dropdown-notification-item">
<div class="dropdown-notification-icon">
<img src="assets/img/icon/paypal.svg" width="26px" alt="" />
</div>
<div class="dropdown-notification-info">
<div class="title">Paypal payment method has been enabled for your store</div>
<div class="time">10 minutes ago</div>
</div>
<div class="dropdown-notification-arrow">
<i class="fa fa-chevron-right"></i>
</div>
</a>
<div class="p-2 text-center mb-n1">
<a href="#" class="text-gray-800 text-decoration-none">See all</a>
</div>
</div>
</div> -->
<div class="menu-item dropdown">
<a href="#" data-toggle="dropdown" data-display="static" class="menu-link">
<div class="menu-text"><span class="__cf_email__" data-cfemail="9ceff9fdf2e8f4f9f1f9dcfbf1fdf5f0b2fff3f1">Connecté sous le nom de <div style="color:#339CFF"><?php echo $compte1['nom']; ?></div></span></div>
</a>
<div class="dropdown-menu dropdown-menu-right mr-lg-3">
<a class="dropdown-item d-flex align-items-center" href="#">Edit Profile <i class="fa fa-user-circle fa-fw ml-auto text-gray-400 f-s-16"></i></a>
<a class="dropdown-item d-flex align-items-center" href="#">Inbox <i class="fa fa-envelope fa-fw ml-auto text-gray-400 f-s-16"></i></a>
<a class="dropdown-item d-flex align-items-center" href="#">Calendar <i class="fa fa-calendar-alt fa-fw ml-auto text-gray-400 f-s-16"></i></a>
<a class="dropdown-item d-flex align-items-center" href="#">Setting <i class="fa fa-wrench fa-fw ml-auto text-gray-400 f-s-16"></i></a>
<div class="dropdown-divider"></div>
<a class="dropdown-item d-flex align-items-center" href="#">Log Out <i class="fa fa-toggle-off fa-fw ml-auto text-gray-400 f-s-16"></i></a>
</div>
</div>
</div>

</header>


<sidebar id="sidebar" class="app-sidebar">

<div class="app-sidebar-content" data-scrollbar="true" data-height="100%">

<div class="menu">
<div class="menu-header">
	<?php if ($compte1['rank'] == 1){ print "Locataire"; } elseif($compte1['rank'] == 2) { print "Bailleur";
	} elseif($compte1['rank'] == 3) { print "Ressources humaines";
	} elseif($compte1['rank'] == 4) { print "Comptable";
	} elseif($compte1['rank'] == 5) { print "Courtier";
	} elseif($compte1['rank'] == 6) { print "Secrétaire";
	} elseif($compte1['rank'] == 7) { print "Administrateur"; }
		 ?>
</div>
<?php if($compte1['rank'] == 7) { ?>
<?php if($admin == "main") {  ?>
<div class="menu-item active">
<a href="index" class="menu-link">
<span class="menu-icon"><i class="fa fa-laptop"></i></span>
<span class="menu-text">Tableau de bord</span>
</a>
</div>
<?php } else {  ?>
	<div class="menu-item">
	<a href="index" class="menu-link">
	<span class="menu-icon"><i class="fa fa-laptop"></i></span>
	<span class="menu-text">Tableau de bord</span>
	</a>
	</div>
<?php } ?>
<?php } else { ?>
	<?php if($admin == "main") {  ?>
	<div class="menu-item active">
	<a href="accueil" class="menu-link">
	<span class="menu-icon"><i class="fa fa-laptop"></i></span>
	<span class="menu-text">Accueil espace de travail</span>
	</a>
	</div>
	<?php } else {  ?>
		<div class="menu-item">
		<a href="accueil" class="menu-link">
		<span class="menu-icon"><i class="fa fa-laptop"></i></span>
		<span class="menu-text">Accueil espace de travail</span>
		</a>
		</div>
	<?php } ?>
<?php } ?>
	<?php if($compte1['rank'] == 7) { ?>
<?php if($admin == "users") {  ?>
<div class="menu-item active">
<a href="users?w&p&user=none" class="menu-link">
<span class="menu-icon"><i class="fa fa-user-circle"></i></span>
<span class="menu-text">Gestion des utilisateurs</span>
</a>
</div>
<?php } else {  ?>
	<div class="menu-item">
	<a href="users?w&p&user=none" class="menu-link">
	<span class="menu-icon"><i class="fa fa-user-circle"></i></span>
	<span class="menu-text">Gestion des utilisateurs</span>
	</a>
	</div>
<?php } } ?>

	<?php if($compte1['rank'] >= 5) { ?>
			<?php if($admin == "rdv") { ?>
<div class="menu-item has-sub active">
<a href="#" class="menu-link">
<span class="menu-icon"><i class="fa fa-calendar"></i></span>
<span class="menu-text">Gestion des rendez-vous</span>
<span class="menu-caret"><b class="caret"></b></span>
</a>
<div class="menu-submenu">
<div class="menu-item">
<a href="enregistrer_rdv" class="menu-link">
<span class="menu-text">Enregistrer un rdv</span>
</a>
</div>
<div class="menu-item">
<a href="demande_rdv?p&w" class="menu-link">
<span class="menu-text">Voir les demandes de rdv</span>
</a>
</div>
<div class="menu-item">
<a href="rdv?p&w" class="menu-link">
<span class="menu-text">Voir les rendez-vous prévus</span>
</a>
</div>
<!-- <div class="menu-item">
<a href="ui_card.html" class="menu-link">
<span class="menu-text">Accèder à mes chiffres de vente</span>
</a>
</div> -->
</div>
</div>
<?php } else { ?>

	<div class="menu-item has-sub">
	<a href="#" class="menu-link">
	<span class="menu-icon"><i class="fa fa-calendar"></i></span>
	<span class="menu-text">Gestion des rendez-vous</span>
	<span class="menu-caret"><b class="caret"></b></span>
	</a>
	<div class="menu-submenu">
	<div class="menu-item">
	<a href="enregistrer_rdv" class="menu-link">
	<span class="menu-text">Enregistrer un rdv</span>
	</a>
	</div>
	<div class="menu-item">
	<a href="demande_rdv?p&w" class="menu-link">
	<span class="menu-text">Voir les demandes de rdv</span>
	</a>
	</div>
	<div class="menu-item">
	<a href="rdv?p&w" class="menu-link">
	<span class="menu-text">Voir les rendez-vous prévus</span>
	</a>
	</div>
	<!-- <div class="menu-item">
	<a href="ui_card.html" class="menu-link">
	<span class="menu-text">Accèder à mes chiffres de vente</span>
	</a>
	</div> -->
	</div>
	</div>

<?php } } ?>


		<?php if($compte1['rank']>= 6) { ?>
	<?php if($admin == "contrat") {  ?>
	<div class="menu-item has-sub active">
	<a href="#" class="menu-link">
	<span class="menu-icon"><i class="fa fa-file-alt"></i></span>
	<span class="menu-text">Gestion des contrats</span>
	<span class="menu-caret"><b class="caret"></b></span>
	</a>

	<div class="menu-submenu">
			<div class="menu-item">
		<a href="ajout_contrat" class="menu-link">
		<span class="menu-text">Nouveau contrat</span>
		</a>
		</div>
	<div class="menu-item">
	<a href="contrat" class="menu-link">
	<span class="menu-text">Voir les contrats</span>
	</a>
	</div>
	</div>
	</div>
	<?php } else {  ?>
		<div class="menu-item has-sub">
		<a href="#" class="menu-link">
		<span class="menu-icon"><i class="fa fa-file-alt"></i></span>
		<span class="menu-text">Gestion des contrats</span>
		<span class="menu-caret"><b class="caret"></b></span>
		</a>

		<div class="menu-submenu">
				<div class="menu-item">
			<a href="ajout_contrat" class="menu-link">
			<span class="menu-text">Nouveau contrat</span>
			</a>
			</div>
		<div class="menu-item">
		<a href="contrat" class="menu-link">
		<span class="menu-text">Voir les contrats</span>
		</a>
		</div>
		</div>
		</div>
	<?php } } ?>


	<?php if($compte1['rank'] ==  4 OR $compte1['rank'] == 7) { ?>
<?php if($admin == "loc") {  ?>
<div class="menu-item has-sub active">
<a href="#" class="menu-link">
<span class="menu-icon"><i class="fa fa-money-bill"></i></span>
<span class="menu-text">Gestion des paiements</span>
<span class="menu-caret"><b class="caret"></b></span>
</a>

<div class="menu-submenu">
		<div class="menu-item">
	<a href="locataires" class="menu-link">
	<span class="menu-text">Voir la liste des locataires</span>
	</a>
	</div>
<div class="menu-item">
<a href="validPay?p&w&u" class="menu-link">
<span class="menu-text">Vérifier et confirmer les paiements des logements</span>
</a>
</div>
<div class="menu-item">
<a href="vPaySal?p&w" class="menu-link">
<span class="menu-text">Vérifier et valider les paiements des salariés</span>
</a>
</div>
<div class="menu-item">
<a href="pay" class="menu-link">
<span class="menu-text">Voir les salaires payés</span>
</a>
</div>
</div>
</div>
<?php } else {  ?>
	<div class="menu-item has-sub">
	<a href="#" class="menu-link">
	<span class="menu-icon"><i class="fa fa-calendar"></i></span>
	<span class="menu-text">Gestion des paiements</span>
	<span class="menu-caret"><b class="caret"></b></span>
	</a>
	<div class="menu-submenu">
		<div class="menu-item">
		<a href="locataires" class="menu-link">
		<span class="menu-text">Voir la liste des locataires</span>
		</a>
		</div>
	<div class="menu-item">
	<a href="validPay?p&w&u" class="menu-link">
	<span class="menu-text">Vérifier et confirmer les paiements des logements</span>
	</a>
	</div>
	<div class="menu-item">
	<a href="vPaySal?p&w" class="menu-link">
	<span class="menu-text">Vérifier et valider les paiements des salariés</span>
	</a>
	</div>
	<div class="menu-item">
	<a href="pay" class="menu-link">
	<span class="menu-text">Voir les salaires payés</span>
	</a>
	</div>
	</div>
	</div>
<?php } } ?>

	<?php if($compte1['rank'] ==  4 OR $compte1['rank'] == 7) { ?>
		<?php if($admin == "chiffre") {  ?>
		<div class="menu-item active">
		<a href="reclamation?p" class="menu-link">
		<span class="menu-icon"><i class="fa fa-envelope"></i></span>
		<span class="menu-text">Gestion des réclamations</span>
		</a>
		</div>
		<?php } else {  ?>
			<div class="menu-item">
			<a href="reclamation?p" class="menu-link">
			<span class="menu-icon"><i class="fa fa-envelope"></i></span>
			<span class="menu-text">Gestion des réclamations</span>
			</a>
			</div>
		<?php } } ?>



		<?php if($compte1['rank']>= 6) { ?>
	<?php if($admin == "logement") {  ?>
	<div class="menu-item has-sub active">
	<a href="#" class="menu-link">
	<span class="menu-icon"><i class="fa fa-building"></i></span>
	<span class="menu-text">Gestion des logements</span>
	<span class="menu-caret"><b class="caret"></b></span>
	</a>

	<div class="menu-submenu">
			<div class="menu-item">
		<a href="ajout_logement" class="menu-link">
		<span class="menu-text">Ajouter un logement</span>
		</a>
		</div>
	<div class="menu-item">
	<a href="logement?w&user=none" class="menu-link">
	<span class="menu-text">Voir les logements</span>
	</a>
	</div>
	</div>
	</div>
	<?php } else {  ?>
		<div class="menu-item has-sub">
		<a href="#" class="menu-link">
		<span class="menu-icon"><i class="fa fa-building"></i></span>
		<span class="menu-text">Gestion des logements</span>
		<span class="menu-caret"><b class="caret"></b></span>
		</a>

		<div class="menu-submenu">
				<div class="menu-item">
			<a href="ajout_logement" class="menu-link">
			<span class="menu-text">Ajouter un logement</span>
			</a>
			</div>
		<div class="menu-item">
		<a href="logement?w&user=none" class="menu-link">
		<span class="menu-text">Voir les logements</span>
		</a>
		</div>
		</div>
		</div>
	<?php } } ?>

	<?php if($compte1['rank'] == 5) { ?>
<?php if($admin == "chiffre") {  ?>
<div class="menu-item active">
<a href="chiffre" class="menu-link">
<span class="menu-icon"><i class="fa fa-laptop"></i></span>
<span class="menu-text">Afficher mes chiffres de vente</span>
</a>
</div>
<?php } else {  ?>
	<div class="menu-item">
	<a href="chiffre" class="menu-link">
	<span class="menu-icon"><i class="fa fa-laptop"></i></span>
	<span class="menu-text">Afficher mes chiffres de vente</span>
	</a>
	</div>
<?php } } ?>

<?php if($compte1['rank'] == 3) { ?>
<?php if($admin == "salaire") {  ?>
<div class="menu-item active">
<a href="salaire" class="menu-link">
<span class="menu-icon"><i class="fa fa-money-bill"></i></span>
<span class="menu-text">Calcul des salaires</span>
</a>
</div>
<?php } else {  ?>
<div class="menu-item">
<a href="salaire" class="menu-link">
<span class="menu-icon"><i class="fa fa-money-bill"></i></span>
<span class="menu-text">Calcul des salaires</span>
</a>
</div>
<?php } } ?>

<div class="p-3 px-4 mt-auto hide-on-minified">
<a href="logout" class="btn btn-block btn-secondary font-weight-600 rounded-pill">
<i class="fa fa-sign-out"></i> Déconnexion
</a>
</div>
</div>

</div>


<button class="app-sidebar-mobile-backdrop" data-dismiss="sidebar-mobile"></button>

</sidebar>
