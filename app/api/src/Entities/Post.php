<?php

namespace App\Entities;

use App\Lib\Annotations\ORM\AutoIncrement;
use App\Lib\Annotations\ORM\Column;
use App\Lib\Annotations\ORM\Id;
use App\Lib\Annotations\ORM\ManyToOne;
use App\Lib\Annotations\ORM\ORM;
use App\Lib\Annotations\ORM\OneToMany;
use App\src\Lib\Entities\AbstractEntity;

#[ORM]
class Blog extends AbstractEntity
{
    #[Id]
    #[AutoIncrement]
    #[Column(type: 'int')]
    public int $id;

    #[Column(type: 'varchar', size: 255)]
    public string $title;

    #[Column(type: 'varchar', size: 255)]
    public string $content;

    #[Column(type: 'int')]
    public \DateTime $createDate;

    #[Column(type: 'int')]
    #[ManyToOne(class: User::class, property: 'id')]
    public int $user;

    #[OneToMany(class: Comments::class, property: 'id')]
    public array $comments;

    public function getId(): int|string
    {
        return $this->id;
    }
}