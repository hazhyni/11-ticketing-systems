<?php

namespace App\Filament\Resources\Vendors\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VendorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('vendor_code')->label('ID Vendor'),
                // TextColumn::make('vendor_tax_id')->label('Tax ID'),
                TextColumn::make('vendor_name')->label('Nama Vendor'),
                TextColumn::make('vendor_address')->label('Alamat Vendor'),
                TextColumn::make('vendor_contact_person')->label('Nama PIC Vendor'),
                TextColumn::make('vendor_email')->label('Email Vendor'),
                TextColumn::make('vendor_phone')->label('No. Telp Vendor'),
                TextColumn::make('vendor_status')
                    ->label('Status')
                    ->formatStateUsing(function ($record) {
                        return now()->gt($record->expiry_date) ? 'Tidak Aktif' : 'Aktif';
                    })
                    ->badge()
                    ->color(fn ($record) => now()->gt($record->expiry_date) ? 'danger' : 'success'),
                TextColumn::make('contract_date')->label('Masa Kontrak'),
                TextColumn::make('expiry_date')->label('Akhir Kontrak')])

            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
