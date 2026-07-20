<?php

namespace App\Http\Middleware;

use App\Models\SystemLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogUserActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only log POST, PUT, PATCH, DELETE requests
        if (auth()->check() && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            SystemLog::create([
                'user_id'     => auth()->id(),
                'action'      => $request->method() . ' ' . $request->path(),
                'module'      => $this->resolveModule($request->path()),
                'description' => 'User performed ' . $request->method() . ' on ' . $request->path(),
                'ip_address'  => $request->ip(),
            ]);
        }

        return $response;
    }

    // Resolve which module the request belongs to
    private function resolveModule(string $path): string
    {
        if (str_contains($path, 'farmer'))       return 'Farmers';
        if (str_contains($path, 'intervention')) return 'Interventions';
        if (str_contains($path, 'master-list'))  return 'Master Lists';
        if (str_contains($path, 'report'))       return 'Reports';
        if (str_contains($path, 'account'))      return 'Accounts';
        if (str_contains($path, 'system-log'))   return 'System Logs';
        return 'General';
    }
}