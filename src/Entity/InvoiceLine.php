<?php

namespace App\Entity;

use App\Repository\InvoiceLineRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: InvoiceLineRepository::class)]
#[ORM\Table(name: 'invoice_line')]
class InvoiceLine
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Invoice::class, inversedBy: 'invoiceLines')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Invoice $invoice = null;

    #[ORM\Column(type: 'text')]
    #[Assert\NotNull(message: 'Description is required')]
    #[Assert\NotBlank(message: 'Description cannot be blank')]
    private ?string $description = null;

    #[ORM\Column(type: 'integer')]
    #[Assert\NotNull(message: 'Quantity is required')]
    #[Assert\Type(type: 'integer', message: 'Quantity must be a number')]
    #[Assert\Positive(message: 'Quantity must be positive')]
    private ?int $quantity = null;

    #[ORM\Column(type: 'decimal', precision: 12, scale: 2)]
    #[Assert\NotNull(message: 'Amount is required')]
    #[Assert\Type(type: 'numeric', message: 'Amount must be a number')]
    #[Assert\Positive(message: 'Amount must be positive')]
    private ?string $amount = null;

    #[ORM\Column(type: 'decimal', precision: 12, scale: 2)]
    #[Assert\NotNull(message: 'VAT amount is required')]
    #[Assert\Type(type: 'numeric', message: 'VAT amount must be a number')]
    #[Assert\GreaterThanOrEqual(value: 0, message: 'VAT amount cannot be negative')]
    private ?string $vatAmount = null;

    #[ORM\Column(type: 'decimal', precision: 12, scale: 2)]
    #[Assert\NotNull(message: 'Total with VAT is required')]
    #[Assert\Type(type: 'numeric', message: 'Total with VAT must be a number')]
    #[Assert\Positive(message: 'Total with VAT must be positive')]
    private ?string $totalWithVat = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getInvoice(): ?Invoice
    {
        return $this->invoice;
    }

    public function setInvoice(?Invoice $invoice): self
    {
        $this->invoice = $invoice;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): self
    {
        $this->quantity = $quantity;

        return $this;
    }

    public function getAmount(): ?string
    {
        return $this->amount;
    }

    public function setAmount(string $amount): self
    {
        $this->amount = $amount;

        return $this;
    }

    public function getVatAmount(): ?string
    {
        return $this->vatAmount;
    }

    public function setVatAmount(string $vatAmount): self
    {
        $this->vatAmount = $vatAmount;

        return $this;
    }

    public function getTotalWithVat(): ?string
    {
        return $this->totalWithVat;
    }

    public function setTotalWithVat(string $totalWithVat): self
    {
        $this->totalWithVat = $totalWithVat;

        return $this;
    }
}
