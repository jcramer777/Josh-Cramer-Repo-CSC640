<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $rows = Category::orderBy('id')->get();

        return response()->json(['success' => true, 'data' => $rows, 'count' => $rows->count()]);
    }

    public function show(string $id): JsonResponse
    {
        if (!ctype_digit($id) || (int) $id < 1) {
            return response()->json(['success' => false, 'error' => 'Invalid id'], 400);
        }

        $category = Category::find((int) $id);
        if (!$category) {
            return response()->json(['success' => false, 'error' => 'Category not found'], 404);
        }

        return response()->json(['success' => true, 'data' => $category]);
    }

    public function tasks(string $id): JsonResponse
    {
        if (!ctype_digit($id) || (int) $id < 1) {
            return response()->json(['success' => false, 'error' => 'Invalid id'], 400);
        }

        $category = Category::find((int) $id);
        if (!$category) {
            return response()->json(['success' => false, 'error' => 'Category not found'], 404);
        }

        $rows = $category->tasks()->orderBy('id')->get();

        return response()->json(['success' => true, 'data' => $rows, 'count' => $rows->count()]);
    }
}
