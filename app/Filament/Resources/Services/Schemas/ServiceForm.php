<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('small_title'),
                TextInput::make('title')
                    ->required(),
                FileUpload::make('image')
                    ->image(),
                TextInput::make('title_image'),
                Textarea::make('desc')
                    ->columnSpanFull(),
            ]);
    }
}
