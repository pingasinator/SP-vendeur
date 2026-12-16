<?php

/**
 * Class AccueilVue
 * Classe gérant le mappage php <=> html à l'aide PROCHAINEMENT (!!) du moteur de template smarty
 */
class AccueilVue extends Vue
{
    public function genererAffichageListe(){

        $this->tpl->assign('login', $_SESSION['login']);

        $this->tpl->assign('tabBord', 'ICI MON TABLEAU DE BORD CF. ' . $_SESSION['login']);

        $this->tpl->display('mod_accueil/vue/accueilVue.tpl');

    }
}
