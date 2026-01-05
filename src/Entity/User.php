<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use App\Entity\Course;


#[ORM\Entity]
#[ORM\Table(name: "user")]
#[ORM\InheritanceType("JOINED")]
#[ORM\DiscriminatorColumn(name: "discriminator", type: "string")]
#[ORM\DiscriminatorMap([
    "student" => Student::class,
    "teacher" => Teacher::class,
    "admin"   => Admin::class
])]
#[UniqueEntity(
    fields: ['email'],
    message: 'This email is already used.'
)]

abstract class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\ManyToMany(targetEntity: Course::class)]
    #[ORM\JoinTable(name: 'student_favorite_course')]
    private Collection $favoriteCourses;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: "integer")]
    protected ?int $id = null;


    #[ORM\Column(type: "string", length: 180, unique: true)]
    protected ?string $email = null;


    #[ORM\Column(type: "json")]
    protected array $roles = [];

    #[ORM\Column(type: "string")]
    protected ?string $password = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    protected ?string $firstName = null;

    #[ORM\Column(type: "string", length: 255, nullable: true)]
    protected ?string $lastName = null;

    #[ORM\Column(type: "boolean")]
    protected bool $isVerified = false;

    #[ORM\OneToMany(mappedBy: 'createdBy', targetEntity: Course::class)]
    protected Collection $coursesCreated;

    #[ORM\ManyToMany(targetEntity: Course::class, inversedBy: 'students')]
    #[ORM\JoinTable(name: 'student_course')]
    protected Collection $courses;
    #[ORM\ManyToMany(targetEntity: Course::class, mappedBy: 'assignedTeachers')]
    private Collection $assignedCourses;

    public function __construct()
    {
        $this->coursesCreated = new ArrayCollection();
        $this->courses = new ArrayCollection();
        $this->favoriteCourses = new ArrayCollection();
        $this->assignedCourses = new ArrayCollection();
    }

    /**
     * @return Collection<int, Course>
     */
    public function getAssignedCourses(): Collection
    {
        return $this->assignedCourses;
    }

    /**
     * @return Collection<int, Course>
     */
    public function getCoursesCreated(): Collection
    {
        return $this->coursesCreated;
    }

    public function addCourseCreated(Course $course): static
    {
        if (!$this->coursesCreated->contains($course)) {
            $this->coursesCreated->add($course);
            $course->setCreatedBy($this);
        }
        return $this;
    }

    public function removeCourseCreated(Course $course): static
    {
        if ($this->coursesCreated->removeElement($course)) {
            if ($course->getCreatedBy() === $this) {
                $course->setCreatedBy(null);
            }
        }
        return $this;
    }

    /**
     * Cours auxquels l'utilisateur est INSCRIT
     *
     * @return Collection<int, Course>
     */
    public function getCourses(): Collection
    {
        return $this->courses;
    }

    public function addCourse(Course $course): self
    {
        if (!$this->courses->contains($course)) {
            $this->courses[] = $course;
        }

        return $this;
    }

    public function removeCourse(Course $course): self
    {
        $this->courses->removeElement($course);

        return $this;
    }



    /**
     * @return Collection<int, Course>
     */
    public function getFavoriteCourses(): Collection
    {
        return $this->favoriteCourses;
    }

    public function addFavoriteCourse(Course $course): self
    {
        if (!$this->favoriteCourses->contains($course)) {
            $this->favoriteCourses[] = $course;
        }

        return $this;
    }

    public function removeFavoriteCourse(Course $course): self
    {
        $this->favoriteCourses->removeElement($course);

        return $this;
    }

    // --- getters & setters ---
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }
    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';
        return array_unique($roles);
    }
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;
        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }
    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function eraseCredentials(): void {}

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }
    public function setFirstName(?string $firstName): static
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }
    public function setLastName(?string $lastName): static
    {
        $this->lastName = $lastName;
        return $this;
    }

    public function isVerified(): bool
    {
        return $this->isVerified;
    }
    public function setIsVerified(bool $isVerified): static
    {
        $this->isVerified = $isVerified;
        return $this;
    }
}
