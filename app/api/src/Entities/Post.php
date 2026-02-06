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
class Post extends AbstractEntity
{
    #[Id]
    #[AutoIncrement]
    #[Column(type: 'int')]
    public int $id;

    #[Column(type: 'varchar', size: 255)]
    public string $title;

    #[Column(type: 'text')]
    public string $content;

    #[Column(type: 'int')]
    public \DateTime $created_at;

    #[Column(type: 'int')]
    #[ManyToOne(class: User::class, property: 'id')]
    public int $user_id;

    #[OneToMany(class: Comments::class, property: 'id')]
    public array $comments;

    public function getId(): int|string
    {
        return $this->id;
    }
}