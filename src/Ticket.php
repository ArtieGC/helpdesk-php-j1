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

    public function changeTitle() : void
    {
        $this->title = "Imprimante hors service";
    }

    public function changePriority() : void
        {
            $this->priority = "Prioritaire";
        }

    public function close() : void
        {
            $this->status = "Close";
        }






};

?>
