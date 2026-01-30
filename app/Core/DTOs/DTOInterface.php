<?php

declare(strict_types=1);

namespace App\Core\DTOs;

interface DTOInterface
{
    public static function fromRequest(array $array);
}
