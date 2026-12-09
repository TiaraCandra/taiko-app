<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surveys', function (Blueprint $table) {$table->string('invite_token', 64)->nullable()->index()->after('business_sector');
            $table->string('respondent_name')->nullable()->after('invite_token');$table->string('respondent_role')->nullable()->after('respondent_name');
        });
    }

    public function down(): void
    {
        Schema::table('surveys', function (Blueprint $table) {
            $table->dropIndex(['invite_token']);$table->dropColumn(['invite_token', 'respondent_name', 'respondent_role']);
        });
    }
};