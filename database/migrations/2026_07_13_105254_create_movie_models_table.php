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
        Schema::create('movie_models', function (Blueprint $table) {
         $table->id();
         $table->string('name');
         $table->string('email');
         $table->string('password')->default('movie@123');
         $table->string('movie_code');
         $table->integer('duration');
         $table->foreignId('movie_genres_id');
         $table->string('status')->default('booking under review');
         

         $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movie_models');
    }
};
