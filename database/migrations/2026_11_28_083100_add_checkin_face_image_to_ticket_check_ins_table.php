<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ticket_check_ins', function (Blueprint $table) {
            $table->string('checkin_face_image')
                ->nullable()
                ->after('verification_method');
        });
    }

    public function down(): void
    {
        Schema::table('ticket_check_ins', function (Blueprint $table) {
            $table->dropColumn('checkin_face_image');
        });
    }
};
