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

        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
        });
    }

    public function down(): void
    {
        if (! $this->legacySchemaIsInstalled()) {
            Schema::dropIfExists('countries');
        }
    }
};
