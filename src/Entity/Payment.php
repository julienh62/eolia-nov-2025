<?php

namespace App\Entity;

use App\Repository\PaymentRepository;
use App\Entity\PurchaseItem;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PaymentRepository::class)]
class Payment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;


    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)] 
    private ?float $value = null; // 

    #[ORM\ManyToMany(targetEntity: PurchaseItem::class, inversedBy: 'payments')]
    private Collection $PurchaseItems;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $created = null;

    #[ORM\ManyToOne(inversedBy: 'payments')]
    private ?TypeOfPayment $TypeOfPayments = null;

    

    public function __construct()
    {
        
        $this->PurchaseItems = new ArrayCollection();
        $this->value = 0;
    }

    public function getId(): ?int
    {
        return $this->id;
    }


   /**
     * Returns a string representation of the DateTime object.
     */
    public function __toString(): string
    {
        // Customize the format as needed
        return $this->created->format('Y-m-d H:i:s');
    }

    public function getValue(): ?float
    {
        return $this->value;
    }

    public function setValue(?float $value): self
    {
        $this->value = $value;
        return $this;
    }
    
    #[ORM\PrePersist]
    public function prePersist(): void
    {
        if ($this->value === null) {
            $this->value = 0;
        }
    }

    /**
     * @return Collection<int, PurchaseItem>
     */
    public function getPurchaseItems(): Collection
    {
        return $this->PurchaseItems;
    }

    public function addPurchaseItem(PurchaseItem $purchaseItem): static
    {
        if (!$this->PurchaseItems->contains($purchaseItem)) {
            $this->PurchaseItems->add($purchaseItem);
        }

        return $this;
    }

    public function removePurchaseItem(PurchaseItem $purchaseItem): static
    {
        $this->PurchaseItems->removeElement($purchaseItem);

        return $this;
    }

    public function getCreated(): ?\DateTimeInterface
    {
        return $this->created;
    }

    public function setCreated(\DateTimeInterface $created): static
    {
        $this->created = $created;

        return $this;
    }
    /**
     * @ORM\PrePersist
     */
    public function setDefaultCreated(): void
    {
        $this->created = new \DateTime();
    }

    public function getTypeOfPayments(): ?TypeOfPayment
    {
        return $this->TypeOfPayments;
    }

    public function setTypeOfPayments(?TypeOfPayment $TypeOfPayments): static
    {
        $this->TypeOfPayments = $TypeOfPayments;

        return $this;
    }
}
