<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forms', function (Blueprint $table) {
            $table->id();

            // Внутреннее название формы (admin)
            $table->string('name');

            // Уникальный slug, по которому будем находить форму
            $table->string('slug')->unique();

            // Заголовок и описание на фронте
            $table->string('title')->nullable();
            $table->text('description')->nullable();

            // Сообщение после успешной отправки
            $table->text('success_message')->nullable();

            // Массив email'ов для уведомления (JSON)
            $table->json('notification_emails')->nullable();

            // Telegram chat id (строка, т.к. chat_id может быть большим числом или @username)
            $table->string('telegram_chat_id')->nullable();

            // Опционально: id треда в супергруппе / топике
            $table->string('telegram_thread_id')->nullable();

            // Флаг активности формы
            $table->boolean('is_active')->default(true);

            // Доп. настройки формы (кнопка, темы, капча и т.п.)
            $table->json('settings')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forms');
    }
};
