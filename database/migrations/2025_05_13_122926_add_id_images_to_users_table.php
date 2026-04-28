<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('id_front', 2048)->nullable()->after('doctor_id');
            $table->string('id_back', 2048)->nullable()->after('id_front');
            $table->string('side_body_photo', 2048)->nullable()->after('id_back');
            $table->string('front_body_photo', 2048)->nullable()->after('side_body_photo');
            $table->string('scale_photo', 2048)->nullable()->after('front_body_photo');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'id_front',
                'id_back',
                'side_body_photo',
                'front_body_photo',
                'scale_photo',
            ]);
        });
    }
};
