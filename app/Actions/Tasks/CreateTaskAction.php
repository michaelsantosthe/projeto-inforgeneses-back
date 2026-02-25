<?php

namespace App\Actions\Tasks;
use App\Repositories\Eloquent\TaskRepository;
use App\Models\Task;

class CreateTaskAction
{
    public function __construct(
        protected TaskRepository $repository
    ) {
    }
    public function execute(array $data): Task
    {
        return $this->repository->create([
            ...$data,
            'user_id' => auth()->user()->id,
        ]);
    }
}