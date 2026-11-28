<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    private function fail(int $status, string $message): JsonResponse
    {
        return response()->json(['success' => false, 'error' => $message], $status);
    }

    private function jsonBody(Request $request): ?array
    {
        $in = json_decode($request->getContent(), true);

        if (!is_array($in) || (count($in) > 0 && array_is_list($in))) {
            return null;
        }

        return $in;
    }

    private function validId(string $id): bool
    {
        return ctype_digit($id) && (int) $id >= 1;
    }

    private function validateTask(array $in, bool $requireAll): ?string
    {
        $required = $requireAll ? ['title', 'category_id', 'done'] : ['title', 'category_id'];
        foreach ($required as $field) {
            if (!array_key_exists($field, $in)) {
                return "{$field} is required";
            }
        }

        if (!is_string($in['title']) || trim($in['title']) === '' || mb_strlen($in['title']) > 200) {
            return 'title must be a non-empty string of at most 200 characters';
        }
        if (!is_int($in['category_id']) || $in['category_id'] < 1) {
            return 'category_id must be a positive integer';
        }
        if (array_key_exists('done', $in) && !is_bool($in['done'])) {
            return 'done must be true or false';
        }
        if (!Category::whereKey($in['category_id'])->exists()) {
            return 'category_id does not exist';
        }

        return null;
    }

    public function index(): JsonResponse
    {
        $rows = Task::orderBy('id')->get();

        return response()->json(['success' => true, 'data' => $rows, 'count' => $rows->count()]);
    }

    public function show(string $id): JsonResponse
    {
        if (!$this->validId($id)) {
            return $this->fail(400, 'Invalid id');
        }

        $task = Task::find((int) $id);
        if (!$task) {
            return $this->fail(404, 'Task not found');
        }

        return response()->json(['success' => true, 'data' => $task]);
    }

    public function store(Request $request): JsonResponse
    {
        $in = $this->jsonBody($request);
        if ($in === null) {
            return $this->fail(400, 'Request body must be a valid JSON object');
        }

        $error = $this->validateTask($in, false);
        if ($error !== null) {
            return $this->fail(400, $error);
        }

        $task = Task::create([
            'title' => trim($in['title']),
            'done' => $in['done'] ?? false,
            'category_id' => $in['category_id'],
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Task created',
            'data' => $task->fresh(),
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        if (!$this->validId($id)) {
            return $this->fail(400, 'Invalid id');
        }

        $in = $this->jsonBody($request);
        if ($in === null) {
            return $this->fail(400, 'Request body must be a valid JSON object');
        }

        $error = $this->validateTask($in, true);
        if ($error !== null) {
            return $this->fail(400, $error);
        }

        $task = Task::find((int) $id);
        if (!$task) {
            return $this->fail(404, 'Task not found');
        }

        $task->update([
            'title' => trim($in['title']),
            'done' => $in['done'],
            'category_id' => $in['category_id'],
        ]);

        return response()->json(['success' => true, 'message' => 'Task updated', 'data' => $task->fresh()]);
    }

    public function destroy(string $id): JsonResponse
    {
        if (!$this->validId($id)) {
            return $this->fail(400, 'Invalid id');
        }

        $task = Task::find((int) $id);
        if (!$task) {
            return $this->fail(404, 'Task not found');
        }

        $task->delete();

        return response()->json(['success' => true, 'message' => 'Task deleted', 'data' => $task]);
    }
}
