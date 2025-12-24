<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
#[ORM\Entity]
class Question
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type:'text')]
    private string $label;

    #[ORM\Column(type:'json')]
    private array $choices;

    #[ORM\Column(length:255)]
    private string $correctAnswer;

    #[ORM\ManyToOne]
    private Quiz $quiz;
}
