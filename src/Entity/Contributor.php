<?php

namespace App\Entity;

use App\Database\Traits\Blameable;
use App\Database\Traits\IdTrait;
use App\Database\Traits\SoftDeletable;
use App\Entity\Contracts\ReviewableInterface;
use App\Entity\Contracts\StudyAreaFilteredInterface;
use App\Entity\Traits\ReviewableTrait;
use App\Repository\ContributorRepository;
use App\Review\Exception\IncompatibleChangeException;
use App\Review\Exception\IncompatibleFieldChangedException;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping as ORM;
use Drenso\Shared\Helper\StringHelper;
use Drenso\Shared\Interfaces\IdInterface;
use Gedmo\Mapping\Annotation as Gedmo;
use JMS\Serializer\Annotation as JMSA;
use Override;
use Symfony\Component\Validator\Constraints as Assert;

use function assert;
use function trim;

#[ORM\Entity(repositoryClass: ContributorRepository::class)]
#[Gedmo\SoftDeleteable(fieldName: 'deletedAt')]
class Contributor implements StudyAreaFilteredInterface, ReviewableInterface, IdInterface
{
  use Blameable;
  use IdTrait;
  use ReviewableTrait;
  use SoftDeletable;

  /** @var Collection<Concept> */
  #[ORM\ManyToMany(targetEntity: Concept::class, mappedBy: 'contributors')]
  private Collection $concepts;

  #[Assert\NotNull]
  #[ORM\ManyToOne(inversedBy: 'contributors')]
  #[ORM\JoinColumn(name: 'study_area_id', referencedColumnName: 'id', nullable: false)]
  private ?StudyArea $studyArea = null;

  #[Assert\NotBlank]
  #[Assert\Length(min: 1, max: 512)]
  #[ORM\Column(name: 'name', length: 512, nullable: false)]
  #[JMSA\Groups(['Default', 'review_change'])]
  #[JMSA\Type('string')]
  private string $name = '';

  #[Assert\Length(max: 1024)]
  #[ORM\Column(name: 'description', type: Types::TEXT, nullable: true)]
  #[JMSA\Groups(['Default', 'review_change'])]
  #[JMSA\Type('string')]
  private ?string $description = null;

  #[Assert\Url(requireTld: true)]
  #[Assert\Length(max: 512)]
  #[ORM\Column(name: 'url', length: 512, nullable: true)]
  #[JMSA\Groups(['Default', 'review_change'])]
  #[JMSA\Type('string')]
  private ?string $url = null;

  #[Assert\Email]
  #[Assert\Length(max: 255)]
  #[ORM\Column(name: 'email', length: 255, nullable: true)]
  #[JMSA\Groups(['Default', 'review_change'])]
  #[JMSA\Type('string')]
  private ?string $email = null;

  #[Assert\NotNull]
  #[ORM\Column(name: 'broken', nullable: false)]
  private bool $broken = false;

  public function __construct()
  {
    $this->concepts = new ArrayCollection();
  }

  /**
   * @throws IncompatibleChangeException
   * @throws IncompatibleFieldChangedException
   */
  #[Override]
  public function applyChanges(PendingChange $change, EntityManagerInterface $em, bool $ignoreEm = false): void
  {
    /** @var self $changeObj */
    $changeObj = $this->testChange($change);

    foreach ($change->getChangedFields() as $changedField) {
      match ($changedField) {
        'name'        => $this->setName($changeObj->getName()),
        'description' => $this->setDescription($changeObj->getDescription()),
        'url'         => $this->setUrl($changeObj->getUrl()),
        default       => throw new IncompatibleFieldChangedException($this, $changedField),
      };
    }
  }

  #[Override]
  public function getReviewTitle(): string
  {
    return $this->getName();
  }

  /** @return Collection<int, Concept> */
  public function getConcepts(): Collection
  {
    return $this->concepts;
  }

  public function getName(): string
  {
    return $this->name;
  }

  public function setName(string $name): self
  {
    $this->name = trim($name);

    return $this;
  }

  public function getDescription(): ?string
  {
    return $this->description;
  }

  public function setDescription(?string $description): self
  {
    $this->description = StringHelper::emptyToNull($description);

    return $this;
  }

  public function getUrl(): ?string
  {
    return $this->url;
  }

  public function setUrl(?string $url): self
  {
    $this->url = StringHelper::emptyToNull($url);

    return $this;
  }

  public function isBroken(): bool
  {
    return $this->broken;
  }

  public function setBroken(bool $broken): self
  {
    $this->broken = $broken;

    return $this;
  }

  public function getEmail(): ?string
  {
    return $this->email;
  }

  public function setEmail(?string $email): self
  {
    $this->email = $email;

    return $this;
  }

  #[Override]
  public function getStudyArea(): ?StudyArea
  {
    return $this->studyArea;
  }

  #[Override]
  public function setStudyArea(StudyArea $studyArea): self
  {
    $this->studyArea = $studyArea;

    return $this;
  }
}
