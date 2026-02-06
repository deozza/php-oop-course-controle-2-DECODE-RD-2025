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
    public string $userName;

    #[Column(type: 'varchar', size: 255)]
    public string $email;

    #[Column(type: 'int')]
    public \DateTime $createDate;

    #[OneToMany(class: Blog::class, property: 'id')]
    public array $blogs;



    public function getId(): int|string
    {
        // TODO: Implement getId() method.
        return $this->id;
    }
}