<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: "student")]
class Student extends User
{
    #[ORM\Column(type: "string", length: 100, nullable: true)]
    private ?string $level = null;

    public function getLevel(): ?string { return $this->level; }
    public function setLevel(?string $level): static { $this->level = $level; return $this; }
}
