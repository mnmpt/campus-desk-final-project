<?php

namespace App\Filament\Resources\Courses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('code')
                    ->unique(ignoreRecord: true)
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('credits')
                    ->required()
                    ->numeric()
                    ->default(3),
                TextInput::make('capacity')
                    ->required()
                    ->numeric()
                    ->default(30),
                DatePicker::make('starts_on'),
                DatePicker::make('ends_on'),
                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'upcoming' => 'Upcoming',
                        'completed' => 'Completed',
                    ])
                    ->required()
                    ->default('active'),
            ]);
    }
}
