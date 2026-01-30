<?php

declare(strict_types=1);

namespace App\Core\DTOs\User;

use App\Core\DTOs\DTOInterface;
use Illuminate\Http\UploadedFile;

final readonly class UserDto implements DTOInterface
{
    public function __construct(

        public ?string $name = null,
        public ?string $email = null,
        public ?string $password = null,
        public ?UploadedFile $profile_image = null,
    ) {}

    public static function fromRequest(array $array): self
    {
        return new self(
            name: $array['name'] ?? null,
            email: $array['email'] ?? null,
            password: $array['password'] ?? null,
            profile_image: $array['profile_image'] ?? null,
        );
    }
}
