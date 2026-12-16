<?php

class ClientTable
{

    private $codec = '';
    private $nom = '';
    private $adresse = '';
    private $cp = '';
    private $ville = '';
    private $telephone = '';

    private $email = '';

    private $actif = false;

    private $mot_de_passe = '';

    private static $messageErreur = "";
    private static $messageSuccess= "";

    private $stat01 = 0;
    private $stat02 = 0.0;

    private $topFive = array();

    public function hydrater(array $data)
    {
        foreach ($data as $key => $value) {
            $setter = 'set' . ucfirst($key);
            if (method_exists($this, $setter)) {
                $this->$setter($value);
            }
        }
    }


    public function __construct($data = null){

        if($data != null){

            $this->hydrater($data);
        }
    }


    /***************
     * LES GETTERS
     *************/

    /**
     * @return string
     */
    public function getCodec(): string
    {
        return $this->codec;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getAdresse(): string
    {
        return $this->adresse;
    }

    public function getCp(): string
    {
        return $this->cp;
    }

    public function getVille(): string
    {
        return $this->ville;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public static function getMessageErreur(): string{
        return self::$messageErreur;
    }

    public static function getMessageSuccess(): string{
        return self::$messageSuccess;
    }

    public function getStat01(): int{
        return $this->stat01;
    }

    public function getStat02(): float{
        return $this->stat02;
    }

    public function getTopFive(): array{
        return $this->topFive;
    }

    public function getEmail(): string{
        return $this->email;
    }

    public function getActif(): string{
        return $this->actif;
    }

    public function getMot_de_passe(): string{
        return $this->mot_de_passe;
    }

    /***************
     * LES SETTERS
     *************/

    public function setCodec($codec): void
    {
        $this->codec = $codec;
    }

    public function setNom(string $nom): void
    {
        if(empty($nom) || ctype_space($nom)){
            self::addMessageErreur('Le nom du client est obligatoire. <br>');
        }
        $this->nom = $nom;
    }

    public function setAdresse(string $adresse): void
    {
        $this->adresse = $adresse;
    }

    public function setCp(string $cp): void
    {
        $this->cp = $cp;
        if(empty($cp) || ctype_space($cp)){
            self::addMessageErreur('Le code postal est obligatoire. <br>');
        }
    }

    public function setVille(string $ville): void
    {
        $this->ville = $ville;

        if(empty($ville) || ctype_space($ville)){
            self::addMessageErreur('Le nom de la ville est obligatoire. <br>');
        }
    }

    public function setTelephone(string $telephone): void
    {
        $this->telephone = $telephone;
    }

    public static function setMessageErreur(string $messageErreur): void{
        self::$messageErreur = $messageErreur;
    }


    public static function addMessageErreur(string $messageErreur): void{
        self::$messageErreur .= $messageErreur;
    }

    public static function setMessageSuccess(string $messageSuccess): void{
        self::$messageSuccess = $messageSuccess;
    }

    public function setStat01(int $stat01): void{
        $this->stat01 = $stat01;
    }

    public function setStat02(float $stat02): void{
        $this->stat02 = $stat02;
    }

    public function setEmail($email): void{
        if($email !== null){
            $this->email = $email;
        }else{
            $this->email = '';
        }
    }

    public function setActif(bool $actif): void{
        $this->actif = $actif;
    }

    public function setMot_de_passe($mot_de_passe): void{
        if($mot_de_passe !== null){
            $this->mot_de_passe = $mot_de_passe;
        }else{
            $this->mot_de_passe = "";
        }
    }

    public function setTopFive(array $topFive): void{
        $this->topFive = $topFive;
    }
}
