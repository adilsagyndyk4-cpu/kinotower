<?php

use Illuminate\Support\Facades\DB;

trait DetectsLegacyKinotowerMigration
{
    protected function legacySchemaIsInstalled(): bool
    {
        // The first release created all catalog tables in a single migration.
        return DB::table('migrations')->where('migration', '2026_01_01_000001_create_kinotower_tables')->exists();
    }
}
