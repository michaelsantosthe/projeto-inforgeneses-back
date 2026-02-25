<?php 

namespace App\Repositories\Eloquent;

use App\Models\Task;
use App\Repositories\Interfaces\TaskRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskRepository implements TaskRepositoryInterface 
{
    public function allPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return Task::paginate($perPage);
    }

    public function find(int $id): Task
    {
        return Task::find($id);
    }

    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function update(int $id, array $data): Task
    {
        $tasks = $this->find($id);
        $tasks->update($data);

        return $tasks;
    }

    public function delete(int $id): bool
    {
        return (bool) Task::destroy($id);
    }
}