<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('helpdesk_requests',function(Blueprint $t){$t->id();$t->string('name',120);$t->string('contact',120);$t->string('request_type',80);$t->text('description');$t->string('status',20)->default('open');$t->timestamps();});}public function down():void{Schema::dropIfExists('helpdesk_requests');}};
