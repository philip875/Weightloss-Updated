<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyDoctorIdOnOrdersTable extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
             $table->dropForeign(['doctor_id']);
            $table->unsignedBigInteger('doctor_id')->nullable()->change();
            $table->foreign('doctor_id')
                  ->references('id')->on('doctors')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['doctor_id']);
            $table->unsignedBigInteger('doctor_id')->nullable(false)->change();
            $table->foreign('doctor_id')
                  ->references('id')->on('doctors')
                  ->onDelete('cascade');
        });
    }
}
