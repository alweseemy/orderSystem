<?php

declare(strict_types=1);

namespace App\Core\DTOs\Auth;

final readonly class LoginDto
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}

    public static function fromArray(array $data): self
{
    return new self(
        email: (string) $data['email'],
            password: (string) $data['password'],
        );
    }
}
