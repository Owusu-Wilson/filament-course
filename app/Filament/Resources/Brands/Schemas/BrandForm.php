<?php

namespace App\Filament\Resources\Brands\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                    
                FileUpload::make('logo')
                    ->label('Logo')
                    ->image()
                    // ->storeFileName('.png', 'here')
                    ->disk('public') // Add this
                    ->directory('brands/logos')
                     ->visibility('public')
                    ->imageEditor()
                    ->imageEditorAspectRatios([
                        '16:9',
                        '4:3',
                        '1:1',
                    ])
                    ->maxSize(2048) // 2MB
                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/jpg', 'image/svg+xml'])
                    ->helperText('Upload a logo image (max 2MB)'),
                
                TextInput::make('website_url')
                    ->label('Website URL')
                    ->url()
                    ->prefix('https://')
                    ->placeholder('example.com'),
                    
                Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}