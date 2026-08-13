<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MediaUploader
{
    public function store(UploadedFile $file, ?string $alt = null): Media
    {
        $this->assertSafe($file);

        $extension = strtolower($file->getClientOriginalExtension());
        $filename = Str::uuid()->toString().'.'.$extension;
        $directory = 'media/'.now()->format('Y/m');
        $path = $file->storeAs($directory, $filename, 'public');

        if ($path === false) {
            throw ValidationException::withMessages([
                'file' => 'Le fichier n’a pas pu être enregistré.',
            ]);
        }

        $absolute = storage_path('app/public/'.$path);
        $size = @getimagesize($absolute);

        return Media::query()->create([
            'disk' => 'public',
            'path' => $path,
            'filename' => $filename,
            'original_name' => $this->safeOriginalName($file),
            'mime' => $file->getMimeType() ?: 'application/octet-stream',
            'size' => $file->getSize() ?: 0,
            'width' => $size[0] ?? null,
            'height' => $size[1] ?? null,
            'alt' => $alt,
            'checksum' => is_file($absolute) ? hash_file('sha256', $absolute) : null,
            'uploaded_by' => Auth::id(),
        ]);
    }

    public function replace(Media $media, UploadedFile $file, ?string $alt = null): Media
    {
        $this->assertSafe($file);

        $oldPath = $media->path;
        $stored = $this->store($file, $alt ?? $media->alt);

        $media->fill($stored->only([
            'disk', 'path', 'filename', 'original_name', 'mime', 'size',
            'width', 'height', 'alt', 'checksum', 'uploaded_by',
        ]))->save();

        $stored->delete();

        if ($oldPath && $oldPath !== $media->path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($oldPath);
        }

        return $media->refresh();
    }

    public function delete(Media $media): void
    {
        \Illuminate\Support\Facades\Storage::disk($media->disk)->delete($media->path);
        $media->delete();
    }

    private function assertSafe(UploadedFile $file): void
    {
        $maxKb = (int) config('hamiltech.upload.max_kilobytes');
        $allowedMimes = config('hamiltech.upload.allowed_mimes');
        $allowedExt = config('hamiltech.upload.allowed_extensions');

        if (! $file->isValid()) {
            throw ValidationException::withMessages(['file' => 'Fichier invalide.']);
        }

        if (($file->getSize() ?? 0) > $maxKb * 1024) {
            throw ValidationException::withMessages(['file' => 'Fichier trop volumineux.']);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (! in_array($extension, $allowedExt, true)) {
            throw ValidationException::withMessages(['file' => 'Extension non autorisée.']);
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = $finfo->file($file->getRealPath()) ?: '';

        if (! in_array($realMime, $allowedMimes, true)) {
            throw ValidationException::withMessages(['file' => 'Type de fichier non autorisé.']);
        }

        $imageInfo = @getimagesize($file->getRealPath());
        if ($imageInfo === false) {
            throw ValidationException::withMessages(['file' => 'Le fichier n’est pas une image valide.']);
        }
    }

    private function safeOriginalName(UploadedFile $file): string
    {
        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $ext = strtolower($file->getClientOriginalExtension());

        return Str::slug($name).'.'.$ext;
    }
}
