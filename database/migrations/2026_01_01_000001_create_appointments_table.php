<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('appointments',function(Blueprint $t){$t->id();$t->string('name',120);$t->string('phone',20);$t->date('preferred_date')->nullable();$t->string('visit_type',60);$t->text('message')->nullable();$t->string('status',20)->default('pending');$t->timestamps();});}public function down():void{Schema::dropIfExists('appointments');}};
