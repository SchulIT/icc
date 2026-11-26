<?php

namespace App\ParentsDay\Entity;

use App\Common\Entity\Room;
use App\Common\Entity\Teacher;
use App\ParentsDay\Entity\ParentsDay;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[UniqueEntity(fields: ['parentsDay', 'teacher'], errorPath: 'teacher')]
class ParentsDayTeacherRoom {

    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: ParentsDay::class)]
    #[ORM\JoinColumn(onDelete: 'CASCADE')]
    #[Assert\NotNull]
    private ParentsDay $parentsDay;

    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: Teacher::class)]
    #[ORM\JoinColumn(onDelete: 'CASCADE')]
    #[Assert\NotNull]
    private Teacher $teacher;

    #[ORM\Column(type: Types::STRING, nullable: false)]
    #[Assert\NotBlank]
    private string|null $roomName = null;

    public function getParentsDay(): ParentsDay {
        return $this->parentsDay;
    }

    public function setParentsDay(ParentsDay $parentsDay): ParentsDayTeacherRoom {
        $this->parentsDay = $parentsDay;
        return $this;
    }

    public function getTeacher(): Teacher {
        return $this->teacher;
    }

    public function setTeacher(Teacher $teacher): ParentsDayTeacherRoom {
        $this->teacher = $teacher;
        return $this;
    }

    public function getRoomName(): ?string {
        return $this->roomName;
    }

    public function setRoomName(?string $roomName): ParentsDayTeacherRoom {
        $this->roomName = $roomName;
        return $this;
    }
}
