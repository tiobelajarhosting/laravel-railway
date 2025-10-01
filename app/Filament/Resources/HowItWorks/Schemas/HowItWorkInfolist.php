<?php

namespace App\Filament\Resources\HowItWorks\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class HowItWorkInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('smallTitle'),
                TextEntry::make('title'),
                TextEntry::make('titleIcon'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
