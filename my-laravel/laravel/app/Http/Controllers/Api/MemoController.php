<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Memo;
use App\Services\MemoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MemoController extends Controller
{
    public function index(Request $request, MemoService $memos): JsonResponse
    {
        $data = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        return response()->json(['data' => $memos->search($data['q'] ?? '')]);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['data' => Memo::findOrFail($id)]);
    }

    public function store(Request $request, MemoService $memos): JsonResponse
    {
        $memo = $memos->create($request->only('title', 'content'));
        return response()->json(['data' => $memo], 201);
    }

    public function destroy(int $id): JsonResponse
    {
        $memo = Memo::findOrFail($id);
        $memo->delete();
        return response()->json(['message' => 'Memo deleted successfully.']);
    }
}
