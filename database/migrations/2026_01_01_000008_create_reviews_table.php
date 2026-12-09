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

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('film_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('message');
            $table->boolean('is_approved')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        if (! $this->legacySchemaIsInstalled()) {
            Schema::dropIfExists('reviews');
        }
    }
};
