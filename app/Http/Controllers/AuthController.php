<?php
namespace App\Http\Controllers;
use App\Models\{User,LearningProgress};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB};
class AuthController extends Controller {
 private function normalize(Request $r):void {if(is_string($r->input('email')))$r->merge(['email'=>strtolower(trim($r->input('email')))]);}
 public function register(Request $r){
  $this->normalize($r);
  $v=$r->validate(['name'=>'required|string|max:100','email'=>'required|string|email|max:255|unique:users,email','password'=>'required|string|min:8|max:72']);
  if(strlen($v['password'])>72)return response()->json(['message'=>'Kata sandi maksimal 72 byte.','errors'=>['password'=>['Kata sandi maksimal 72 byte.']]],422);
  $u=DB::transaction(function()use($v){$u=User::create($v);LearningProgress::create(['user_id'=>$u->id,'total_xp'=>0,'level'=>1,'study_streak'=>0]);return $u;});
  Auth::login($u);$r->session()->regenerate();return response()->json(['success'=>true,'message'=>'Pendaftaran berhasil.','user'=>$u,'has_character'=>false,'csrf_token'=>csrf_token()],201);
 }
 public function login(Request $r){$this->normalize($r);$v=$r->validate(['email'=>'required|string|email|max:255','password'=>'required|string|max:72']);if(strlen($v['password'])>72||!Auth::attempt($v))return response()->json(['success'=>false,'message'=>'Email atau kata sandi salah. Periksa lagi lalu coba masuk.'],422);$r->session()->regenerate();$u=$r->user();return response()->json(['success'=>true,'message'=>'Berhasil masuk.','user'=>$u,'has_character'=>$u->character()->exists(),'csrf_token'=>csrf_token()]);}
 public function me(Request $r){$u=$r->user();return response()->json(['success'=>true,'user'=>$u,'has_character'=>$u->character()->exists(),'csrf_token'=>csrf_token()]);}
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return response()->json(['success'=>true,'message'=>'Berhasil keluar dari akun.','csrf_token'=>csrf_token()]);}
}
