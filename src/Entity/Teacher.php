<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: "teacher")]
class Teacher extends User
{
    #[ORM\Column(type: "string", length: 150, nullable: true)]
    private ?string $speciality = null;

    public function getSpeciality(): ?string
    {
        return $this->speciality;
    }
    public function setSpeciality(?string $speciality): static
    {
        $this->speciality = $speciality;
        return $this;
    }

    public function getRoles(): array
    {
        // Récupère les rôles par défaut du parent
        $roles = parent::getRoles();

        // Ajoute automatiquement le rôle spécifique
        $roles[] = 'ROLE_TEACHER';

        return array_unique($roles);
    }
}
