<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use App\Entity\Course;


#[ORM\Entity]
#[ORM\Table(name: "student")]


class Student extends User
{
    #[ORM\Column(type: "string", length: 100, nullable: true)]
    private ?string $level = null;

    #[ORM\ManyToMany(targetEntity: Course::class, mappedBy: 'students')]
    private Collection $courses;


    public function __construct()
{
    parent::__construct();
    $this->courses = new ArrayCollection();
}


    public function getLevel(): ?string
    {
        return $this->level;
    }
    public function setLevel(?string $level): static
    {
        $this->level = $level;
        return $this;
    }


    /**
 * @return Collection<int, Course>
 */
public function getCourses(): Collection
{
    return $this->courses;
}

public function addCourse(Course $course): static
{
    if (!$this->courses->contains($course)) {
        $this->courses->add($course);
        $course->addStudent($this);
    }
    return $this;
}

public function removeCourse(Course $course): static
{
    if ($this->courses->removeElement($course)) {
        $course->removeStudent($this);
    }
    return $this;
}

}
