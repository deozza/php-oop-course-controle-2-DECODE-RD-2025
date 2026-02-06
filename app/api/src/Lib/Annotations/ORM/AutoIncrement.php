<?php


namespace App\src\Lib\Annotations\ORM;

use App\src\Lib\Annotations\AbstractAnnotation;
use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
class AutoIncrement extends AbstractAnnotation {}

?>
