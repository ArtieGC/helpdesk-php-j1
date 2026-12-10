<?php
namespace App\Entities;

use App\Contract\NotifiableInterface;

class Client extends User
{
    public function getRole(): string
    {
        return "Client";
    }
}
?>