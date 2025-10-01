<?php

namespace App\Filament\Resources\HowItWorks;

use App\Filament\Resources\HowItWorks\Pages\CreateHowItWork;
use App\Filament\Resources\HowItWorks\Pages\EditHowItWork;
use App\Filament\Resources\HowItWorks\Pages\ListHowItWorks;
use App\Filament\Resources\HowItWorks\Pages\ViewHowItWork;
use App\Filament\Resources\HowItWorks\Schemas\HowItWorkForm;
use App\Filament\Resources\HowItWorks\Schemas\HowItWorkInfolist;
use App\Filament\Resources\HowItWorks\Tables\HowItWorksTable;
use App\Models\HowItWork;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HowItWorkResource extends Resource
{
    protected static ?string $model = HowItWork::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'HowItWork';

    public static function form(Schema $schema): Schema
    {
        return HowItWorkForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return HowItWorkInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HowItWorksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHowItWorks::route('/'),
            'create' => CreateHowItWork::route('/create'),
            'view' => ViewHowItWork::route('/{record}'),
            'edit' => EditHowItWork::route('/{record}/edit'),
        ];
    }
}
