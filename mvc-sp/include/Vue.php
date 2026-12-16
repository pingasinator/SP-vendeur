<?php

abstract class Vue{

    //Propriété récupérant les paramètres ($_REQUEST fichier index)
    protected $parametre = array(); //tableau

    protected $tpl; // objet de type Smarty (Moteur de templates)

    public function __construct($parametre){
        // initialisation de la propriété $parametre
        $this->parametre = $parametre;

        $this->tpl = new Smarty();

    }

    protected function chargementValeurs(){

        $this->tpl->assign('login', $_SESSION['login']);

        $this->tpl->assign('slogan', 'La divine gourmandise');

        $this->tpl->assign('tabBord', 'ICI MON TABLEAU DE BORD CF. ' . $_SESSION['login']);
    }
}