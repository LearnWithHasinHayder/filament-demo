<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TextArea;
use Filament\Forms\Components\Select;
use App\Enums\StatusEnum;

class ProductForm {
    public static function configure(Schema $schema): Schema {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('name')
                    ->label('Name')
                    ->required(),

                TextArea::make('description')
                    ->label('Description')
                    ->required(),

                TextInput::make('price')
                    ->label('Price')
                    ->prefix('$')
                    ->required()
                    ->minValue(10)
                    ->maxValue(100)
                    ->numeric()
                    ->step(0.01),

                Select::make('category_id')
                    ->label('Category')
                    ->relationship('category','name')
                    ->nullable(),

                Select::make('tags')
                    ->label('Tags')
                    ->relationship('tags','name')
                    ->nullable()
                    ->multiple(),

                Select::make('status')
                    ->label('status')
                    // ->options([
                    //     'active' => 'Active',
                    //     'inactive' => 'Inactive'
                    // ])
                    ->options(StatusEnum::class)
                    ->default('active')
            ]);
    }
}
