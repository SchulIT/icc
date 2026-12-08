<?php

namespace App\Exam\Entity;

use App\Common\Entity\IdTrait;
use App\Common\Entity\UuidTrait;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Ramsey\Uuid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class ExamPrintTemplate {

    use IdTrait;
    use UuidTrait;

    #[ORM\Column(type: Types::STRING)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 64)]
    private string $name;

    #[ORM\Column(type: Types::STRING, enumType: PageOrientation::class)]
    private PageOrientation $orientation = PageOrientation::Portrait;

    #[ORM\Column(type: Types::JSON)]
    #[Assert\All(
        constraints: [
            new Assert\NotBlank()
        ]
    )]
    private array $columns = [ ];

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\NotBlank(allowNull: true)]
    private string|null $information = null;

    public function __construct() {
        $this->uuid = Uuid::uuid4();
    }

    public function getName(): string {
        return $this->name;
    }

    public function setName(string $name): ExamPrintTemplate {
        $this->name = $name;
        return $this;
    }

    public function getOrientation(): PageOrientation {
        return $this->orientation;
    }

    public function setOrientation(PageOrientation $orientation): ExamPrintTemplate {
        $this->orientation = $orientation;
        return $this;
    }

    /**
     * @return string[]
     */
    public function getColumns(): array {
        return $this->columns;
    }

    /**
     * @param string[] $columns
     * @return $this
     */
    public function setColumns(array $columns): ExamPrintTemplate {
        $this->columns = $columns;
        return $this;
    }

    public function getInformation(): ?string {
        return $this->information;
    }

    public function setInformation(?string $information): ExamPrintTemplate {
        $this->information = $information;
        return $this;
    }
}
