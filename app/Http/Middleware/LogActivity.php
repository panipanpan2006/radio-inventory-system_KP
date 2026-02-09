<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LogActivity{
    protected $excludePaths = [
        'api/auth/me',
        'api/dashboard',
        'api/equipment/scan'
    ];

    public function handle(Request $request, Closure $next): Response{
        $response = $next($request);
        if (in_array($request->method(), ['POST', 'PUT', 'DELETE', 'PATCH'])) {
            if (!$this->shouldExclude($request)) {
                $this->logActivity($request, $response);
            }
        }
        return $response;
    }

    protected function logActivity(Request $request, Response $response): void{
        try {
            $path = $request->path();
            $tableInfo = $this->extractTableInfo($path, $request->method());
            if (!$tableInfo) {
                return;
            }

            $authId = Auth::id();
            $userId = $authId;
            /** @var int|null $userId */
            AuditLog::create([
                'user_id' => $userId,
                'table_name' => $tableInfo['table'],
                'operation' => $tableInfo['operation'],
                'record_id' => $tableInfo['record_id'] ?? null,
                'old_value' => $tableInfo['old_value'] ?? null,
                'new_value' => json_encode($this->sanitizeData($request->all())),
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);
        } catch (\Exception $e) {
            // Silently fail - logging error shouldn't break application
            Log::error('Audit log error: ' . $e->getMessage());
        }
    }

    protected function extractTableInfo($path, $method): ?array{
        if (str_contains($path, 'equipment')) {
            return [
                'table' => 'equipment',
                'operation' => $this->getOperation($method),
                'record_id' => $this->extractId($path),
                'old_value' => null
            ];
        }

        if (str_contains($path, 'borrowings')) {
            return [
                'table' => 'borrowing_transactions',
                'operation' => $this->getOperation($method),
                'record_id' => $this->extractId($path),
                'old_value' => null
            ];
        }

        if (str_contains($path, 'returns')) {
            return [
                'table' => 'return_transactions',
                'operation' => $this->getOperation($method),
                'record_id' => $this->extractId($path),
                'old_value' => null
            ];
        }

        if (str_contains($path, 'users')) {
            return [
                'table' => 'users',
                'operation' => $this->getOperation($method),
                'record_id' => $this->extractId($path),
                'old_value' => null
            ];
        }
        return null;
    }

    protected function getOperation($method): string{
        return match($method) {
            'POST' => 'INSERT',
            'PUT', 'PATCH' => 'UPDATE',
            'DELETE' => 'DELETE',
            default => 'UPDATE'
        };
    }

    protected function extractId($path): ?int{
        $parts = explode('/', $path);
        $lastPart = end($parts);
        if (is_numeric($lastPart) && $lastPart > 0) {
            return (int) $lastPart;
        }
        return null;
    }

    protected function shouldExclude(Request $request): bool{
        foreach ($this->excludePaths as $path) {
            if ($request->is($path)) {
                return true;
            }
        }
        return false;
    }

    protected function sanitizeData($data): array{
        $sensitive = ['password', 'password_confirmation', 'token'];
        foreach ($sensitive as $field) {
            if (isset($data[$field])) {
                unset($data[$field]);
            }
        }
        return $data;
    }
}
