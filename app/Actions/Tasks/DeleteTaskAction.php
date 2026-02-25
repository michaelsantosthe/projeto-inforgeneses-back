<?php 

namespace App\Actions\Tasks;

use App\Repositories\Eloquent\TaskRepository;

class DeleteTaskAction 
{
    public function __construct(protected TaskRepository $repository) {}

    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }

}