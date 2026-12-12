<?php
namespace Tests\Feature;
use App\Models\{User,LearningSession,Question};
use Database\Seeders\RpgSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class SecurityTest extends TestCase {
 use RefreshDatabase;
 protected function setUp():void{parent::setUp();$this->seed(RpgSeeder::class);}
 public function test_array_email_rejected():void{$this->postJson('/auth/login',['email'=>['bad'],'password'=>'password'])->assertUnprocessable()->assertJsonValidationErrors('email');}
 public function test_headers():void{$this->get('/')->assertOk()->assertHeader('X-Frame-Options','DENY')->assertHeader('X-Content-Type-Options','nosniff');}
 public function test_other_browser_active_session_rejected():void{$u=User::factory()->create();$this->actingAs($u);LearningSession::create(['user_id'=>$u->id,'session_type'=>'ujian','total_questions'=>10,'started_at'=>now()]);$this->postJson('/learning/start',['topic'=>'array'])->assertStatus(409);}
 public function test_foreign_session_does_not_block_user():void{$u=User::factory()->create();LearningSession::create(['user_id'=>$u->id,'session_type'=>'ujian','total_questions'=>10,'started_at'=>now()]);$this->actingAs(User::factory()->create())->postJson('/learning/start',['topic'=>'array'])->assertCreated();}
 public function test_client_xp_ignored():void{$this->actingAs(User::factory()->create());$d=$this->postJson('/learning/exam/start',['duration_seconds'=>999999])->assertCreated()->assertJsonPath('duration_seconds',600)->json();$this->postJson('/learning/exam/submit',['session_id'=>$d['session_id'],'xp'=>99999,'score'=>100,'passed'=>true])->assertOk()->assertJsonPath('result.xp',0)->assertJsonPath('result.score',0)->assertJsonPath('result.passed',false);}
 public function test_foreign_session_id_rejected():void{$this->actingAs(User::factory()->create());$d=$this->postJson('/learning/exam/start')->assertCreated()->json();$this->postJson('/learning/exam/submit',['session_id'=>$d['session_id']+100])->assertForbidden();$this->getJson('/learning/exam/current')->assertOk()->assertJsonPath('session_id',$d['session_id']);}
}
