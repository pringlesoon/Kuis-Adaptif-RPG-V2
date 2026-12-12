<?php
namespace App\Services;

use App\Models\{Badge, LearningProgress, LearningSession, QuestionProgress, Topic, UserBadge};
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

class GamificationService
{
    public function sync(int $uid, ?int $completedId = null): array
    {
        return DB::transaction(function () use ($uid, $completedId) {
            $sessions = LearningSession::where('user_id', $uid)->whereNotNull('completed_at')->with('answers')->orderBy('completed_at')->orderBy('id')->get();
            $practice = $sessions->where('session_type', 'latihan');
            $xp = (int) $sessions->sum('xp_earned');
            $level = 1; $remaining = $xp; $needed = 100;
            while ($remaining >= $needed) { $remaining -= $needed; $level++; $needed += 50; }
            $zone = config('app.timezone');
            $days = $sessions->filter(fn($s) => $s->answers->contains(fn($a) => $a->selected_index !== null))
                ->map(fn($s) => $s->completed_at->copy()->setTimezone($zone)->toDateString())->unique()->sort()->values();
            $last = null; $streak = 0; $best = 0;
            foreach ($days as $day) {
                $streak = $last && CarbonImmutable::parse($last, $zone)->addDay()->toDateString() === $day ? $streak + 1 : 1;
                $best = max($best, $streak); $last = $day;
            }
            $today = CarbonImmutable::now($zone);
            $active = in_array($last, [$today->toDateString(), $today->subDay()->toDateString()], true) ? $streak : 0;
            LearningProgress::updateOrCreate(['user_id'=>$uid], ['total_xp'=>$xp,'level'=>$level,'study_streak'=>$active,'last_study_date'=>$last]);
            $mastered = QuestionProgress::where('user_id',$uid)->where('mastered',true)->with('question')->get()->groupBy(fn($p)=>$p->question->topic_id);
            $due = QuestionProgress::where('user_id',$uid)->where('due',true)->exists();
            $perfect = $practice->contains(function($s){
                $full = $s->answers->sum(fn($a)=>match((int)$a->difficulty){1=>10,2=>15,3=>20,default=>0});
                return $s->total_questions > 0 && $s->answers->count()===(int)$s->total_questions && (int)$s->correct_answers===(int)$s->total_questions && (int)$s->xp_earned===(int)$full;
            });
            $clean = !$due && $sessions->contains(fn($s)=>$s->id===$completedId && $s->session_type==='review');
            $rules = [
                'langkah-pertama'=>$practice->isNotEmpty(), 'penjelajah'=>$practice->pluck('topic_id')->filter()->unique()->count()>=4,
                'sempurna'=>$perfect, 'topik-tuntas'=>Topic::withCount('questions')->get()->contains(fn($t)=>$t->questions_count>0 && ($mastered->get($t->id)?->count()??0)===$t->questions_count),
                'lulus-ujian'=>$sessions->where('session_type','ujian')->contains(fn($s)=>$s->passed===true),
                'pengulangan-bersih'=>$clean, 'level-3'=>$level>=3, 'streak-7'=>$best>=7,
            ];
            $new=[];
            foreach (Badge::whereIn('code',array_keys(array_filter($rules)))->get() as $badge) {
                $row=UserBadge::firstOrCreate(['user_id'=>$uid,'badge_id'=>$badge->id],['earned_at'=>now()]);
                if($row->wasRecentlyCreated) $new[]=$badge->code;
            }
            $badges=Badge::whereIn('id',UserBadge::where('user_id',$uid)->select('badge_id'))->pluck('code')->all();
            return ['xp'=>$xp,'level'=>$level,'streak'=>$active,'last_study_date'=>$last,'badges'=>$badges,'new_badges'=>$new];
        });
    }
}
