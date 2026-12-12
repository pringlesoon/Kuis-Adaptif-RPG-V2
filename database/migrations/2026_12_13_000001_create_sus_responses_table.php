<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('sus_responses',function(Blueprint $t){$t->id();$t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();$t->json('answers');$t->decimal('score',5,2);$t->timestamps();});}public function down():void{Schema::dropIfExists('sus_responses');}};
