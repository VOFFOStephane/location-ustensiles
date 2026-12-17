<?php

namespace App\Entity;

use App\Repository\ReservationItemRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ReservationItemRepository::class)]
class ReservationItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[Assert\NotNull(message: 'La réservation est obligatoire.')]
    #[ORM\ManyToOne(inversedBy: 'items')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Reservation $reservation = null;

    #[Assert\NotNull(message: 'Le produit est obligatoire.')]
    #[ORM\ManyToOne(inversedBy: 'reservationItems')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Product $product = null;

    #[Assert\NotNull(message: 'La quantité est obligatoire.')]
    #[Assert\Positive(message: 'La quantité doit être supérieure à 0.')]
    #[ORM\Column]
    private ?int $quantity = null;

    #[Assert\NotNull(message: 'Le prix journalier est obligatoire.')]
    #[Assert\PositiveOrZero(message: 'Le prix journalier ne peut pas être négatif.')]
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $unitPricePerDay = null;

    #[Assert\NotNull(message: 'Le montant de la caution est obligatoire.')]
    #[Assert\PositiveOrZero(message: 'La caution ne peut pas être négative.')]
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $cautionAmount = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReservation(): ?Reservation
    {
        return $this->reservation;
    }

    public function setReservation(?Reservation $reservation): static
    {
        $this->reservation = $reservation;

        return $this;
    }

    public function getProduct(): ?Product
    {
        return $this->product;
    }

    public function setProduct(?Product $product): static
    {
        $this->product = $product;

        return $this;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): static
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function getUnitPricePerDay(): ?string
    {
        return $this->unitPricePerDay;
    }

    public function setUnitPricePerDay(string $unitPricePerDay): static
    {
        $this->unitPricePerDay = $unitPricePerDay;

        return $this;
    }

    public function getCautionAmount(): ?string
    {
        return $this->cautionAmount;
    }

    public function setCautionAmount(string $cautionAmount): static
    {
        $this->cautionAmount = $cautionAmount;

        return $this;
    }
}
