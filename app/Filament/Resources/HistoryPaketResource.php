<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HistoryPaketResource\Pages;
use App\Models\HistoryPaket;
use App\Models\Paket;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Filament\Facades\Filament;
use App\Models\LogAktivitas;

class HistoryPaketResource extends Resource
{
    protected static ?string $model = HistoryPaket::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Paket Selesai';
    protected static ?string $navigationGroup = 'Manajemen Paket';
    protected static ?int $navigationSort = 3;

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_karyawan')->disabled(),
            Forms\Components\TextInput::make('kode_unik_paket')->disabled(),
            Forms\Components\TextInput::make('nohp')->disabled(),
            Forms\Components\TextInput::make('status_paket')->disabled(),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_karyawan')
                    ->label('Nama Karyawan')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('kode_unik_paket')
                    ->label('Kode Unik Paket')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('nohp')
                    ->label('No. HP')
                    ->sortable()
                    ->searchable(),
                    
               
                Tables\Columns\TextColumn::make('status_paket')
                    ->label('Status Paket')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('confirmedByUser.name')
                    ->label('Dikonfirmasi Oleh')
                    ->formatStateUsing(fn($state) => $state ?? 'Belum dikonfirmasi'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Diterima')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status_paket')
                    ->label('Filter Status')
                    ->options([
                        'Sudah Diterima Pegawai' => 'Sudah Diterima Pegawai',
                        'Dibatalkan' => 'Dibatalkan',
                    ])
                    ->indicateUsing(function (array $data): ?string {
                        $value = $data['value'] ?? null;
                        if (blank($value)) return null;

                        $count = HistoryPaket::where('status_paket', $value)->count();
                        return "{$value} ({$count})";
                    }),
            ])
            ->actions([
                Action::make('kembalikan')
                    ->requiresConfirmation()
                     ->modalHeading('Kembalikan Paket')
                    ->modalDescription('Apakah anda Yakin Mengembalikan Paket?')
                    ->modalSubmitActionLabel('Ya, Kembalikan')
                    ->color('success')
                    ->color('warning')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->visible(fn(): bool => Filament::auth()?->user()?->role === 'admin')
                    ->action(function (HistoryPaket $record) {
                        $user = Filament::auth()?->user();

                        if (! $user || $user->role !== 'admin') {
                            abort(403, 'Unauthorized');
                        }
                        // Hindari duplicate kode
                        // Hindari duplicate kode
                        if (! Paket::where('kode_unik_paket', $record->kode_unik_paket)->exists()) {
                            Paket::insert([
                                'nama_karyawan'   => $record->nama_karyawan,
                                'kode_unik_paket' => $record->kode_unik_paket,
                                'nohp'            => $record->nohp,
                                'status'          => 'Belum diterima',
                                'foto'            => $record->foto ?? null,
                                'created_by'      => $user->id,
                                'created_at'      => now(),
                                'updated_at'      => now(),
                            ]);
                        }
                        // Catat ke log aktivitas
                        LogAktivitas::create([
                            'aksi' => 'Paket Batal',
                            'tabel' => 'history_pakets',
                            'keterangan' => "{$user->name} mengembalikan paket kode {$record->kode_unik_paket}",
                            'user_id' => $user->id,
                            'created_at' => now(),
                        ]);

                        $record->delete();
                    }),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('confirmedByUser');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHistoriPakets::route('/'),
        ];
    }
}
