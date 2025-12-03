<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FormResource\Pages;
use App\Filament\Resources\FormResource\RelationManagers\FormFieldsRelationManager;
use App\Models\Form;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class FormResource extends Resource
{
    protected static ?string $model = Form::class;

    // Filament 4: типы этих свойств поменялись
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static string|\UnitEnum|null $navigationGroup = null;

    protected static ?string $navigationLabel = 'Формы';

    protected static ?string $modelLabel = 'Форма';

    protected static ?string $pluralModelLabel = 'Формы';

    /**
     * Filament 4: вместо Forms\Form теперь используется Filament\Schemas\Schema
     */
    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\Section::make('Основное')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Название (админ)')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Активна')
                        ->default(true),
                ])
                ->columns(3),

            Forms\Components\Section::make('Тексты на сайте')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Заголовок')
                        ->maxLength(255),

                    Forms\Components\Textarea::make('description')
                        ->label('Описание')
                        ->rows(3),

                    Forms\Components\Textarea::make('success_message')
                        ->label('Сообщение после отправки')
                        ->rows(3),
                ]),

            Forms\Components\Section::make('Уведомления')
                ->schema([
                    Forms\Components\KeyValue::make('notification_emails')
                        ->label('Email-адреса для уведомлений')
                        ->keyLabel('Ключ (любой)')
                        ->valueLabel('Email')
                        ->addButtonLabel('Добавить email')
                        ->nullable(),

                    Forms\Components\TextInput::make('telegram_chat_id')
                        ->label('Telegram chat / канал / @username')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('telegram_thread_id')
                        ->label('ID треда (если используется)')
                        ->maxLength(255),
                ])
                ->columns(2),

            Forms\Components\Section::make('Доп. настройки')
                ->schema([
                    Forms\Components\KeyValue::make('settings')
                        ->label('Настройки (JSON)')
                        ->nullable()
                        ->keyLabel('Ключ')
                        ->valueLabel('Значение'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Название')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Активна')
                    ->boolean(),
                Tables\Columns\TextColumn::make('submissions_count')
                    ->label('Заявок')
                    ->counts('submissions'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Обновлено')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Активность')
                    ->trueLabel('Только активные')
                    ->falseLabel('Только выключенные'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            FormFieldsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListForms::route('/'),
            'create' => Pages\CreateForm::route('/create'),
            'edit' => Pages\EditForm::route('/{record}/edit'),
        ];
    }
}
