<?php

namespace App\Filament\Resources\Enrollments\Schemas;

use App\Models\Student;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->relationship('student')
                    ->getOptionLabelFromRecordUsing(fn (Student $record): string => "{$record->first_name} {$record->last_name} ({$record->email})")
                    ->searchable(['first_name', 'last_name', 'email'])
                    ->preload()
                    ->required(),
                Select::make('course_id')
                    ->relationship('course', 'title')
                    ->required(),
                DatePicker::make('enrolled_on')
                    ->required(),
                Select::make('status')
                    ->options([
                        'enrolled' => 'Enrolled',
                        'completed' => 'Completed',
                        'dropped' => 'Dropped',
                    ])
                    ->required()
                    ->default('enrolled'),
                TextInput::make('final_grade')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
