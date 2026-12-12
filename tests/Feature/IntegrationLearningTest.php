<?php
namespace Tests\Feature;
use App\Models\{User,Question};
use Database\Seeders\RpgSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class IntegrationLearningTest extends TestCase {
 use RefreshDatabase;
 protected function setUp():void{parent::setUp();$this->seed(RpgSeeder::class);$this->actingAs(User::factory()->create());}
 private function practice():array{return $this->postJson('/learning/start',['topic'=>'array'])->assertCreated()->json();}
 public function test_hint_is_server_owned():void{$d=$this->practice();$p=['session_id'=>$d['session_id'],'qid'=>$d['question']['qid'],'skill'=>'hint'];$this->postJson('/learning/skills',$p)->assertOk()->assertJsonPath('hints',2);$this->postJson('/learning/skills',$p)->assertOk()->assertJsonPath('hints',2);$this->getJson('/learning/status')->assertOk()->assertJsonPath('hints',2);}
 public function test_extra_time_is_limited_and_consumed():void{$d=$this->practice();$p=['session_id'=>$d['session_id'],'qid'=>$d['question']['qid'],'skill'=>'time'];$this->postJson('/learning/skills',$p)->assertOk()->assertJsonPath('bank',60);$this->postJson('/learning/skills',$p)->assertOk()->assertJsonPath('bank',120);$this->postJson('/learning/skills',$p)->assertUnprocessable();$this->postJson('/learning/cancel',['mode'=>'learning','session_id'=>$d['session_id']])->assertOk();$this->postJson('/learning/exam/start')->assertCreated()->assertJsonPath('duration_seconds',720);$this->getJson('/learning/progress')->assertOk()->assertJsonPath('bank',0);}
 public function test_practice_cannot_start_during_exam():void{$this->postJson('/learning/exam/start')->assertCreated();$this->postJson('/learning/start',['topic'=>'array'])->assertConflict();}
 public function test_cancel_allows_new_practice():void{$d=$this->practice();$this->postJson('/learning/cancel',['mode'=>'learning','session_id'=>$d['session_id']])->assertOk();$this->getJson('/learning/current')->assertNotFound();$this->practice();}
 public function test_progress_comes_from_server():void{$d=$this->practice();$q=Question::where('question_code',$d['question']['qid'])->firstOrFail();$this->postJson('/learning/answer',['session_id'=>$d['session_id'],'qid'=>$q->question_code,'selected_index'=>$q->correct_index])->assertOk();$this->getJson('/learning/progress')->assertOk()->assertJsonPath('attempts',1)->assertJsonPath('correct',1)->assertJsonPath('mastered.0',$q->question_code)->assertJsonPath('xp',0);}
}
