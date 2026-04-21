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
        Schema::create('advertises', function (Blueprint $table) {
            $table->id();
            $table->enum("ad_position", ["header", "home_page", "other_page"]);
            $table->string("image");
            $table->string("title")->nullable();
            $table->string("description")-> nullable();
            $table->string("redirect_url");
            $table->date("expiry_date");
            $table->string("company_name");
            $table->string("contact");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advertises');
    }
};
