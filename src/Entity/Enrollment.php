<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Enrollment
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    private Student $student;

    #[ORM\ManyToOne]
    private Course $course;

    #[ORM\Column]
    private int $progress = 0;
}
