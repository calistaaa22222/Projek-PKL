<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DataPaketResource\Pages;
use App\Models\Paket;
use App\Models\HistoryPaket;
use Filament\Resources\Resource;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\SelectAction; // <-- penting
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\ImageColumn;
class DataPaketResource extends Resource
{
    protected static ?string $model = Paket::class;
    protected static ?string $navigationIcon = 'heroicon-o-table-cells';
    protected static ?string $navigationLabel = 'Paket Belum Diterima';
    protected static ?string $navigationGroup = 'Manajemen Paket';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(['default' => 1, 'md' => 2])->schema([
                Forms\Components\Select::make('nama_karyawan')
                    ->label('Nama Karyawan')
                    ->options(function () {
                        $response = Http::get('https://689e063cce755fe6978ace65.mockapi.io/putri');
                        $data = $response->json();
                        return collect($data)->pluck('name', 'id');
                    })
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('nohp')
                    ->label('Nomor Handphone')
                    ->tel(),

                Forms\Components\TextInput::make('kode_unik_paket')
                    ->label('Kode Unik Paket')
                    ->required(),

                Forms\Components\FileUpload::make('foto')
    ->label('Foto Paket')
    ->image()
    ->disk('public') // ✅ simpan di storage/app/public
    ->directory('paket-foto') // folder khusus
    ->required(),

                Forms\Components\Hidden::make('created_by')
                    ->default(fn() => Auth::id())
                    ->dehydrated(true),

                Forms\Components\Placeholder::make('created_by_display')
                    ->label('Nama Satpam')
                    ->content(fn() => Auth::user()?->name ?? '-')
                    ->columnSpanFull()
                  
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
                    ->sortable()
                    ->searchable(),
                ImageColumn::make('foto')
                    ->disk('public')
                    ->label('Foto Paket')
                    ->width(100)
                    ->height(100),
                
               TextColumn::make('status')
                ->label('Status Paket')
                ->sortable(),

                TextColumn::make('created_by')
                    ->label('Dibuat oleh')
                    ->getStateUsing(fn($record) => optional($record->createdByUser)->name ?? '-')
                    ->sortable()
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Diterima')
                    ->dateTime('d M Y H:i')
                    ->timezone('Asia/Jakarta')
                    ->sortable(),
            ])
              ->defaultSort('created_at', 'desc')
            ->actions([
    Tables\Actions\ActionGroup::make([
        Tables\Actions\Action::make('diterima')
            ->label('Sudah Diterima Pegawai')
            ->icon('heroicon-o-check-circle')
            ->requiresConfirmation()
            ->modalHeading('Konfirmasi Paket')
            ->modalDescription('Apakah Paket Sudah Diterima Pegawai?')
            ->modalSubmitActionLabel('Ya, Diterima')
            ->color('success')
            ->action(function (Paket $record) {
                $nohp = $record->nohp;

                if (empty($nohp)) {
                    $response = Http::get('https://689e063cce755fe6978ace65.mockapi.io/putri');
                    $data = $response->json();
                    $user = collect($data)->firstWhere('id', $record->nama_karyawan);
                    $nohp = $user['phone'] ?? null;
                }
                    
                // Simpan ke history paket
                HistoryPaket::create([
    'nama_karyawan'   => $record->nama_karyawan,
    'kode_unik_paket' => $record->kode_unik_paket,
    'nohp'            => $nohp,
    'foto'            => $record->foto, // ✅ tambahkan ini
    'status_paket'    => 'Sudah Diterima Pegawai',
    'confirmed_by'    => Auth::id(),
]);

                // Simpan log aktivitas
                \App\Models\LogAktivitas::create([
                    'aksi'       => 'Diterima',
                    'tabel'      => 'Paket',
                    'user_id'    => Auth::id(),
                    'keterangan' => 'Paket dengan kode ' . $record->kode_unik_paket . ' sudah diterima pegawai',
                ]);

                $record->delete();
            }),
    ])
    ->link()
    ->label('Proses paket')
    ->icon('heroicon-m-chevron-down')

        ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListDataPakets::route('/'),
            'create' => Pages\CreateDataPaket::route('/create'),
            'edit'   => Pages\EditDataPaket::route('/{record}/edit'),
        ];
    }
}
