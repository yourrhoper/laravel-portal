<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Создаёт таблицу комментариев к публикациям.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('post_id')->index(); // id публикации того же типа
            $table->foreign('post_id')->references('id')->on('posts')->cascadeOnDelete(); // каскадное удаление комментариев при удалении поста
            $table->foreignId('user_id')->index()->constrained()->cascadeOnDelete(); // каскадное удаление комментариев при удалении пользователя
            $table->text('body'); // текст комментария
            $table->timestamps(); // время создания и изменения
        });
    }

    /**
     * Удаляет таблицу комментариев при откате миграции.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
