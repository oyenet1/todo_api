<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Http\Resources\TodoResource;
use App\Http\Responses\ApiResponse;

class TodoController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $search = $request->get('search');
        $perPage = $request->get('per_page', 15);
        
        $cacheKey = "user_{$userId}_todos_" . md5($search) . "_{$perPage}_page_" . $request->get('page', 1);

        $todos = Cache::remember($cacheKey, 3600, function () use ($userId, $search, $perPage) {
            $query = Todo::where('user_id', $userId);
            
            if ($search) {
                $query->where('title', 'like', '%' . $search . '%');
            }
            
            return $query->latest()->paginate($perPage);
        });

        return ApiResponse::success(
            [
                'data' => TodoResource::collection($todos->items()),
                'current_page' => $todos->currentPage(),
                'first_page_url' => $todos->url(1),
                'from' => $todos->firstItem(),
                'last_page' => $todos->lastPage(),
                'last_page_url' => $todos->url($todos->lastPage()),
                'links' => $todos->linkCollection()->toArray(),
                'next_page_url' => $todos->nextPageUrl(),
                'path' => $todos->path(),
                'per_page' => $todos->perPage(),
                'prev_page_url' => $todos->previousPageUrl(),
                'to' => $todos->lastItem(),
                'total' => $todos->total(),
            ],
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
        $cacheKeys = Cache::getStore()->getMemcached()->getAllKeys();
        foreach ($cacheKeys as $key) {
            if (strpos($key, "user_{$userId}_todos") !== false) {
                Cache::forget($key);
            }
        }
    }
}
