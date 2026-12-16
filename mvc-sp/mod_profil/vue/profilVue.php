<?php

class ProfilVue extends Vue
{
    public function genererAffichageModificationFiche($profil)
    {
        $this->chargementValeurs();

        $this->tpl->assign('titrePage', 'Fiche profil : Modification');

        $this->tpl->assign('unProfil', $profil);

        $this->tpl->assign('errorMessage', Profil::getErrorMessage());

        $this->tpl->display('mod_profil/vue/profilModificationFicheVue.tpl');
    }
}