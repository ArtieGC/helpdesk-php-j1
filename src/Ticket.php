<?php
class Ticket {

    private int $id = 0;
    private string $title = "";
    private string $description = "";
    private string $priority = "normale";
    private string $status = "ouvert" ;

    public function __construct(
        int $id,
        string $title,
        string $description,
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


};

?>
