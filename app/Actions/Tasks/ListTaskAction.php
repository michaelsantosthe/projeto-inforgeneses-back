<?php 

namespace App\Actions\Tasks;

use App\Repositories\Eloquent\TaskRepository;

class ListTaskAction 
{
    public function __construct(protected TaskRepository $repository) {}

    public function execute(int $perPage = 15)
    {
        return $this->repository->allPaginated($perPage);
    }
}