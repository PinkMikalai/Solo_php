<?php


class Book {

    //property
    private string $title;
    private string $autor;
    private int $nbnpages;
    
    //construct

    public function __construct(string $title, string $autor, int $nbnpages)
    {
        $this -> title = $title;
        $this -> autor = $autor;
        $this -> nbnpages = $nbnpages;
    }


    // Getters (sans paramètres)
    public function getTitle(): string
    {
        return $this->title;
    }
    
    public function getAutor(): string
    {
        return $this->autor;
    }
    
    public function getNbnpages(): int
    {
        return $this->nbnpages;
    }
    
    // Setter pour nbnpages
    public function setNbnpages(int $nbnpages): void
    {
        if($nbnpages > 0){
            $this->nbnpages = $nbnpages;
        }
    }
            
}


class Vehicle {

    private string $marque;
    private int $vitesseMax;  
    private string $couleur;

    public function __construct(string $marque, int $vitesseMax, string $couleur)
    {
        $this->marque = $marque;
        $this->vitesseMax = $vitesseMax;
        $this->couleur = $couleur;
    }

    public function getMarque(): string
    {
        return $this->marque;
    }
    
    public function getVitesseMax(): int
    {
        return $this->vitesseMax;
    }
    
    public function getCouleur(): string
    {
        return $this->couleur;
    }

    // Setters
    public function setMarque(string $marque): void
    {
        $this->marque = $marque;
    }
    
    public function setVitesseMax(int $vitesseMax): void
    {
        $this->vitesseMax = $vitesseMax;
    }
    
    public function setCouleur(string $couleur): void
    {
        $this->couleur = $couleur;
    }
}

$vehicle1 = new Vehicle("Lada", 99, "Rose");
$livre1 = new Book('L\'histoire de d\'Atif', "Niko", 99);

// Test des getters
var_dump($livre1->getTitle());
var_dump($vehicle1->getMarque());
var_dump($vehicle1->getVitesseMax());
die;