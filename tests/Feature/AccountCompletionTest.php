<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{Hash,Password,Notification,DB};
use Illuminate\Auth\Notifications\ResetPassword;
use Tests\TestCase;
class AccountCompletionTest extends TestCase {
 use RefreshDatabase;
 public function test_guest_rejected():void{foreach(['name','password','sus'] as $p)$this->postJson('/account/'.$p)->assertUnauthorized();}
 public function test_name_isolated():void{$u=User::factory()->create();$other=User::factory()->create();$this->actingAs($u)->postJson('/account/name',['name'=>'Nama Baru','user_id'=>$other->id])->assertOk();$this->assertSame('Nama Baru',$u->fresh()->name);$this->assertSame($other->name,$other->fresh()->name);}
 public function test_wrong_password_rejected():void{$u=User::factory()->create();$this->actingAs($u)->postJson('/account/password',['current_password'=>'wrong','password'=>'NewPass123','password_confirmation'=>'NewPass123'])->assertUnprocessable();$this->assertSame($u->password,$u->fresh()->password);}
 public function test_password_changed():void{$u=User::factory()->create(['password'=>Hash::make('OldPass123')]);$this->actingAs($u)->postJson('/account/password',['current_password'=>'OldPass123','password'=>'NewPass123','password_confirmation'=>'NewPass123'])->assertOk();$this->assertTrue(Hash::check('NewPass123',$u->fresh()->password));}
 public function test_reset_token_single_use():void{$u=User::factory()->create();$token=Password::broker()->createToken($u);$data=['email'=>$u->email,'token'=>$token,'password'=>'NewPass123','password_confirmation'=>'NewPass123'];$this->postJson('/auth/reset-password',$data)->assertOk();$this->assertTrue(Hash::check('NewPass123',$u->fresh()->password));$this->postJson('/auth/reset-password',$data)->assertUnprocessable();}
 public function test_forgot_generic():void{Notification::fake();$u=User::factory()->create();$a=$this->postJson('/auth/forgot-password',['email'=>$u->email])->assertOk()->json();$b=$this->postJson('/auth/forgot-password',['email'=>'missing@example.com'])->assertOk()->json();$this->assertSame($a,$b);Notification::assertSentTo($u,ResetPassword::class);}
 public function test_sus_server_score_and_unique():void{$u=User::factory()->create();$this->actingAs($u)->postJson('/account/sus',['consent'=>true,'answers'=>[5,1,5,1,5,1,5,1,5,1],'score'=>0])->assertOk()->assertJsonPath('score',100);$this->postJson('/account/sus',['consent'=>true,'answers'=>array_fill(0,10,3)])->assertOk()->assertJsonPath('score',100);$this->assertDatabaseCount('sus_responses',1);}
 public function test_sus_invalid():void{$this->actingAs(User::factory()->create())->postJson('/account/sus',['answers'=>array_fill(0,10,6)])->assertUnprocessable();$this->assertDatabaseCount('sus_responses',0);}
}
