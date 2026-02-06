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
class User extends AbstractEntity
{
    #[Id]
    #[AutoIncrement]
    #[Column(type: 'int')]
    public int $id;

    #[Column(type: 'varchar', size: 255)]
    public string $name;

    #[Column(type: 'varchar', size: 255)]
    public string $email;

    #[Column(type: 'varchar', size: 255)]
    public string $password;

    #[Column(type: 'int')]
    public \DateTime $created_at;

    #[OneToMany(class: Post::class, property: 'id')]
    public array $blogs;

    #[OneToMany(class: Comments::class, property: 'id')]
    public array $comments;


    public function getId(): int|string
    {
        // TODO: Implement getId() method.
        return $this->id;
    }
}