<?php

namespace App\Filament\Resources\HowItWorks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class HowItWorkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('smallTitle')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                TextInput::make('titleIcon'),
                Textarea::make('desc')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
