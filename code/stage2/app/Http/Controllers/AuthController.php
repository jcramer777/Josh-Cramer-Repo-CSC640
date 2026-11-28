<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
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

    public function register(Request $request): JsonResponse
    {
        $in = $this->jsonBody($request);
        if ($in === null) {
            return $this->fail(400, 'Request body must be a valid JSON object');
        }

        foreach (['name', 'email', 'password'] as $field) {
            if (!array_key_exists($field, $in)) {
                return $this->fail(400, "{$field} is required");
            }
        }

        if (!is_string($in['name']) || trim($in['name']) === '' || mb_strlen($in['name']) > 100) {
            return $this->fail(400, 'name must be a non-empty string of at most 100 characters');
        }
        if (!is_string($in['email']) || !filter_var($in['email'], FILTER_VALIDATE_EMAIL)) {
            return $this->fail(400, 'email is not a valid email address');
        }
        if (!is_string($in['password']) || strlen($in['password']) < 6) {
            return $this->fail(400, 'password must be at least 6 characters');
        }

        $email = strtolower(trim($in['email']));
        if (User::where('email', $email)->exists()) {
            return $this->fail(409, 'Email is already registered');
        }

        $user = User::create([
            'name' => trim($in['name']),
            'email' => $email,
            'password' => $in['password'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User registered',
            'data' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email],
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $in = $this->jsonBody($request);
        if ($in === null) {
            return $this->fail(400, 'Request body must be a valid JSON object');
        }

        if (!isset($in['email'], $in['password']) || !is_string($in['email']) || !is_string($in['password'])) {
            return $this->fail(400, 'email and password are required');
        }

        $user = User::where('email', strtolower(trim($in['email'])))->first();
        if (!$user || !Hash::check($in['password'], $user->password)) {
            return $this->fail(401, 'Invalid credentials');
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'success' => true,
            'token' => $token,
            'data' => ['id' => $user->id, 'name' => $user->name, 'email' => $user->email],
        ], 200);
    }
}
