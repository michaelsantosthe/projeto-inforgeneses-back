<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tasks\{StoreTaskRequest, UpdateTaskRequest};
use Illuminate\Http\Request;
use App\Actions\Tasks\{ListTaskAction, CreateTaskAction, UpdateTaskAction, DeleteTaskAction};
use App\Http\Resources\TaskResource;
use App\Models\Task;
class TaskController extends Controller
{
    public function index(ListTaskAction $action)
    {
        $tasks = $action->execute();

        return TaskResource::collection($tasks);
    }

  public function store(StoreTaskRequest $request, CreateTaskAction $action)
    {
        try {
            $task = $action->execute($request->validated());

            return response()->json([
                'message'   => 'Tarefa cadastrada com sucesso.',
                'data'      => $task,
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Erro ao criar a tarefa.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show(Task $task)
    {
        return response()->json($task, 200);
    }

    public function update(int $id, UpdateTaskRequest $request, UpdateTaskAction $action)
    {
        try {
            $task = $action->execute($id, $request->validated());

            return new TaskResource($task);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Erro ao atualizar a tarefa.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(int $id, DeleteTaskAction $action)
    {
        try {
            $action->execute($id);

            return response()->json(['message' => 'Tarefa deletada com sucesso.'], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Erro ao deletar a tarefa.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
