<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('post_models', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();//URL адрес поста
            $table->string('title');//Название
            $table->string('anons');//Краткое содержание
            $table->text('body');//Текст поста
            $table->boolean('is_published');//Опубликованно ли
            $table->dateTime('published_at')->nullable();//Когда опубликованно
            $table->string('image')->nullable();//Название изображения с диска
            $table->unsignedBigInteger('user_id')->nullable();//Id того кто запостил
            $table->timestamps();//Временные метки
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_models');
    }
};
