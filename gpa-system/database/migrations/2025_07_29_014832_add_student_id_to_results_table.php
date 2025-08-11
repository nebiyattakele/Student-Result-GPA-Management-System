<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('results', function (Blueprint $table) {
            // Add student_id column
            $table->unsignedBigInteger('student_id')->after('id');

            // Define foreign key constraint
            $table->foreign('student_id')
                  ->references('id')
                  ->on('students')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('results', function (Blueprint $table) {
            // Drop the foreign key and column on rollback
            $table->dropForeign(['student_id']);
            $table->dropColumn('student_id');
        });
    }
};
