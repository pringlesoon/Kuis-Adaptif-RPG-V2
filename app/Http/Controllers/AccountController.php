<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash,Password,DB};
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Validation\ValidationException;
class AccountController extends Controller {
 private function passwordRules(): array {return ['required','string','min:8','max:72','confirmed',function($a,$v,$fail){if(is_string($v)&&strlen($v)>72)$fail('Maksimal 72 byte.');}];}
 public function name(Request $r){$v=$r->validate(['name'=>'required|string|max:100']);$r->user()->update(['name'=>$v['name']]);return response()->json(['user'=>$r->user(),'message'=>'Nama berhasil diubah.']);}
 public function password(Request $r){$v=$r->validate(['current_password'=>'required|string|max:72','password'=>$this->passwordRules()]);if(strlen($v['current_password'])>72||!Hash::check($v['current_password'],$r->user()->password))throw ValidationException::withMessages(['current_password'=>'Kata sandi lama salah.']);$u=$r->user();$u->forceFill(['password'=>Hash::make($v['password']),'remember_token'=>Str::random(60)])->save();Password::broker()->deleteToken($u);$r->session()->regenerate();return response()->json(['message'=>'Kata sandi berhasil diubah.','csrf_token'=>csrf_token()]);}
 private function normalize(Request $r){if(is_string($r->input('email')))$r->merge(['email'=>strtolower(trim($r->input('email')))]);}
 public function forgot(Request $r){$this->normalize($r);$v=$r->validate(['email'=>'required|string|email|max:255']);Password::sendResetLink($v);return response()->json(['message'=>'Jika email terdaftar, tautan reset akan dikirim.']);}
 public function reset(Request $r){$this->normalize($r);$v=$r->validate(['email'=>'required|string|email|max:255','token'=>'required|string|max:255','password'=>$this->passwordRules()]);$status=\Illuminate\Support\Facades\Cache::lock('password-reset:'.hash('sha256',$v['email']),60)->block(10,fn()=>Password::reset($v,function($u,$password){$u->forceFill(['password'=>Hash::make($password),'remember_token'=>Str::random(60)])->save();event(new PasswordReset($u));}));if($status!==Password::PASSWORD_RESET)throw ValidationException::withMessages(['email'=>'Tautan reset tidak valid atau kedaluwarsa.']);return response()->json(['message'=>'Kata sandi berhasil diatur ulang. Silakan masuk.']);}
 public function sus(Request $r){$v=$r->validate(['consent'=>'accepted','answers'=>'required|array|size:10|list','answers.*'=>'required|integer|min:1|max:5']);$a=array_map('intval',$v['answers']);$sum=0;foreach($a as $i=>$x)$sum+= $i%2===0?$x-1:5-$x;$score=$sum*2.5;DB::table('sus_responses')->insertOrIgnore(['user_id'=>$r->user()->id,'answers'=>json_encode($a),'score'=>$score,'created_at'=>now(),'updated_at'=>now()]);$row=DB::table('sus_responses')->where('user_id',$r->user()->id)->first();return response()->json(['message'=>'Jawaban SUS tersimpan. Satu respons per akun.','score'=>(float)$row->score]);}
}
