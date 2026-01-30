<?php

declare(strict_types=1);

namespace App\Core\Services\User;

use App\Core\DTOs\User\UserDto;
use App\Core\Enums\UserEnum;
use App\Core\Helpers\UploadMedia\UploadMediaHelper;
use Illuminate\Http\UploadedFile;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


final class UserServices
{


    public function findById($id, ?bool $active = false, ?bool $withTrashed = false): User
    {
        $user = User::query()
            ->when($withTrashed, fn (Builder $query) => $query->withTrashed())
            ->find($id);
        if (is_null($user)) {
            throw new Exception(__('This user is not found.'));
        }

        return $user;
    }

    public function store(UserDto $dto): User
    {
        return DB::transaction(function () use ($dto): User {


            $user = User::query()->create([
                'name' => $dto->name,
                'email' => $dto->email,
                'password' => Hash::make((string) $dto->password),
            ]);

            if ($dto->profile_image instanceof UploadedFile) {

                    UploadMediaHelper::upload($dto->profile_image, $user, UserEnum::UserProfileImage->value);
            }

            return $user->refresh();
        });
    }




}
