<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Token Service
 * Replaces TokenHandler library from CodeIgniter
 * Uses Laravel Sanctum for token generation
 */
class TokenService
{
    /**
     * Generate token for user
     * Equivalent to TokenHandler->GenerateToken()
     */
    public function generateToken(User $user): string
    {
        // Revoke existing tokens if needed
        // $user->tokens()->delete();

        // Create new token
        $token = $user->createToken('api-token', ['*'])->plainTextToken;

        return $token;
    }

    /**
     * Generate token with custom abilities
     */
    public function generateTokenWithAbilities(User $user, array $abilities = ['*']): string
    {
        return $user->createToken('api-token', $abilities)->plainTextToken;
    }

    /**
     * Revoke token
     */
    public function revokeToken(User $user, ?string $tokenId = null): bool
    {
        if ($tokenId) {
            return $user->tokens()->where('id', $tokenId)->delete() > 0;
        }

        // Revoke all tokens
        return $user->tokens()->delete() > 0;
    }

    /**
     * Revoke current token
     */
    public function revokeCurrentToken($request): bool
    {
        if ($request->user()) {
            return $request->user()->currentAccessToken()->delete();
        }

        return false;
    }

    /**
     * Get user from token
     */
    public function getUserFromToken($request): ?User
    {
        return $request->user();
    }
}
