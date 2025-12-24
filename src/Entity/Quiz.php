<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity]
class Quiz
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length:255)]
    private string $title;

    #[ORM\OneToMany(mappedBy:'quiz', targetEntity: Question::class, cascade:['persist','remove'])]
    private Collection $questions;
}
