<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Entity\Course;

#[ORM\Entity]
class Section
{
    #[ORM\ManyToOne(inversedBy: 'sections')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Course $course = null;



    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $title;

    #[ORM\Column]
    private int $position;

    #[ORM\Column(length: 255)]
    private string $pdfPath;

    #[ORM\ManyToOne(inversedBy: 'sections')]

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private Quiz $quiz;

    public function getCourse(): ?Course
    {
        return $this->course;
    }

    public function setCourse(?Course $course): self
    {
        $this->course = $course;

        return $this;
    }
    public function getTitle(): ?string
{
    return $this->title;
}

public function setTitle(string $title): self
{
    $this->title = $title;
    return $this;
}

public function getposition(): ?string
{
    return $this->position;
}

public function setposition(string $position): self
{
    $this->position = $position;
    return $this;
}

public function getPdfPath(): ?string
{
    return $this->pdfPath;
}

public function setPdfPath(?string $pdfPath): self
{
    $this->pdfPath = $pdfPath;

    return $this;
}


}
