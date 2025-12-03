<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_fields', function (Blueprint $table) {
            $table->id();

            $table->foreignId('form_id')
                ->constrained('forms')
                ->cascadeOnDelete();

            // Тип поля: text, textarea, email, phone, select, radio, checkbox, date, number, file и т.п.
            $table->string('type');

            // Системное имя поля (slug), будет ключом в JSON data
            $table->string('name');

            // Подпись на форме
            $table->string('label');

            // Плейсхолдер (можно null)
            $table->string('placeholder')->nullable();

            // Подсказка под полем
            $table->text('help_text')->nullable();

            // Обязательность
            $table->boolean('is_required')->default(false);

            // Строка с правилами валидации Laravel (required|email|max:255 и т.п.)
            $table->string('validation_rules')->nullable();

            // Порядок вывода
            $table->unsignedInteger('order')->default(0);

            // Условная ширина поля (например, 12 = 100%, 6 = половина и т.п.)
            $table->unsignedTinyInteger('width')->default(12);

            // Опции для select/radio/checkbox в JSON
            $table->json('options')->nullable();

            // Значение по умолчанию
            $table->string('default_value')->nullable();

            // Флаг активности поля
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Индекс для быстрого сортирования полей одной формы
            $table->index(['form_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_fields');
    }
};
