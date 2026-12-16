<?php
class ProduitVue extends Vue
{
    public function genererAffichageListe($produits){

        $this->chargementValeurs();

        $this->tpl->assign('titrePage', 'Liste des Produits');

        $this->tpl->assign('listeProduits', $produits);

        $this->tpl->display('mod_produit/vue/produitListeVue.tpl');

    }


    public function genererAffichageFiche($produit){

        $this->chargementValeurs();

        $this->tpl->assign('titrePage', 'Fiche produit : Consultation');

        $this->tpl->assign('unProduit', $produit);

        $this->tpl->display('mod_produit/vue/produitFicheVue.tpl');

    }

    public function genererAffichageSuppressionFiche($produit)
    {
        $this->chargementValeurs();

        $this->tpl->assign('titrePage', 'Fiche produit : Suppression');

        $this->tpl->assign('unProduit', $produit);

        $this->tpl->display('mod_produit/vue/produitSuppressionFicheVue.tpl');
    }

    public function genererAffichageAjoutFiche(){
        $this->chargementValeurs();

        $this->tpl->assign('titrePage', 'Fiche produit : Ajouter');

        $this->tpl->display('mod_produit/vue/produitAjoutFicheVue.tpl');
    }
}