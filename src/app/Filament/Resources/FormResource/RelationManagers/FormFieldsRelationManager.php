<?php

namespace App\Filament\Resources\FormResource\RelationManagers;

use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\RelationManagers\RelationManager;

class FormFieldsRelationManager extends RelationManager
{
    /**
     * Имя отношения в модели Form: $form->fields()
     */
    protected static string $relationship = 'fields';

    protected static ?string $title = 'Поля формы';

    protected static ?string $recordTitleAttribute = 'label';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\TextInput::make('name')
                ->label('Системное имя (name)')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('label')
                ->label('Подпись на сайте')
                ->required()
                ->maxLength(255),

            Forms\Components\Select::make('type')
                ->label('Тип поля')
                ->options([
                    'text' => 'Текст',
                    'email' => 'Email',
                    'tel' => 'Телефон',
                    'textarea' => 'Многострочный текст',
                    'select' => 'Селект',
                    'checkbox' => 'Флажок',
                    'radio' => 'Радио-кнопки',
                ])
                ->required(),

            Forms\Components\Toggle::make('is_required')
                ->label('Обязательное')
                ->default(false),

            Forms\Components\TextInput::make('order')
                ->label('Порядок')
                ->numeric()
                ->default(0),

            Forms\Components\KeyValue::make('options')
                ->label('Опции (для select / radio)')
                ->keyLabel('Ключ')
                ->valueLabel('Значение')
                ->nullable(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order')
                    ->label('#')
                    ->sortable(),

                Tables\Columns\TextColumn::make('label')
                    ->label('Подпись')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('name')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('type')
                    ->label('Тип'),

                Tables\Columns\IconColumn::make('is_required')
                    ->label('Обяз.')
                    ->boolean(),
            ])
            ->defaultSort('order')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
}
