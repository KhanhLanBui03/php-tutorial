<?php

namespace App\Services;

use App\Models\Task;

class TaskService
{
    /**
     * Tạo mới công việc cho user đang đăng nhập.
     */
    public function createTask(array $data): Task
    {
        // auth()->user() lấy ra user đang đăng nhập, sau đó gọi quan hệ tasks() để lưu
        // Laravel sẽ tự động điền giá trị user_id vào cột trong database
        return auth()->user()->tasks()->create($data);
    }

    /**
     * Bật/tắt trạng thái hoàn thành (kiểm tra quyền sở hữu trước).
     */
    public function toggleTask(Task $task): Task
    {
        $this->authorizeUser($task);

        $task->update([
            'is_completed' => !$task->is_completed
        ]);
        return $task;
    }

    /**
     * Xóa công việc (kiểm tra quyền sở hữu trước).
     */
    public function deleteTask(Task $task): bool
    {
        $this->authorizeUser($task);
        return $task->delete();
    }

    /**
     * Kiểm tra xem user đăng nhập có phải chủ sở hữu của task hay không.
     */
    private function authorizeUser(Task $task): void
    {
        // So sánh id của user đang đăng nhập với user_id của task
        if ($task->user_id !== auth()->id()) {
            abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
    }
}
