<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\Request;
use App\Services\TaskService;

class TaskController extends Controller
{
    // Tiêm TaskService qua constructor
    public function __construct(private TaskService $taskService) {}

    /**
     * Lấy danh sách task của riêng user đang đăng nhập.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $isCompleted = $request->input('is_completed');

        // Lọc theo tasks() của user hiện tại
        $tasks = auth()->user()->tasks()
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->when($isCompleted !== null, function ($query) use ($isCompleted) {
                $booleanValue = filter_var($isCompleted, FILTER_VALIDATE_BOOLEAN);
                $query->where('is_completed', $booleanValue);
            })
            ->latest()
            ->paginate(5);

        return response()->json($tasks, 200);
    }

    /**
     * Tạo mới task cho user đang đăng nhập.
     */
    public function store(StoreTaskRequest $request)
    {
        $task = $this->taskService->createTask($request->validated());
        return response()->json($task, 201);
    }

    /**
     * Xem chi tiết 1 task (kiểm tra quyền sở hữu).
     */
    public function show(Task $task)
    {
        $this->authorizeUser($task);
        return response()->json($task, 200);
    }

    /**
     * Cập nhật task (kiểm tra quyền sở hữu).
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorizeUser($task);
        $task->update($request->validated());
        return response()->json($task, 200);
    }

    /**
     * Xóa task (kiểm tra quyền sở hữu).
     */
    public function destroy(Task $task)
    {
        $this->taskService->deleteTask($task);
        return response()->json(['message' => 'Xóa công việc thành công.'], 200);
    }

    /**
     * Kiểm tra quyền sở hữu task.
     */
    private function authorizeUser(Task $task): void
    {
        if ($task->user_id !== auth()->id()) {
            abort(403, 'Bạn không có quyền truy cập công việc này.');
        }
    }
}
