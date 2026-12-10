<?php 
namespace App\Entities;

use App\Contract\NotifiableInterface;
use InvalidArgumentException;

abstract class User{
    private int $id;
    private string $firstName;
    private string $lastName;
    private string $mail;

    public function __construct(
        int $id,
        string $firstName,
        string $lastName,
        string $mail
    )

    {
         if (trim($firstName) === '' || trim($lastName) === '') {
            throw new InvalidArgumentException('Le prénom et le nom sont obligatoires.');
        }

        if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Email invalide.');
        }
    
    $this->id = $id;
    $this->firstName = $firstName;
    $this->lastName = $lastName;
    $this->mail = $mail;
    }


    public function getId(): int
    {
        return $this->id;
    }

    public function getFullName(): string
    {
        return $this->firstName . ' ' . $this->lastName;
    }

    public function getEmail(): string
    {
        return $this->mail;
    }

    public function getDisplayName(): string
    {
        return $this->getFullName() . ' | ' . $this->getEmail();
    }

    abstract public function getRole(): string; //J'avoue que ça c'est Claude qui a eu l'idée, mais au moins les enfants de User auront obligatoirement une signature sinon ça marche pas 

}
?>