<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('admins', function(Blueprint $t){$t->id();$t->string('name')->nullable();$t->string('email')->unique();$t->string('password');$t->rememberToken();$t->timestamps();});
  Schema::create('genders', function(Blueprint $t){$t->id();$t->string('name',10);});
  Schema::create('countries', function(Blueprint $t){$t->id();$t->string('name',50);});
  Schema::create('categories', function(Blueprint $t){$t->id();$t->string('name',150);$t->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();$t->softDeletes();});
  Schema::create('films', function(Blueprint $t){$t->id();$t->string('name',150);$t->foreignId('country_id')->constrained()->restrictOnDelete();$t->unsignedSmallInteger('duration');$t->year('year_of_issue');$t->unsignedTinyInteger('age');$t->string('link_img')->nullable();$t->string('link_kinopoisk')->nullable();$t->string('link_video');$t->timestamps();$t->softDeletes();});
  Schema::create('category_films', function(Blueprint $t){$t->id();$t->foreignId('category_id')->constrained()->cascadeOnDelete();$t->foreignId('film_id')->constrained()->cascadeOnDelete();$t->unique(['category_id','film_id']);});
  Schema::create('reviews', function(Blueprint $t){$t->id();$t->foreignId('film_id')->constrained()->cascadeOnDelete();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->text('message');$t->boolean('is_approved')->default(false);$t->timestamps();$t->softDeletes();});
  Schema::create('ratings', function(Blueprint $t){$t->id();$t->foreignId('film_id')->constrained()->cascadeOnDelete();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->unsignedTinyInteger('ball');$t->timestamps();});
  Schema::table('users',function(Blueprint $t){$t->foreign('gender_id')->references('id')->on('genders');});
 }
 public function down(): void {Schema::table('users',function(Blueprint $t){$t->dropForeign(['gender_id']);});foreach(['ratings','reviews','category_films','films','categories','countries','genders','admins'] as $name) Schema::dropIfExists($name);}
};