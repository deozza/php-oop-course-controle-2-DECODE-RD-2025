<?php


namespace App\src\Lib\Annotations\ORM;

use App\src\Lib\Annotations\AbstractAnnotation;
use Attribute;

#[Attribute(Attribute::TARGET_CLASS)]
class ORM extends AbstractAnnotation{}

?>
