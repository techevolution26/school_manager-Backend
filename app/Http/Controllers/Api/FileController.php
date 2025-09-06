<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class FileController extends ApiController
{
    /**
     * List all files for the current tenant.
     */
    public function index()
    {
        $files = File::orderBy('created_at','desc')->paginate(25);

        return $this->success($files);
    }

    /**
     * Upload and store a new file.
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // max 10 MB
        ]);

        $uploaded = $request->file('file');
        $disk     = config('filesystems.default');
        $path     = $uploaded->store('uploads', $disk);

        $record = File::create([
            'disk'      => $disk,
            'path'      => $path,
            'mime_type' => $uploaded->getClientMimeType(),
            'size'      => $uploaded->getSize(),
        ]);

        return $this->success(
            $record->append('url'),
            'File uploaded',
            Response::HTTP_CREATED
        );
    }

    /**
     * Show metadata (and download URL) for a file.
     */
    public function show(File $file)
    {
        return $this->success($file->append('url'));
    }

    /**
     * (Optional) Update a file’s metadata or replace it.
     */
    public function update(Request $request, File $file)
    {
        // Example: allow replacing the file
        if ($request->hasFile('file')) {
            // delete old
            Storage::disk($file->disk)->delete($file->path);

            // store new
            $uploaded = $request->file('file');
            $path     = $uploaded->store('uploads', $file->disk);

            $file->update([
                'path'      => $path,
                'mime_type' => $uploaded->getClientMimeType(),
                'size'      => $uploaded->getSize(),
            ]);
        }

        return $this->success($file->append('url'), 'File updated');
    }

    /**
     * Delete a file record and the underlying storage object.
     */
    public function destroy(File $file)
    {
        $file->delete();

        return response()->noContent();
    }
}
