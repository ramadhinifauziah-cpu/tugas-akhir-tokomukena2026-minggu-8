<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KamarResource\Pages;
use App\Filament\Resources\KamarResource\RelationManagers;
use App\Models\Kamar;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
// tambahan
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload; //untuk tipe file

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class KamarResource extends Resource
{
    protected static ?string $model = Kamar::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
                ->schema([
                    TextInput::make('No Kamar')
                        ->required()
                        ->placeholder('No Kamar')
                    ,
                    TextInput::make('Nama Kamar')
                        ->autocapitalize('words')
                        ->label('Nama Kamar')
                        ->required()
                        ->placeholder('Nama Kamar')
                    ,
                    TextInput::make('Lantai Kamar')
                        ->autocapitalize('words')
                        ->label('Lanatai Kamar')
                        ->required()
                        ->placeholder('Lantai Kamar')
                    ,
                    FileUpload::make('Foto Kamar')
                    ->directory('Foto Kamar')
                    ->required()
                    ,
                    TextInput::make('Harga Kamar')
                        ->autocapitalize('words')
                        ->label('Harga Kamar')
                        ->required()
                        ->placeholder('Harga Kamar')
                    ,
                    TextInput::make('Status Kamar (Kosong/Terisi)')
                        ->autocapitalize('words')
                        ->label('Status Kamar (Kosong/Terisi)')
                        ->required()
                        ->placeholder('Status Kamar (Kosong/Terisi)')
                    ,
                    TextInput::make('id')
                        ->required()
                        ->placeholder('id')
                    ,
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //isikan kolom mana saja yang akan ditampilkan di sini
                // ini samakan kolom yang ada didb
                // benerin disini
                TextColumn::make('id'),
                TextColumn::make('Nama Kamar'), 
                TextColumn::make('Lantai Kamar'), 
                ImageColumn::make('Foto Kamar'), 
                TextColumn::make('Harga Kamar'), 
                TextColumn::make('Status Kamar (Kosong/Terisi)'), 
                TextColumn::make('id'),
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListKamars::route('/'),
            'create' => Pages\CreateKamar::route('/create'),
            'edit' => Pages\EditKamar::route('/{record}/edit'),
        ];
    }
}
