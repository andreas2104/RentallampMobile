<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Metadata\Patch;

use App\Repository\CustomerRepository;
use Doctrine\ORM\Mapping as ORM;

use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CustomerRepository::class)]
#[
    ApiResource(
        operations: [
            new Get(security: "is_granted('ROLE_USER')"),
            new GetCollection(security: "is_granted('ROLE_USER')"),
            new Post(security: "is_granted('ROLE_USER')"),
            new Delete(security: "is_granted('ROLE_USER')"),
            new Put(security: "is_granted('ROLE_USER')"),
            new Patch(security: "is_granted('ROLE_USER')"),
        ],
        securityMessage: "Sorry access denied",
    ),
]
class Customer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[Assert\Length(min: 10, minMessage: "contact should be at least  10 min")]
    #[ORM\Column(length: 255)]
    private ?string $contact = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getContact(): ?string
    {
        return $this->contact;
    }

    public function setContact(string $contact): static
    {
        $this->contact = $contact;

        return $this;
    }
}
