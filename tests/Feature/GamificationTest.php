<?php
namespace Tests\Feature;
use App\Models\{User,Question,LearningSession,LearningProgress};
use Database\Seeders\RpgSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class GamificationTest extends TestCase {
 use RefreshDatabase;
 protected function setUp():void {parent::setUp();$this->seed(RpgSeeder::class);$this->actingAs(User::factory()->create());}
 public function test_character_persists_and_is_isolated():void {
  $v=['nama'=>'Bima','avatar'=>2,'kelas'=>'ksatria','warna'=>'#F97316'];
  $this->postJson('/learning/character',$v)->assertOk()->assertJsonPath('character.nama','Bima');
  $this->getJson('/learning/progress')->assertOk()->assertJsonPath('character.avatar',2);
  $this->actingAs(User::factory()->create())->getJson('/learning/progress')->assertJsonPath('character',null);
 }
 public function test_invalid_character_rejected():void {$this->postJson('/learning/character',['nama'=>'Bima','avatar'=>99,'kelas'=>'x','warna'=>'red'])->assertUnprocessable();}
 public function test_completed_exam_updates_xp_once():void {
  $d=$this->postJson('/learning/exam/start')->assertCreated()->json();
  foreach($d['questions'] as $item){$q=Question::where('question_code',$item['qid'])->firstOrFail();$this->postJson('/learning/exam/answer',['session_id'=>$d['session_id'],'qid'=>$q->question_code,'selected_index'=>$q->correct_index])->assertOk();}
  $this->postJson('/learning/exam/submit',['session_id'=>$d['session_id']])->assertOk()->assertJsonPath('gamification.xp',100)->assertJsonPath('gamification.level',2)->assertJsonPath('gamification.streak',1);
  for($i=0;$i<2;$i++)$this->getJson('/learning/progress')->assertOk()->assertJsonPath('xp',100)->assertJsonPath('level',2)->assertJsonPath('badges',fn($badges)=>in_array('lulus-ujian',$badges,true));
  $this->assertDatabaseHas('learning_progress',['user_id'=>auth()->id(),'total_xp'=>100,'level'=>2]);
 }
 public function test_blank_exam_does_not_create_streak():void {
  $d=$this->postJson('/learning/exam/start')->assertCreated()->json();$this->postJson('/learning/exam/submit',['session_id'=>$d['session_id']])->assertOk()->assertJsonPath('gamification.streak',0);
 }
 public function test_seven_distinct_days_and_expired_streak():void {
  $q=Question::firstOrFail();
  for($i=6;$i>=0;$i--){$s=LearningSession::create(['user_id'=>auth()->id(),'topic_id'=>$q->topic_id,'session_type'=>'latihan','total_questions'=>1,'correct_answers'=>1,'xp_earned'=>10,'started_at'=>now()->subDays($i),'completed_at'=>now()->subDays($i)]);$s->answers()->create(['question_id'=>$q->id,'selected_index'=>$q->correct_index,'is_correct'=>true,'difficulty'=>$q->difficulty]);}
  $this->getJson('/learning/progress')->assertOk()->assertJsonPath('streak',7)->assertJsonPath('badges',fn($badges)=>in_array('streak-7',$badges,true));
  $this->travel(2)->days();$this->getJson('/learning/progress')->assertOk()->assertJsonPath('streak',0)->assertJsonPath('badges',fn($badges)=>in_array('streak-7',$badges,true));$this->travelBack();
 }
}
