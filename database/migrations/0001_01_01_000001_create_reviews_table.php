<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('author_name')->nullable();
            $table->string('author_email')->nullable();
            $table->tinyInteger('rating')->unsigned()->default(5);
            $table->string('title')->nullable();
            $table->text('body')->nullable();
            $table->enum('status',['pending','approved','rejected','spam'])->default('pending');
            $table->boolean('is_spam')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down() {
        Schema::dropIfExists('reviews');
    }
};
