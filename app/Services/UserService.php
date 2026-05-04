<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Repositories\HobbyRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService
{
    protected $userRepo;
    protected $hobbyRepo;

    public function __construct(UserRepository $userRepo, HobbyRepository $hobbyRepo)
    {
        $this->userRepo = $userRepo;
        $this->hobbyRepo = $hobbyRepo;
    }

    public function getAllUsers($perPage = 10)
    {
        return $this->userRepo->getAllWithHobbies($perPage);
    }

    public function getUserById($id)
    {
        return $this->userRepo->find($id)->load('hobbies');
    }

    public function createUser(array $data)
    {
        return DB::transaction(function () use ($data) {
            $user = $this->userRepo->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            if (isset($data['hobbies']) && is_array($data['hobbies'])) {
                foreach ($data['hobbies'] as $hobbyName) {
                    if (!empty($hobbyName)) {
                        $user->hobbies()->create(['name' => $hobbyName]);
                    }
                }
            }

            return $user->load('hobbies');
        });
    }

    public function updateUser($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
            ];

            if (!empty($data['password'])) {
                $userData['password'] = Hash::make($data['password']);
            }

            $user = $this->userRepo->update($id, $userData);

            if (isset($data['hobbies']) && is_array($data['hobbies'])) {
                $user->hobbies()->delete();
                foreach ($data['hobbies'] as $hobbyName) {
                    if (!empty($hobbyName)) {
                        $user->hobbies()->create(['name' => $hobbyName]);
                    }
                }
            }

            return $user->load('hobbies');
        });
    }

    public function deleteUser($id)
    {
        return DB::transaction(function () use ($id) {
            $user = $this->userRepo->find($id);
            return $user->delete();
        });
    }
}
