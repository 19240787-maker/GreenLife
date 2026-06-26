<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('customer_code')->nullable()->unique()->after('id');
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->string('contact_number')->nullable()->unique()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('customer_code');
        });
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn('contact_number');
        });
    }
};
