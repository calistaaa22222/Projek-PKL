<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaketResource\Pages;
use App\Models\Paket;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class PaketResource extends Resource
{
    protected static ?string $model = Paket::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Form Data Paket';
    protected static ?string $pluralModelLabel = 'Data Paket';
    protected static ?string $navigationGroup = 'Manajemen Paket';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    { // Cache data API di memori agar tidak request berulang
        static $karyawanOptions = null;
        static $karyawanData = null;

        if ($karyawanOptions === null || $karyawanData === null) {
            $response = Http::get('https://689e063cce755fe6978ace65.mockapi.io/putri');
            $karyawanData = collect($response->json());
            $karyawanOptions = $karyawanData->pluck('name', 'name')->toArray();
        }
        return $form
            ->schema([
                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\Select::make('nama_karyawan')
                            ->label('Nama Karyawan')
                            ->searchable()
                            ->options($karyawanOptions)
                            ->reactive()
                            ->afterStateUpdated(function (callable $set, $state) use ($karyawanData) {
                                $user = $karyawanData->firstWhere('name', $state);
                                if ($user) {
                                    $set('nohp', $user['phone']);
                                } else {
                                    $set('nohp', null);
                                }
                            })
                            ->required(),

                        Forms\Components\TextInput::make('nohp')
                            ->label('Nomor Handphone')
                            ->password() 
                            ->disabled()
                            ->dehydrated(true),
                            
                       Forms\Components\TextInput::make('kode_unik_paket')
                            ->label('Kode Unik Paket')
                            ->disabled()
                            ->default(fn () => \App\Models\Paket::generateKodeUnik()),

                         Forms\Components\FileUpload::make('foto')
                        ->label('Foto')
                        ->image()
                        ->disk('public')
                        ->required()
                        ->getUploadedFileNameForStorageUsing(fn ($file) => (string) str()->uuid() . "." . $file->getClientOriginalExtension())
                        ->extraAttributes([
                            'accept' => 'image/*',
                            'capture' => 'environment' // environment = kamera belakang, "user" = kamera depan
                        ]),


                        Forms\Components\Hidden::make('created_by')
                            ->default(fn() => Auth::id())
                            ->dehydrated(true),

                        Forms\Components\Placeholder::make('created_by_display')
                            ->label('Nama Satpam:')
                            ->content(fn() => Auth::user()?->name ?? '-'),
                    ]),
            ]);
    }
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_karyawan')
                    ->label('Nama Karyawan')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('kode_unik_paket')
                    ->label('Kode Unik Paket')
                    ->sortable(),
    
                ImageColumn::make('foto')
                    ->disk('public')
                    ->label('Foto Paket')
                    ->width(100)
                    ->height(100),

                TextColumn::make('status')
                    ->label('Status Paket')
                    ->sortable(),

                TextColumn::make('created_by')
                    ->label('Nama Satpam')
                    ->getStateUsing(fn($record) => optional($record->createdByUser)->name ?? '-')
                    ->sortable(),
                
                TextColumn::make('created_at')
                    ->label('Tanggal Diterima')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta')
                    ->sortable()
            ])
            ->defaultSort('created_at', 'desc')

            // Membuat seluruh baris bisa diklik menuju halaman edit
            ->recordUrl(fn(Paket $record) => static::getUrl('edit', ['record' => $record]))
            ->filters([])
          ->headerActions([
    Tables\Actions\CreateAction::make()
        ->label('Paket Baru')
        ->after(function (Paket $record) {
            \App\Models\LogAktivitas::create([
                'aksi'       => 'Tambah',
                'tabel'      => 'Paket',
                'user_id'    => Auth::id(),
                'keterangan' => 'Menambahkan paket baru dengan kode: ' . $record->kode_unik_paket,
            ]);
        }),
])

            ->actions([
                Tables\Actions\EditAction::make()
                    ->url(fn(Paket $record) => static::getUrl('edit', ['record' => $record]))
                    ->openUrlInNewTab(false)
                    ->after(function (Paket $record) {
                        \App\Models\LogAktivitas::create([
                            'aksi'       => 'Edit',
                            'tabel'      => 'Paket',
                            'user_id'    => Auth::id(),
                            'keterangan' => 'Mengedit paket dengan kode: ' . $record->kode_unik_paket,
                        ]);
                    }),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->requiresConfirmation()
                    ->modalHeading('Hapus Data Paket')
                    ->modalDescription('Apakah Anda yakin ingin menghapus data paket ini?')
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->color('danger')
                    ->icon('heroicon-o-trash')
                    ->using(function (Paket $record) {
                        // Catat log dulu
                        \App\Models\LogAktivitas::create([
                            'aksi'       => 'Hapus',
                            'tabel'      => 'Paket',
                            'user_id'    => Auth::id(),
                            'keterangan' => 'Menghapus paket dengan kode: ' . $record->kode_unik_paket,
                        ]);

                        // Baru hapus data
                        $record->delete();

                        return $record;
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPakets::route('/'),
            'create' => Pages\CreatePaket::route('/create'),
            'edit' => Pages\EditPaket::route('/{record}/edit'),
        ];
    }
}
