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

        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('film_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('ball');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        if (! $this->legacySchemaIsInstalled()) {
            Schema::dropIfExists('ratings');
        }
    }
};
