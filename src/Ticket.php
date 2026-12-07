<?php
class Ticket {

    private string $id = "";
    private string $title = "";
    private string $description = "";
    private string $priority = "normal";
    private string $status = "open" ;

    public function __construct(
        string $id,
        string $title,
        string $description,
        string $priority,
        string $status

    ){
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
    }



    public function display() : string
    {
        return $this->id. " | " .
        $this->title. " | " .
        $this->description. " | " .
        $this->priority. " | " .
        $this->status;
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


    public function close(string $status) : void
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



    public function getId() : string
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
