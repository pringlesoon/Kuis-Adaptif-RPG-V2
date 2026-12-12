<?php
namespace App\Http\Controllers;
use App\Models\{LearningSession,Question,QuestionProgress,Topic};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class IntegrationController extends Controller {
 public function progress(Request $r) {
  $uid=$r->user()->id;
  $game=app(\App\Services\GamificationService::class)->sync($uid);
  $rows=QuestionProgress::where('user_id',$uid)->with('question')->get();
  $sessions=LearningSession::where('user_id',$uid)->whereNotNull('completed_at')->get();
  return response()->json([...$game,'character'=>CharacterController::payload($r->user()->character()->first()),'mastered'=>$rows->where('mastered',true)->map(fn($p)=>$p->question->question_code)->values(),'due'=>$rows->where('due',true)->map(fn($p)=>$p->question->question_code)->values(),'attempts'=>$rows->sum('attempts'),'correct'=>$rows->sum('correct_attempts'),'xp'=>$sessions->sum('xp_earned'),'practice'=>$sessions->where('session_type','latihan')->count(),'exam'=>$sessions->where('session_type','ujian')->count(),'topics'=>Topic::whereIn('id',$sessions->where('session_type','latihan')->pluck('topic_id'))->pluck('slug'),'last_topic'=>Topic::find($sessions->where('session_type','latihan')->sortByDesc('completed_at')->first()?->topic_id)?->slug,'bank'=>$r->session()->get('extra_time.'.$uid,0)]);
 }
 private function active(Request $r,string $key): array {
  $s=$r->session()->get($key); abort_unless($s && $s['user_id']===$r->user()->id,404,'Tidak ada sesi aktif.');
  $m=LearningSession::whereKey($s['session_id'])->where('user_id',$r->user()->id)->whereNull('completed_at')->firstOrFail(); return [$s,$m];
 }
 public function skills(Request $r) {
  [$s,$m]=$this->active($r,'learning_state'); $v=$r->validate(['session_id'=>'required|integer','skill'=>'required|in:hint,time','qid'=>'required|string']);
  abort_unless($m->id===(int)$v['session_id'],403); $q=Question::findOrFail($s['current_question_id']); abort_unless($q->question_code===$v['qid'],422);
  $k='skills.'.$m->id; $a=$r->session()->get($k,['hints'=>3,'times'=>2,'used'=>[]]); $hint=null;
  if($v['skill']==='hint'){abort_if($s['pending_answer']!==null,422); if(!in_array($q->id,$a['used'],true)){abort_if($a['hints']<=0,422); $a['hints']--; $a['used'][]=$q->id;} $hint=$q->hint;}
  else {abort_if($a['times']<=0,422); $a['times']--; $b='extra_time.'.$r->user()->id; $r->session()->put($b,$r->session()->get($b,0)+60);}
  $r->session()->put($k,$a); return response()->json(['hint'=>$hint,'hints'=>$a['hints'],'times'=>$a['times'],'bank'=>$r->session()->get('extra_time.'.$r->user()->id,0)]);
 }
 public function status(Request $r){[$s,$m]=$this->active($r,'learning_state'); $a=$r->session()->get('skills.'.$m->id,['hints'=>3,'times'=>2,'used'=>[]]); $q=Question::findOrFail($s['current_question_id']); return response()->json(['mode'=>$m->session_type,'topic'=>$m->topic?->slug,'hints'=>$a['hints'],'times'=>$a['times'],'hint'=>in_array($q->id,$a['used'],true)?$q->hint:null]);}
 public function cancel(Request $r){$v=$r->validate(['mode'=>'required|in:learning,exam','session_id'=>'required|integer']); $key=$v['mode']==='exam'?'exam_state':'learning_state'; [$s,$m]=$this->active($r,$key); abort_unless($m->id===(int)$v['session_id'],403); if($key==='exam_state' && now()->timestamp >= $s['deadline']) return app(ExamController::class)->current($r); $m->delete(); $r->session()->forget([$key,'skills.'.$m->id]); return response()->json(['success'=>true]);}
 public function startLearning(Request $r){$this->guardExam($r); return app(LearningSessionController::class)->start($r);}
 public function startReview(Request $r){$this->guardExam($r); return app(LearningSessionController::class)->startReview($r);}
 private function guardExam(Request $r){$s=$r->session()->get('exam_state'); abort_if($s && $s['user_id']===$r->user()->id && LearningSession::whereKey($s['session_id'])->whereNull('completed_at')->exists(),409,'Selesaikan ujian terlebih dahulu.');}
}
