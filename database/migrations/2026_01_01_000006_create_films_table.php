<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

require_once __DIR__.'/support/DetectsLegacyKinotowerMigration.php';

return new class extends Migration
{
    use DetectsLegacyKinotowerMigration;

    public function up(): void
    {
        if ($this->legacySchemaIsInstalled()) {
            return;
        }

        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->foreignId('country_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('duration');
            $table->year('year_of_issue');
            $table->unsignedTinyInteger('age');
            $table->string('link_img')->nullable();
            $table->string('link_kinopoisk')->nullable();
            $table->string('link_video');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        if (! $this->legacySchemaIsInstalled()) {
            Schema::dropIfExists('films');
        }
    }
};
