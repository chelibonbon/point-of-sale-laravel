<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class LogActivity
{
    public function handle(Request $request, Closure $next)
    {
        try {
            $response = $next($request);
            
            // Only log authenticated users and specific routes
            if (Auth::check() && $this->shouldLog($request)) {
                $this->logActivity($request);
            }
            
            return $response;
        } catch (\Exception $e) {
            // If logging fails, continue with the request
            return $next($request);
        }
    }
    
    private function shouldLog(Request $request)
    {
        try {
            // Don't log GET requests for performance
            if ($request->isMethod('GET')) {
                return false;
            }
            
            // Don't log AJAX requests
            if ($request->ajax()) {
                return false;
            }
            
            // Don't log specific routes
            $excludedRoutes = [
                'login',
                'logout',
                'system.log-activity',
            ];
            
            $routeName = $request->route() ? $request->route()->getName() : null;
            return !in_array($routeName, $excludedRoutes);
        } catch (\Exception $e) {
            return false;
        }
    }
    
    private function logActivity(Request $request)
    {
        try {
            $action = $this->getAction($request);
            $description = $this->getDescription($request, $action);
            
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'module' => $this->getModule($request),
                'description' => $description,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        } catch (\Exception $e) {
            // Silently fail to avoid breaking the application
        }
    }
    
    private function getAction(Request $request)
    {
        try {
            $method = $request->method();
            $routeName = $request->route() ? $request->route()->getName() : '';
            
            if ($method === 'POST') {
                if (str_contains($routeName, 'store')) {
                    return 'create';
                } elseif (str_contains($routeName, 'import')) {
                    return 'import';
                }
            } elseif ($method === 'PUT' || $method === 'PATCH') {
                return 'update';
            } elseif ($method === 'DELETE') {
                return 'delete';
            }
            
            return $method;
        } catch (\Exception $e) {
            return 'unknown';
        }
    }
    
    private function getModule(Request $request)
    {
        try {
            $routeName = $request->route() ? $request->route()->getName() : '';
            
            if (str_contains($routeName, 'products')) {
                return 'products';
            } elseif (str_contains($routeName, 'categories')) {
                return 'categories';
            } elseif (str_contains($routeName, 'kasir')) {
                return 'kasir';
            } elseif (str_contains($routeName, 'transaction-history')) {
                return 'transactions';
            } elseif (str_contains($routeName, 'financial-report')) {
                return 'reports';
            } elseif (str_contains($routeName, 'system')) {
                return 'system';
            }
            
            return 'general';
        } catch (\Exception $e) {
            return 'general';
        }
    }
    
    private function getDescription(Request $request, $action)
    {
        try {
            $routeName = $request->route() ? $request->route()->getName() : '';
            $user = Auth::user();
            
            if (str_contains($routeName, 'products')) {
                if ($action === 'create') {
                    return 'Created new product';
                } elseif ($action === 'update') {
                    return 'Updated product';
                } elseif ($action === 'delete') {
                    return 'Deleted product';
                }
            } elseif (str_contains($routeName, 'categories')) {
                if ($action === 'create') {
                    return 'Created new category';
                } elseif ($action === 'update') {
                    return 'Updated category';
                } elseif ($action === 'delete') {
                    return 'Deleted category';
                }
            } elseif (str_contains($routeName, 'kasir')) {
                if ($action === 'create') {
                    return 'Created new transaction';
                }
            } elseif (str_contains($routeName, 'system.settings')) {
                return 'Updated system settings';
            } elseif (str_contains($routeName, 'system.hak-akses')) {
                if ($action === 'create') {
                    return 'Created new user';
                } elseif ($action === 'update') {
                    return 'Updated user';
                } elseif ($action === 'delete') {
                    return 'Deleted user';
                }
            } elseif (str_contains($routeName, 'system.backup-database')) {
                if ($action === 'import') {
                    return 'Imported database';
                } elseif ($action === 'export') {
                    return 'Exported database';
                }
            }
            
            return "Performed {$action} action";
        } catch (\Exception $e) {
            return "Performed action";
        }
    }
}
