<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Cache,DB};
use Illuminate\Contracts\Cache\LockTimeoutException;
use App\Models\LearningSession;
class SecureLearning {
 public function handle(Request $r, Closure $next) {
  $uid=$r->user()->id;
  try {
   return Cache::lock('rpg-user:'.$uid,60)->block(10,function() use($r,$next,$uid){
    $before=$r->session()->all();
    try {
     return DB::transaction(function() use($r,$next,$uid,$before){
      if(in_array($r->route()->getName(),['learning.start','learning.review.start','learning.exam.start','learning.answer','learning.retry','learning.next','learning.skills','learning.exam.answer','learning.exam.flag','learning.exam.submit','learning.exam.current','learning.current'],true)) {
       $owned=[];
       foreach(['learning_state','exam_state'] as $key){$s=$r->session()->get($key);if($s && $s['user_id']===$uid)$owned[]=$s['session_id'];}
       // Reject sessions from another browser while recent; stale rows are retained for audit.
       abort_if(LearningSession::where('user_id',$uid)->whereNull('completed_at')->whereNotIn('id',$owned)->where('updated_at','>=',now()->subHours(2))->exists(),409,'Masih ada sesi aktif di browser lain.');
      }
      $response=$next($r);
      if($response->getStatusCode()>=400) throw new \Illuminate\Http\Exceptions\HttpResponseException($response);
      foreach(['learning_state','exam_state'] as $key){$s=$r->session()->get($key);if($s && $s['user_id']===$uid)LearningSession::whereKey($s['session_id'])->where('user_id',$uid)->whereNull('completed_at')->update(['updated_at'=>now()]);}
      return $response;
     });
    } catch(\Throwable $e){$r->session()->flush();$r->session()->put($before);throw $e;}
   });
  } catch(\Illuminate\Database\QueryException $e){if(in_array((int)($e->errorInfo[1]??0),[5,6],true)){return response()->json(['message'=>'Database sedang sibuk. Coba lagi.'],503)->header('Retry-After','2');}throw $e;} catch(LockTimeoutException $e){return response()->json(['message'=>'Sistem sedang memproses aktivitas akun. Coba lagi.'],409);}
 }
}
