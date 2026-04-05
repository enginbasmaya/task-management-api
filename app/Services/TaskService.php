<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;

class TaskService
{
    private function cacheKey(int $userId, array $filters = []): string
    {
        return 'tasks:user:' . $userId . ':' . md5(serialize($filters));
    }

    public function getAll(array $filters = [])
    {
        $userId = Auth::id();
        $key    = $this->cacheKey($userId, $filters);

        return Cache::tags(['tasks', 'user_' . $userId])->remember($key, now()->addMinutes(10), function () use ($userId, $filters) {
            $query = Task::forUser($userId)->latest();

            if (!empty($filters['status'])) {
                $query->byStatus($filters['status']);
            }
            if (!empty($filters['priority'])) {
                $query->byPriority($filters['priority']);
            }

            return $query->paginate(10);
        });
    }

    public function create(array $data): Task
    {
        $data['user_id'] = Auth::id();
        $task = Task::create($data);
        $this->clearCache(Auth::id());
        return $task;
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        $this->clearCache(Auth::id());
        return $task->fresh();
    }

    public function delete(Task $task): void
    {
        $task->delete();
        $this->clearCache(Auth::id());
    }

    public function clearCache(int $userId): void
    {
        // Pattern-based cleanup using Redis
        Cache::tags(['user_' . $userId])->flush();
    }
}
