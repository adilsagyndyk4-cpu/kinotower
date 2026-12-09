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

        Schema::create('category_films', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('film_id')->constrained()->cascadeOnDelete();
            $table->unique(['category_id', 'film_id']);
        });
    }

    public function down(): void
    {
        if (! $this->legacySchemaIsInstalled()) {
            Schema::dropIfExists('category_films');
        }
    }
};
