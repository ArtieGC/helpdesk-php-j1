<?php
namespace App\Entity;

use App\Entity\User;
use App\Contract\NotifiableInterface;
 
class Comment implements NotifiableInterface
{
    private string $content;
    private User $author;
 
    public function __construct(string $content, User $author)
    {
        if (trim($content) === '') {
            throw new InvalidArgumentException('Le commentaire ne peut pas être vide.');
        }
 
        $this->content = $content;
        $this->author = $author;
    }
 
    public function getNotificationMessage(): string
    {
        return "Nouveau commentaire de " . $this->author->getFullName() . " : " . $this->content;
    }

    public function getContent(): string
    {
        return $this->content;
    }
 
    public function getAuthor(): User
    {
        return $this->author;
    }
}
?>