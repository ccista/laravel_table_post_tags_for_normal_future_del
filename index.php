<?php
/****** 1 *******/
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_tags', function (Blueprint $table) {

            $table->id();

            $table->foreignId('post_id')
                ->constrained('posts')
                ->cascadeOnDelete();

            $table->foreignId('tag_id')
                ->constrained('tags')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_tags');
    }
};


/****
* Но для таблицы связи many-to-many (posts ↔ tags) обычно делают ещё проще: *
******/
/****** 2 *******/
Schema::create('post_tag', function (Blueprint $table) {

    $table->foreignId('post_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->foreignId('tag_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->primary(['post_id', 'tag_id']);
});

/*****
* Чем это лучше вашего варианта?
*Ваш код:
*******/
$table->unsignedBigInteger('post_id');
$table->index('post_id', 'post_tag_post_idx');

$table->foreign('post_id', 'post_tag_post_fk')
      ->on('posts')
      ->references('id');

/****** Laravel сокращает до одной строки: *******/

$table->foreignId('post_id')
      ->constrained()
      ->cascadeOnDelete();

/****** 
Laravel автоматически:

создаст поле unsignedBigInteger;
создаст индекс;
создаст внешний ключ;
правильно назовёт ключ;
добавит каскадное удаление.

То есть вместо 6–7 строк получается одна.
*******/
