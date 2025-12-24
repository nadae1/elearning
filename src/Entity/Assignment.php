<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Entity\Course;
use App\Entity\User;

#[ORM\Entity]
class Assignment
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length:255)]
    private string $title;

    #[ORM\Column(type:'text')]
    private string $description;

    #[ORM\ManyToOne]
    private Course $course;

    #[ORM\ManyToOne]
    private User $createdBy;
}
