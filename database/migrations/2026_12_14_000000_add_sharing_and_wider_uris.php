<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * - projects.public: shared projects can be opened and voted on by every user
 * - links.source_node / target_node: concept URIs can be longer than 255 characters
 *
 * The API adds projects.public by itself when it is missing, so every step checks first.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('projects', 'public')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->boolean('public')->default(false)->after('file2_id');
            });
        }

        Schema::table('links', function (Blueprint $table) {
            $table->string('source_node', 1024)->change();
            $table->string('target_node', 1024)->change();
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('projects', 'public')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->dropColumn('public');
            });
        }
        // the URI columns stay wide: shortening them could truncate data
    }
};
