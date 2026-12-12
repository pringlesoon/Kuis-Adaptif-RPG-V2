<?php
namespace App\Http\Middleware;
use App\Services\GamificationService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
class SyncGamification {
 public function handle(Request $request, Closure $next) {
  $response=$next($request);
  if($response instanceof JsonResponse && $response->isSuccessful()) {
   $data=$response->getData(true);
   if(($data['finished']??false) && isset($data['result']['session_id'])) {
    $data['gamification']=app(GamificationService::class)->sync($request->user()->id,(int)$data['result']['session_id']);
    $response->setData($data);
   }
  }
  return $response;
 }
}
