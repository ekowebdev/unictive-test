<?php

namespace App\Repositories;

use App\Models\Hobby;

class HobbyRepository extends BaseRepository
{
    public function __construct(Hobby $model)
    {
        parent::__construct($model);
    }

    public function deleteByUserId($userId)
    {
        return $this->model->where('user_id', $userId)->delete();
    }
}
