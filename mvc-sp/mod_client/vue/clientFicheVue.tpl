<!doctype html>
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
    <title>Séraphin PARYS - {$titrePage}</title>
    <meta name="description" content="{$titrePage}">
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

    <!-- <script type="text/javascript" src="https://cdn.jsdelivr.net/html5shiv/3.7.3/html5shiv.min.js"></script> -->

</head>
<body>


<!-- Left Panel -->


{include file='public/left.tpl'}

<!-- FIN : Left Panel -->


<!-- Right Panel -->

<div id="right-panel" class="right-panel">

    <!--Header -->

    {include file='public/header.tpl'}

    <!-- FIN : header -->


    <div class="breadcrumbs">
        <div class="col-sm-4">
            <div class="page-header float-left">
                <div class="page-title">
                    <h1>LE SLOGAN SPARYS !</h1>
                </div>
            </div>
        </div>
        <div class="col-sm-8">
            <div class="page-header float-right">
                <div class="page-title">
                    <ol class="breadcrumb text-right">
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="index.php?gestion=client">Clients</a></li>
                        <li class="active">{$titrePage}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content mt-3">
        {if $messageErreur neq ''}
            <div class="alert alert-danger">{$messageErreur}</div>
        {/if}
        {if $messageSuccess neq ''}
            <div class="alert alert-success">{$messageSuccess}</div>
        {/if}
        <div class="animated fadeIn">

            <div class="row">

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header"><strong>{$titrePage}</strong></div>
                        <form action="index.php" method="post">

                            <input type="hidden" name="gestion" value="client">

                            {if $action eq 'form_ajouter'}
                                <input type="hidden" name="action" value="form_valider_ajout">
                            {elseif $action eq 'form_modifier'}
                                <input type="hidden" name="action" value="form_valider_modification">
                            {/if}


                            <div class="card-body">
                                <div class="form-group">
                                    {if $action == 'form_consulter' || $action == 'form_modifier'}
                                        <label for="codec" class="">Code Client :</label>
                                        <input
                                                type="text"
                                                id="codec"
                                                name="codec"
                                                class="form-control"
                                                {$codecReadonly}
                                                value="{$unClient->getCodec()}">
                                    {/if}


                                </div>
                                <div class="form-group">
                                    <label for="nom" class="">Nom et Prénom :</label>
                                    <input
                                            type="text"
                                            id="nom"
                                            name="nom"
                                            class="form-control"
                                            {$readonly}
                                            value="{$unClient->getNom()}">

                                </div>
                                <div class="form-group">
                                    <label for="adresse" class="">Adresse : </label>
                                    <input
                                            type="text"
                                            id="adresse"
                                            name="adresse"
                                            class="form-control"
                                            {$readonly}
                                            value="{$unClient->getAdresse()}">

                                </div>
                                <div class="form-group">
                                    <label for="cp" class="">Code Postal : </label>
                                    <input
                                            type="text"
                                            id="cp"
                                            name="cp"
                                            class="form-control"
                                            {$readonly}
                                            value="{$unClient->getCp()}">

                                </div>
                                <div class="form-group">
                                    <label for="ville" class="">Ville : </label>
                                    <input
                                            type="text"
                                            id="ville"
                                            name="ville"
                                            class="form-control"
                                            {$readonly}
                                            value="{$unClient->getVille()}">

                                </div>
                                <div class="form-group">
                                    <label for="telephone" class="">Téléphone : </label>
                                    <input
                                            type="text"
                                            id="telephone"
                                            name="telephone"
                                            class="form-control"
                                            {$readonly}
                                            value="{$unClient->getTelephone()}">

                                </div>

                                {if $action eq 'form_modifier' or $action eq 'form_consulter'}
                                    <div class="form-group">
                                        <label for="actif" class="">Actif : </label>
                                        <input
                                                type="checkbox"
                                                id="actif"
                                                name="actif"
                                                class="checkbox"
                                                {if $readonly !== ""}
                                                    disabled
                                                {/if}
                                                {if $unClient->getActif()}
                                                    checked
                                                {/if}
                                        />
                                    </div>
                                    <div class="form-group">
                                        <label for="email" class="">Email : </label>
                                        <input
                                                type="text"
                                                id="email"
                                                name="email"
                                                class="form-control"
                                                {$readonly}
                                                value="{$unClient->getEmail()}">
                                    </div>
                                    {if $action eq 'form_modifier'}
                                        <div class="form-group">
                                            <input type="hidden" id="mot_de_passe" name="mot_de_passe" value="{$unClient->getMot_de_passe()}"/>
                                            <label for="mot_de_passe_defaut" class="">Mot de passe par défaut : </label>
                                            <input
                                                    type="password"
                                                    id="mot_de_passe_defaut"
                                                    name="mot_de_passe_defaut"
                                                    class="form-control"
                                                    {$readonly}
                                                    value="">
                                        </div>
                                    {/if}

                                {/if}

                            </div>
                            <div class="card-body">
                                <div class="col-md-6">
                                    <input type="button"
                                           class="btn btn-submit"
                                           value="Retour"
                                           onclick="location.href='index.php?gestion=client'">
                                </div>
                                <div class="col-md-6">
                                    {if $action eq 'form_ajouter' || $action eq 'form_modifier'}
                                        <input type="submit" class="btn btn-submit" value="Valider">

                                    {else}
                                        <input type="hidden" name="gestion" value="client">
                                        <input type="hidden" name="codec" value="{$unClient->getCodec()}">
                                        {if $action eq 'form_supprimer'}
                                            <input type="hidden" name="action" value="form_valider_suppression">
                                            <input type="submit" class="btn btn-submit" value="Supprimer">
                                        {else}
                                            <input type="hidden" name="action" value="form_modifier">
                                            <input type="submit" class="btn btn-submit" value="Modifier">
                                        {/if}
                                    {/if}

                                </div>
                                <br>
                            </div>

                        </form>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">

                        <div class="card-header"><strong>Statistiques</strong></div>
                        <div class="card-body">
                            <div class="form-group"><strong>CA réalisé : {$unClient->getStat01()}€ </strong></div>
                            <div class="form-group"><strong>Pourcentage du CA réalisé : {$unClient->getStat02()}%</strong></div>
                            <div class="form-group">
                                <strong>Ses meilleurs achats {* (les 5 articles les plus achetés) *} : </strong>
                                <ul>
                                    {foreach from=$unClient->getTopFive() item=produit}
                                        <li>{$produit['designation']} : {$produit['quantite']}</li>
                                    {/foreach}
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- .animated -->
        </div><!-- .content -->


    </div><!-- /#right-panel -->

    <!-- Right Panel -->
    <script src="public/assets/js/vendor/jquery-2.1.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js"></script>
    <script src="public/assets/js/plugins.js"></script>
    <script src="public/assets/js/main.js"></script>


    <script src="public/assets/js/lib/data-table/datatables.min.js"></script>
    <script src="public/assets/js/lib/data-table/dataTables.bootstrap.min.js"></script>
    <script src="public/assets/js/lib/data-table/dataTables.buttons.min.js"></script>
    <script src="public/assets/js/lib/data-table/buttons.bootstrap.min.js"></script>
    <script src="public/assets/js/lib/data-table/jszip.min.js"></script>
    <script src="public/assets/js/lib/data-table/pdfmake.min.js"></script>
    <script src="public/assets/js/lib/data-table/vfs_fonts.js"></script>
    <script src="public/assets/js/lib/data-table/buttons.html5.min.js"></script>
    <script src="public/assets/js/lib/data-table/buttons.print.min.js"></script>
    <script src="public/assets/js/lib/data-table/buttons.colVis.min.js"></script>
    <script src="public/assets/js/lib/data-table/datatables-init.js"></script>


    <script type="text/javascript">
        $(document).ready(function () {
            $('#bootstrap-data-table-export').DataTable();
        });
    </script>

</body>
</html>
