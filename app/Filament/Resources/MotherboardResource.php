<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MotherboardResource\Pages;
use App\Models\Motherboard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

// Import komponen form yang akan kita gunakan
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;

class MotherboardResource extends Resource
{
    protected static ?string $model = Motherboard::class;

    protected static ?string $navigationIcon = 'heroicon-o-cpu-chip'; // Icon bisa diubah

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Nama tetap TextInput biasa
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                // Socket kita ubah menjadi Dropdown (Select)
                Select::make('socket')
                    ->required()
                    ->options([
                        'LGA1700' => 'LGA1700 (Intel)',
                        'LGA1200' => 'LGA1200 (Intel)',
                        'AM5' => 'AM5 (AMD)',
                        'AM4' => 'AM4 (AMD)',
                        'SP3' => 'SP3 (AMD Server)',
                    ])
                    ->searchable(),

                // Price kita buat khusus untuk angka dan beri awalan Rp
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),

                // Tipe RAM juga kita buat menjadi Dropdown
                Select::make('ram_type')
                    ->required()
                    ->options([
                        'DDR5' => 'DDR5',
                        'DDR4' => 'DDR4',
                    ]),

                // Jumlah Slot RAM
                TextInput::make('ram_slots')
                    ->required()
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(16),

                // Interface Storage kita buat menjadi TagsInput agar bisa diisi lebih dari satu
                TagsInput::make('storage_interface')
                    ->required()
                    ->separator(','), // Memisahkan entri dengan koma
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('socket')->sortable(),
                Tables\Columns\TextColumn::make('price')->money('IDR')->sortable(),
                Tables\Columns\TextColumn::make('ram_type'),
                Tables\Columns\TextColumn::make('ram_slots'),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMotherboards::route('/'),
            'create' => Pages\CreateMotherboard::route('/create'),
            'edit' => Pages\EditMotherboard::route('/{record}/edit'),
        ];
    }    
}