<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends BaseRepository
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function getAllWithHobbies($perPage = 10)
    {
        return $this->model->with('hobbies')->paginate($perPage);
    }
}
