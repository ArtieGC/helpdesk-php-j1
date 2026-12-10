<?php
namespace App\Entities;

use App\Entities\User;
use App\Entities\Comment;
use InvalidArgumentException;
use App\Contract\NotifiableInterface;

class Ticket implements NotifiableInterface {
 
    private int $id = 0;
    private string $title = "";
    private string $description = "";
    private string $priority = "normale";
    private string $status = "ouvert" ;
 
    // [AJOUT TP2] relations avec les autres objets
    private User $creator;
    private ?User $assignedTechnician = null;
    private array $comments = [];
 
    public function __construct(
        int $id,
        string $title,
        string $description,
        User $creator, // [AJOUT TP2] le créateur est obligatoire
        string $priority = "normale",
        string $status = "ouvert"
 
    ){
 
                if (trim($title) === "") {
            $title = "Sans titre";
        }
        if (trim($description) === "") {
            $description = "Aucune description";
        }
        if (trim($priority) === "") {
            $priority = "normale";
        }
        if (trim($status) === "") {
            $status = "ouvert";
        }
 
        $this->id = $id;
        $this->changeTitle($title);
        $this->description = $description;
        $this->creator = $creator; // [AJOUT TP2]
        $this->changePriority($priority);
        $this->close($status);
    }
 
 
 
    public function display() : void
    {
        echo $this->id. " | " .
        $this->title. " | " .
        $this->description. " | " .
        $this->priority. " | " .
        $this->status. "\n";
 
        // [AJOUT TP2] affichage des relations
        echo "Créateur : " . $this->creator->getFullName() . "\n";
 
        if ($this->assignedTechnician === null) {
            echo "Technicien : aucun\n";
        } else {
            echo "Technicien : " . $this->assignedTechnician->getFullName() . "\n";
        }
 
        foreach ($this->comments as $comment) {
            echo "- " . $comment->getAuthor()->getFullName() . " : " . $comment->getContent() . "\n";
        }
    }
 
    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === "") {
            throw new InvalidArgumentException("Le titre ne peut pas être vide.");
        }
 
        $this->title = $newTitle;
    }
 
 
    public function changePriority(string $priority): void
    {
        $allowedPriorities = [
            "basse",
            "normale",
            "haute",
            "critique"
        ];
 
        if (!in_array($priority, $allowedPriorities, true)) {
            throw new InvalidArgumentException("Priorité invalide.");
        }
 
        $this->priority = $priority;
    }
 
    public function close(string $status = "ferme") : void
    {
        $allowedStatus = [
            "ouvert",
            "en_cours",
            "ferme"
        ];
 
        if (!in_array($status, $allowedStatus, true)) {
            throw new InvalidArgumentException("Statut invalide.");
        }
 
        $this->status = $status;
    }
 
    public function getId() : int
    {
        return $this->id;
    }
 
    public function getTitle(): string
    {
        return $this->title;
    }
 
    public function getDescription(): string
    {
        return $this->description;
    }
 
    public function getPriority(): string
    {
        return $this->priority;
    }
 
    public function getStatus(): string
    {
        return $this->status;
    }

    public function getNotificationMessage(): string
    {
        return "Le ticket #" . $this->id . " \"" . $this->title . "\" est actuellement " . $this->status . ".";
    }

    public function getCreator(): User
    {
        return $this->creator;
    }
 
    public function assignTo(User $technician): void
    {
        $this->assignedTechnician = $technician;
    }
 
    public function getAssignedTechnician(): ?User
    {
        return $this->assignedTechnician;
    }
 
    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }
 
    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
    }
 
    public function getComments(): array
    {
        return $this->comments;
    }
 
 
};
 
?>
 