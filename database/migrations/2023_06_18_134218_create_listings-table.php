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
        Schema::create('listings', function(Blueprint $table) {
            $table->id();
            // $table->string('UUIDV4');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('names');
            $table->string('childImage');
            $table->string('amountNeeded');
            $table->string('age');
            $table->string('dob');
            $table->string('childStatus');
            $table->string('childGender');
            $table->string('childClass');
            $table->string('childHobbies');
            $table->string('childProfession');
            $table->string('childDish');
            $table->string('contactPersonName');
            $table->string('contactPersonPhone');
            $table->string('contactPersonEmail');
            $table->string('contactPersonRelation');
            $table->string('childAddress');
            $table->string('childActive');
            $table->string('supportLink');
            $table->longText('childStory');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
