<?php
namespace App\Http\Controllers;
use App\Models\Character;
use Illuminate\Http\Request;
class CharacterController extends Controller {
 public static function payload(?Character $c): ?array {return $c?['nama'=>$c->name,'avatar'=>(int)$c->avatar,'kelas'=>$c->character_class,'warna'=>$c->color]:null;}
 public function save(Request $r) {
  $v=$r->validate(['nama'=>'required|string|max:16','avatar'=>'required|integer|min:0|max:5','kelas'=>'required|in:ksatria,penyihir,penjaga','warna'=>'required|in:#F97316,#0E7C7B,#2563EB,#A855F7,#EC4899,#16A34A']);
  $c=Character::updateOrCreate(['user_id'=>$r->user()->id],['name'=>$v['nama'],'avatar'=>(string)$v['avatar'],'character_class'=>$v['kelas'],'color'=>$v['warna']]);
  return response()->json(['character'=>self::payload($c)]);
 }
}
