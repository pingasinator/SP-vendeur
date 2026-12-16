<?php
/* Smarty version 4.5.5, created on 2026-12-16 13:14:04
  from 'C:\laragon\www\SP-vendeur\mvc-sp\mod_profil\vue\profilModificationFicheVue.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6b228e9c6b3341_18280339',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ecaa2c34ebcecc4870a1c0fb499aa6033c0fcd4e' => 
    array (
      0 => 'C:\\laragon\\www\\SP-vendeur\\mvc-sp\\mod_profil\\vue\\profilModificationFicheVue.tpl',
      1 => 1797426794,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:public/left.tpl' => 1,
    'file:public/header.tpl' => 1,
  ),
),false)) {
function content_6b228e9c6b3341_18280339 (Smarty_Internal_Template $_smarty_tpl) {
?><!doctype html>
<!--[if lt IE 7]>
<html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>
<html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>
<html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js" lang=""> <!--<![endif]-->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Séraphin PARYS - <?php echo $_smarty_tpl->tpl_vars['titrePage']->value;?>
</title>
    <meta name="description" content="<?php echo $_smarty_tpl->tpl_vars['titrePage']->value;?>
">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="apple-icon.png">
    <link rel="shortcut icon" href="public/favicon.ico">

    <link rel="stylesheet" href="public/assets/css/normalize.css">
    <link rel="stylesheet" href="public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="public/assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="public/assets/css/themify-icons.css">
    <link rel="stylesheet" href="public/assets/css/flag-icon.min.css">
    <link rel="stylesheet" href="public/assets/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="public/assets/css/lib/datatable/dataTables.bootstrap.min.css">
    <!-- <link rel="stylesheet" href="template/assets/css/bootstrap-select.less"> -->
    <link rel="stylesheet" href="public/assets/scss/style.css">
    <link href="public/assets/css/lib/vector-map/jqvmap.min.css" rel="stylesheet">

    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>

    <!-- <?php echo '<script'; ?>
 type="text/javascript" src="https://cdn.jsdelivr.net/html5shiv/3.7.3/html5shiv.min.js"><?php echo '</script'; ?>
> -->

</head>
<body>


<!-- Left Panel -->


<?php $_smarty_tpl->_subTemplateRender('file:public/left.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

<!-- FIN : Left Panel -->


<!-- Right Panel -->

<div id="right-panel" class="right-panel">

    <!--Header -->

    <?php $_smarty_tpl->_subTemplateRender('file:public/header.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>

    <!-- FIN : header -->


    <div class="breadcrumbs">
        <div class="col-sm-4">
            <div class="page-header float-left">
                <div class="page-title">
                    <h1><?php echo $_smarty_tpl->tpl_vars['slogan']->value;?>
</h1>
                </div>
            </div>
        </div>
        <div class="col-sm-8">
            <div class="page-header float-right">
                <div class="page-title">
                    <ol class="breadcrumb text-right">
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="index.php?gestion=produit">Produits</a></li>
                        <li class="active"><?php echo $_smarty_tpl->tpl_vars['titrePage']->value;?>
</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content mt-3">
        <div class="animated fadeIn">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header"><strong><?php echo $_smarty_tpl->tpl_vars['titrePage']->value;?>
</strong></div>
                        <form action="index.php" method="POST">

                            <input type="hidden" name="gestion" value="profil">

                            <div class="card-body">
                                <div class="form-group">
                                    <label for="codev" class="">Codev :</label>
                                    <input
                                            type="text"
                                            id="codev"
                                            name="codev"
                                            class="form-control"
                                            readonly
                                            value="<?php echo $_smarty_tpl->tpl_vars['unProfil']->value->getCodev();?>
">
                                </div>
                                <div class="form-group">
                                    <label for="nom" class="">Nom :</label>
                                    <input
                                            type="text"
                                            id="nom"
                                            name="nom"
                                            class="form-control"
                                            readonly
                                            value="<?php echo $_smarty_tpl->tpl_vars['unProfil']->value->getNom();?>
">
                                </div>
                                <div class="form-group">
                                    <label for="prenom" class="">Prénom :</label>
                                    <input
                                            type="text"
                                            id="prenom"
                                            name="prenom"
                                            class="form-control"
                                            readonly
                                            value="<?php echo $_smarty_tpl->tpl_vars['unProfil']->value->getPrenom();?>
">
                                </div>
                                <div class="form-group">
                                    <label for="telephone" class="">Téléphone : </label>
                                    <input
                                            type="text"
                                            id="telephone"
                                            name="telephone"
                                            class="form-control"
                                            value="<?php echo $_smarty_tpl->tpl_vars['unProfil']->value->getTelephone();?>
">

                                </div>
                                <div class="form-group">
                                    <label for="adresse" class="">Adresse :</label>
                                    <input
                                            type="text"
                                            id="adresse"
                                            name="adresse"
                                            class="form-control"
                                            value="<?php echo $_smarty_tpl->tpl_vars['unProfil']->value->getAdresse();?>
">

                                </div>
                                <div class="form-group">
                                    <label for="ville" class="">Ville : </label>
                                    <input
                                            type="text"
                                            id="ville"
                                            name="ville"
                                            class="form-control"
                                            value="<?php echo $_smarty_tpl->tpl_vars['unProfil']->value->getVille();?>
">

                                </div>
                                <div class="form-group">
                                    <label for="cp" class="">Code postal : </label>
                                    <input
                                            type="text"
                                            id="cp"
                                            name="cp"
                                            class="form-control"
                                            value="<?php echo $_smarty_tpl->tpl_vars['unProfil']->value->getCP();?>
">

                                </div>
                            </div>

                            <div class="card-body">
                                <div class="col-md-6">
                                    <input type="button"
                                           class="btn btn-submit"
                                           value="Retour"
                                           onclick="location.href='index.php'">
                                </div>
                                <div class="col-md-6">
                                    <input type="hidden" name="gestion" value="profil">
                                    <input type="hidden" name="action" value="form_valider_mofication">
                                    <input type="hidden" name="reference" value="<?php echo $_smarty_tpl->tpl_vars['unProfil']->value->getCodev();?>
">
                                    <input type="submit" class="btn btn-submit" value="Valider">
                                </div>
                                <br>
                            </div>

                        </form>
                    </div>

                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header"><strong>Mot de passe :</strong></div>
                        <form action="index.php" method="POST">

                            <input type="hidden" name="gestion" value="profil">

                            <div class="card-body">
                                <?php if ($_smarty_tpl->tpl_vars['errorMessage']->value != '') {?>
                                    <div class="alert alert-danger"><?php echo $_smarty_tpl->tpl_vars['errorMessage']->value;?>
</div>
                                <?php }?>

                                <div class="form-group">
                                    <label for="password" class="">Mot de passe :</label>
                                    <input type="password" id="password" name="password" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="newPassword" class="">Nouveau mot de passe :</label>
                                    <input
                                            type="password"
                                            id="newPassword"
                                            name="newPassword"
                                            class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="confirmNewPassword" class="">Confirmation du nouveau mot de passe :</label>
                                    <input
                                            type="password"
                                            id="confirmNewPassword"
                                            name="confirmNewPassword"
                                            class="form-control">
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="col-md-6">
                                    <input type="button"
                                           class="btn btn-submit"
                                           value="Retour"
                                           onclick="location.href='index.php'">
                                </div>
                                <div class="col-md-6">
                                    <input type="hidden" name="gestion" value="profil">
                                    <input type="hidden" name="action" value="form_valider_modifier_mot_de_passe">
                                    <input type="hidden" name="codev" value="<?php echo $_smarty_tpl->tpl_vars['unProfil']->value->getCodev();?>
">
                                    <input type="submit" class="btn btn-submit" value="Valider">
                                </div>
                                <br>
                            </div>

                        </form>
                    </div>
                    <div class="card">
                        <div class="card-header"><strong>Statistiques :</strong></div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="codev" class="">Montant total de mes ventes :</label>
                                <input
                                        type="text"
                                        id="codev"
                                        name="codev"
                                        class="form-control"
                                        readonly
                                        value="<?php echo $_smarty_tpl->tpl_vars['unProfil']->value->getVentes();?>
€">
                            </div>
                        </div>
                    </div>
                </div>

            </div><!-- .animated -->
        </div><!-- .content -->


    </div><!-- /#right-panel -->

    <!-- Right Panel -->
    <?php echo '<script'; ?>
 src="public/assets/js/vendor/jquery-2.1.4.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="public/assets/js/plugins.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="public/assets/js/main.js"><?php echo '</script'; ?>
>


    <?php echo '<script'; ?>
 src="public/assets/js/lib/data-table/datatables.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="public/assets/js/lib/data-table/dataTables.bootstrap.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="public/assets/js/lib/data-table/dataTables.buttons.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="public/assets/js/lib/data-table/buttons.bootstrap.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="public/assets/js/lib/data-table/jszip.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="public/assets/js/lib/data-table/pdfmake.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="public/assets/js/lib/data-table/vfs_fonts.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="public/assets/js/lib/data-table/buttons.html5.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="public/assets/js/lib/data-table/buttons.print.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="public/assets/js/lib/data-table/buttons.colVis.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 src="public/assets/js/lib/data-table/datatables-init.js"><?php echo '</script'; ?>
>


    <?php echo '<script'; ?>
 type="text/javascript">
        $(document).ready(function () {
            $('#bootstrap-data-table-export').DataTable();
        });
    <?php echo '</script'; ?>
>

</body>
</html>
<?php }
}
