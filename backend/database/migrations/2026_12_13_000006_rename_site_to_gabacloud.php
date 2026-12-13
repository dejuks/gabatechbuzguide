<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Pages seeded earlier still carry the old site name. */
    public function up(): void
    {
        foreach (DB::table('articles')->get(['id', 'title', 'excerpt', 'body']) as $row) {
            $changes = [];
            foreach (['title', 'excerpt', 'body'] as $column) {
                if ($row->$column !== null && str_contains($row->$column, 'TechBizGuide')) {
                    $changes[$column] = str_replace('TechBizGuide', 'GabaCloud', $row->$column);
                }
            }
            if ($changes) {
                DB::table('articles')->where('id', $row->id)->update($changes);
            }
        }
    }

    public function down(): void
    {
        // The old name is not restored.
    }
};
