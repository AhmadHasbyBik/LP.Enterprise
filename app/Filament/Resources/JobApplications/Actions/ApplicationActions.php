<?php

namespace App\Filament\Resources\JobApplications\Actions;

use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Aksi lamaran: unduh CV (disk privat), ubah status, beri nilai, catatan.
 */
final class ApplicationActions
{
    public static function downloadCv(): Action
    {
        return Action::make('downloadCv')
            ->label('Unduh CV')
            ->icon(Heroicon::OutlinedArrowDownTray)
            ->color('primary')
            ->visible(fn (JobApplication $record): bool => $record->getFirstMedia('cv') !== null)
            ->authorize(fn (JobApplication $record): bool => auth()->user()?->can('view', $record) ?? false)
            ->action(function (JobApplication $record): ?StreamedResponse {
                /** @var Media|null $media */
                $media = $record->getFirstMedia('cv');

                if (! $media) {
                    Notification::make()->title('CV tidak ditemukan')->danger()->send();

                    return null;
                }

                // CV ada di disk privat `local`; dialirkan lewat server, tidak pernah lewat URL publik.
                return response()->streamDownload(function () use ($media): void {
                    $stream = $media->stream();
                    fpassthru($stream);

                    if (is_resource($stream)) {
                        fclose($stream);
                    }
                }, $media->file_name, ['Content-Type' => $media->mime_type ?: 'application/octet-stream']);
            });
    }

    public static function changeStatus(): Action
    {
        return Action::make('changeStatus')
            ->label('Ubah status')
            ->icon(Heroicon::OutlinedArrowPath)
            ->color('gray')
            ->authorize(fn (JobApplication $record): bool => auth()->user()?->can('update', $record) ?? false)
            ->fillForm(fn (JobApplication $record): array => ['status' => $record->status])
            ->schema([
                Select::make('status')
                    ->label('Status baru')
                    ->options(ApplicationStatus::class)
                    ->required()
                    ->native(false),
                Textarea::make('note')
                    ->label('Catatan (opsional)')
                    ->rows(3)
                    ->helperText('Ditambahkan ke catatan internal beserta tanggal & nama Anda.'),
            ])
            ->modalHeading('Ubah status lamaran')
            ->modalSubmitActionLabel('Simpan status')
            ->action(function (JobApplication $record, array $data): void {
                $status = $data['status'] instanceof ApplicationStatus ? $data['status'] : ApplicationStatus::from($data['status']);
                $record->status = $status;

                if (filled($data['note'] ?? null)) {
                    $record->notes = self::appendNote($record->notes, '['.$status->getLabel().'] '.$data['note']);
                }

                $record->save();

                Notification::make()->title('Status diperbarui: '.$status->getLabel())->success()->send();
            });
    }

    public static function rate(): Action
    {
        return Action::make('rate')
            ->label('Beri nilai')
            ->icon(Heroicon::OutlinedStar)
            ->color('gray')
            ->authorize(fn (JobApplication $record): bool => auth()->user()?->can('update', $record) ?? false)
            ->fillForm(fn (JobApplication $record): array => ['rating' => $record->rating])
            ->schema([
                ToggleButtons::make('rating')
                    ->label('Penilaian kandidat')
                    ->options([1 => '1', 2 => '2', 3 => '3', 4 => '4', 5 => '5'])
                    ->icons(array_fill_keys([1, 2, 3, 4, 5], 'heroicon-s-star'))
                    ->inline()
                    ->required(),
            ])
            ->modalWidth('md')
            ->action(function (JobApplication $record, array $data): void {
                $record->update(['rating' => (int) $data['rating']]);
                Notification::make()->title('Penilaian disimpan')->success()->send();
            });
    }

    public static function editNotes(): Action
    {
        return Action::make('editNotes')
            ->label('Catatan')
            ->icon(Heroicon::OutlinedPencilSquare)
            ->color('gray')
            ->authorize(fn (JobApplication $record): bool => auth()->user()?->can('update', $record) ?? false)
            ->fillForm(fn (JobApplication $record): array => ['notes' => $record->notes])
            ->schema([
                Textarea::make('notes')->label('Catatan internal')->rows(10),
            ])
            ->action(function (JobApplication $record, array $data): void {
                $record->update(['notes' => $data['notes']]);
                Notification::make()->title('Catatan disimpan')->success()->send();
            });
    }

    public static function appendNote(?string $notes, string $text): string
    {
        $line = now('Asia/Jakarta')->format('d/m/Y H:i').' · '.(auth()->user()?->name ?? 'Sistem').': '.trim($text);

        return trim(($notes ? rtrim($notes)."\n" : '').$line);
    }

    public static function stars(?int $rating): string
    {
        if (! $rating) {
            return '—';
        }

        return str_repeat('★', $rating).str_repeat('☆', 5 - $rating);
    }
}
