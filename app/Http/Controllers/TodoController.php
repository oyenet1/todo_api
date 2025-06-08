<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Http\Resources\TodoResource;
use App\Http\Responses\ApiResponse;

class TodoController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $cacheKey = "user_{$userId}_todos";

        $todos = Cache::remember($cacheKey, 3600, function () use ($userId) {
            return Todo::where('user_id', $userId)->latest()->get();
        });

        return ApiResponse::success(
            TodoResource::collection($todos),
            'Todos retrieved successfully'
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $todo = Todo::create([
            'title' => $request->title,
            'user_id' => auth()->id(),
        ]);

        $this->invalidateUserTodosCache(auth()->id());

        return ApiResponse::success(
            new TodoResource($todo),
            'Todo created successfully',
            201
        );
    }

    public function show(Todo $todo)
    {
        if ($todo->user_id !== auth()->id()) {
            return ApiResponse::error('Unauthorized', 403);
        }

        return ApiResponse::success(
            new TodoResource($todo),
            'Todo retrieved successfully'
        );
    }

    public function update(Request $request, Todo $todo)
    {
        if ($todo->user_id !== auth()->id()) {
            return ApiResponse::error('Unauthorized', 403);
        }

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'completed' => 'sometimes|boolean',
        ]);

        $updateData = [];

        if ($request->has('title')) {
            $updateData['title'] = $request->title;
        }

        if ($request->has('completed')) {
            $updateData['completed_at'] = $request->completed ? now() : null;
        }

        $todo->update($updateData);

        $this->invalidateUserTodosCache(auth()->id());

        return ApiResponse::success(
            new TodoResource($todo->fresh()),
            'Todo updated successfully'
        );
    }

    public function destroy(Todo $todo)
    {
        if ($todo->user_id !== auth()->id()) {
            return ApiResponse::error('Unauthorized', 403);
        }

        $todo->delete();

        $this->invalidateUserTodosCache(auth()->id());

        return ApiResponse::success(
            null,
            'Todo deleted successfully'
        );
    }

    private function invalidateUserTodosCache($userId)
    {
        Cache::forget("user_{$userId}_todos");
    }
}
