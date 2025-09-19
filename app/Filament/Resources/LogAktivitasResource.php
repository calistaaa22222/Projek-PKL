<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LogAktivitasResource\Pages;
use App\Models\LogAktivitas;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class LogAktivitasResource extends Resource
{
    protected static ?string $model = LogAktivitas::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'Log Activity';
    protected static ?string $pluralModelLabel = 'Log Activity';
    protected static ?string $navigationGroup = 'Manajemen Paket';
    protected static ?int $navigationSort = 3;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('aksi')
                    ->label('Aksi')
                    ->formatStateUsing(function ($state) {
                        $color = match (true) {
                            str_contains(strtolower($state), 'edit')     => 'bg-blue-500 text-white',
                            str_contains(strtolower($state), 'hapus')    => 'bg-red-500 text-white',
                            str_contains(strtolower($state), 'tambah')   => 'bg-indigo-500 text-white',
                            str_contains(strtolower($state), 'diterima') => 'bg-green-500 text-white',
                            str_contains(strtolower($state), 'batal')    => 'bg-yellow-500 text-black',
                            default                                      => 'bg-gray-300 text-black',
                        };

                        return "<span class='px-2 py-1 rounded-md {$color}'>" . e($state) . "</span>";
                    })
                    ->html(),

                TextColumn::make('tabel')
                    ->label('Tabel')
                    ->sortable(),

                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->wrap(),

                TextColumn::make('user.name')
                    ->label('User')
                    ->sortable()
                    ->default('-'),

                TextColumn::make('created_at')
                    ->label('Waktu & Jam')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('tabel')
                    ->label('Filter Tabel')
                    ->options([
                        'Paket' => 'Paket',
                        'history_paket' => 'History Paket',
                    ])
                    ->placeholder('Semua Tabel'),

                SelectFilter::make('aksi')
                    ->label('Filter Aksi')
                    ->options([
                        'Tambah'    => 'Tambah',
                        'Edit'      => 'Edit',
                        'Hapus'     => 'Hapus',
                        'Diterima'  => 'Diterima',
                        'Batal'     => 'Batal',
                        'Pengembalian Paket Batal' => 'Pengembalian Paket Batal',
                    ])
                    ->placeholder('Semua Aksi'),
            ])
            ->actions([])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLogAktivitas::route('/'),
        ];
    }
}