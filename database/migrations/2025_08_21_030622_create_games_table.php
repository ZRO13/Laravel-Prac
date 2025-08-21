<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_home');
            $table->integer('pts_team');
            $table->integer('pts_op_team');
            $table->string( 'name_op_team_op',200);
            $table->date(   'date_play');
            $table->timestamps();
            $table->foreign('team_id')->references('id')->on('teams');
            // $table->foreign('team_id')->references('id')->on('team');


            $table->unsignedBigInteger('team_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
