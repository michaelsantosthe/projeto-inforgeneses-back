<?php 

namespace App\Actions\Tasks;

use App\Models\Task;
use App\Repositories\Eloquent\TaskRepository;

class UpdateTaskAction
{
    public function __construct(
        protected TaskRepository $repository
    ) {
    }

    public function execute(int $id, array $data): Task
    {
        return $this->repository->update($id, $data);
    }
}