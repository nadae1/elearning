<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'admin')]
class Admin extends User
{
    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    private ?string $adminCode = null;

    public function getAdminCode(): ?string { return $this->adminCode; }
    public function setAdminCode(?string $adminCode): static { $this->adminCode = $adminCode; return $this; }

    public function getRoles(): array
    {
        // Récupère les rôles par défaut du parent (qui incluent ROLE_USER et les rôles DB)
        $roles = parent::getRoles(); 
        
        // Ajoute automatiquement le rôle spécifique
        $roles[] = 'ROLE_ADMIN';
        
        return array_unique($roles);
    }
}
