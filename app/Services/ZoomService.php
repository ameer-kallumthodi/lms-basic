<?php

namespace App\Services;

use App\Models\LiveClass;
use App\Models\ZoomSettings;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Zoom Service
 * Handles Zoom API integration for live classes
 */
class ZoomService
{
    protected $apiKey;
    protected $apiSecret;
    protected $baseUrl = 'https://api.zoom.us/v2';

    public function __construct(?ZoomSettings $settings = null)
    {
        if ($settings) {
            $this->apiKey = $settings->api_key;
            $this->apiSecret = $settings->api_secret;
        } else {
            $settings = ZoomSettings::where('status', 1)->first();
            if ($settings) {
                $this->apiKey = $settings->api_key;
                $this->apiSecret = $settings->api_secret;
            }
        }
    }

    /**
     * Generate Zoom JWT token
     */
    protected function generateJWT(): string
    {
        // Zoom JWT token generation
        // Note: Zoom JWT is deprecated, should use OAuth instead
        // This is a basic implementation
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $payload = json_encode([
            'iss' => $this->apiKey,
            'exp' => time() + 3600,
        ]);

        $base64Header = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
        $base64Payload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));

        $signature = hash_hmac('sha256', $base64Header . "." . $base64Payload, $this->apiSecret, true);
        $base64Signature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

        return $base64Header . "." . $base64Payload . "." . $base64Signature;
    }

    /**
     * Create Zoom meeting
     */
    public function createMeeting(LiveClass $liveClass): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->generateJWT(),
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/users/me/meetings', [
                'topic' => $liveClass->title,
                'type' => $liveClass->meeting_type == 'webinar' ? 5 : 2,
                'start_time' => $liveClass->start_time->toIso8601String(),
                'duration' => $liveClass->duration ?? 60,
                'timezone' => config('app.timezone', 'UTC'),
                'settings' => [
                    'host_video' => true,
                    'participant_video' => true,
                    'join_before_host' => false,
                    'mute_upon_entry' => false,
                ],
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                $liveClass->update([
                    'meeting_id' => $data['id'],
                    'meeting_url' => $data['join_url'],
                    'meeting_password' => $data['password'] ?? null,
                ]);

                return $data;
            }

            throw new \Exception('Failed to create Zoom meeting: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Zoom meeting creation failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Update Zoom meeting
     */
    public function updateMeeting(LiveClass $liveClass): bool
    {
        if (!$liveClass->meeting_id) {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->generateJWT(),
                'Content-Type' => 'application/json',
            ])->patch($this->baseUrl . '/meetings/' . $liveClass->meeting_id, [
                'topic' => $liveClass->title,
                'start_time' => $liveClass->start_time->toIso8601String(),
                'duration' => $liveClass->duration ?? 60,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Zoom meeting update failed', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Delete Zoom meeting
     */
    public function deleteMeeting(LiveClass $liveClass): bool
    {
        if (!$liveClass->meeting_id) {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->generateJWT(),
            ])->delete($this->baseUrl . '/meetings/' . $liveClass->meeting_id);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Zoom meeting deletion failed', ['error' => $e->getMessage()]);
            return false;
        }
    }
}
