<?php

namespace App\Entity;

use Symfony\Component\Validator\Constraints as Assert;

class PasswordUpdate
{
    #[Assert\NotBlank(message: 'Le mot de passe actuel est obligatoire.')]
    private string $oldPassword = '';

    #[Assert\NotBlank(message: 'Le nouveau mot de passe est obligatoire.')]
    #[Assert\Length(min: 8, minMessage: 'Le mot de passe doit faire au moins {{ limit }} caractères.')]
    private string $newPassword = '';

    #[Assert\NotBlank(message: 'La confirmation est obligatoire.')]
    #[Assert\EqualTo(propertyPath: 'newPassword', message: 'Les mots de passe ne correspondent pas.')]
    private string $confirmPassword = '';

    public function getOldPassword(): string { return $this->oldPassword; }
    public function setOldPassword(string $oldPassword): static { $this->oldPassword = $oldPassword; return $this; }

    public function getNewPassword(): string { return $this->newPassword; }
    public function setNewPassword(string $newPassword): static { $this->newPassword = $newPassword; return $this; }

    public function getConfirmPassword(): string { return $this->confirmPassword; }
    public function setConfirmPassword(string $confirmPassword): static { $this->confirmPassword = $confirmPassword; return $this; }
}
