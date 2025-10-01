<?php

namespace App\Filament\Resources\Heroes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class HeroForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('small_title'),
                TextInput::make('title')
                    ->required(),
                Textarea::make('desc')
                    ->columnSpanFull(),
                TextInput::make('button'),
                FileUpload::make('image')
                    ->image(),
                TextInput::make('badges'),
            ]);
    }
}
