<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_submissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('form_id')
                ->constrained('forms')
                ->cascadeOnDelete();

            // Все значения полей в момент отправки
            $table->json('data');

            // Статус заявки: new, read, processed и т.п.
            $table->string('status')->default('new');

            // Техническая информация
            $table->string('ip_address', 45)->nullable(); // IPv4 / IPv6
            $table->text('user_agent')->nullable();
            $table->text('referer')->nullable();

            $table->timestamps();

            // Индекс для выборки заявок конкретной формы
            $table->index(['form_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_submissions');
    }
};
