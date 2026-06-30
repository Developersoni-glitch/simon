<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use App\Helpers\helper;
class FrontMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if(!file_exists(storage_path() . "/installed")) {
            return redirect('install');
            exit;
        }
        
        // Skip middleware for landing pages - single user setup
        if (!$request->vendor) {
            return $next($request);
        }
        
        $user = User::where('slug',$request->vendor)->first();
        if (!$user) {
            abort(404, 'Store not found');
        }
        $vendor_id = $user->id;
        
        // Helper::language($vendor_id);
        $settings = helper::appdata($vendor_id);
        if ($settings && $settings->maintenance_mode == 1) {
            return response(view('errors.maintenance'));
        }
        
        $checkplan = helper::checkplan($vendor_id, '3');
        $v = json_decode(json_encode($checkplan), true);
        if (isset($v['original']['status']) && $v['original']['status'] == 2) {
            return response(view('errors.accountdeleted'));
        }
        
        if ($user->is_available == 2) {
            return response(view('errors.accountdeleted'));
        }
        
        return $next($request);
    }
}
