app/Http/Middleware/AuthenticateDeviceToken.php
<?php

namespace App\Http\Middleware;

use App\Models\DeviceToken;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateDeviceToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $header = (string) $request->header('Authorization');

        if (!str_starts_with($header, 'Bearer ')) {
            return response()->json([
                'status' => false,
                'message' => 'Missing bearer token.',
            ], 401);
        }

        $plainToken = trim(substr($header, 7));
        if ($plainToken === '') {
            return response()->json([
                'status' => false,
                'message' => 'Invalid bearer token.',
            ], 401);
        }

        $tokenRecords = DeviceToken::with('device')
            ->where('is_active', true)
            ->get();

        $matchedToken = null;

        foreach ($tokenRecords as $tokenRecord) {
            if ($tokenRecord->isValidPlainTextToken($plainToken)) {
                $matchedToken = $tokenRecord;
                break;
            }
        }

        if (!$matchedToken || !$matchedToken->device || $matchedToken->device->status !== 'active') {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized device token.',
            ], 401);
        }

        $matchedToken->update([
            'last_used_at' => now(),
        ]);

        $request->attributes->set('device', $matchedToken->device);

        return $next($request);
    }
}
