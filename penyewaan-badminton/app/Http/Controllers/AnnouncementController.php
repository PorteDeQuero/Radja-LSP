<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('user')->latest()->paginate(12);

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('admin.announcements.form', ['announcement' => new Announcement]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('media')) {
            $data['media_path'] = $request->file('media')->store('pengumuman', 'public');
        } else {
            $data['media_type'] = null;
        }
        unset($data['media']);
        $data['user_id'] = $request->user()->id;
        Announcement::create($data);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil diterbitkan.');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.form', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $data = $this->validated($request);
        if ($request->hasFile('media')) {
            if ($announcement->media_path) {
                Storage::disk('public')->delete($announcement->media_path);
            }
            $data['media_path'] = $request->file('media')->store('pengumuman', 'public');
        } else {
            unset($data['media_type']);
        }
        unset($data['media']);
        $announcement->update($data);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        if ($announcement->media_path) {
            Storage::disk('public')->delete($announcement->media_path);
        }
        $announcement->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:180'],
            'isi' => ['required', 'string', 'max:10000'],
            'media' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,mp4,webm,mov', 'max:20480'],
            'media_type' => ['nullable', 'required_with:media', 'in:image,video'],
            'is_published' => ['nullable', 'boolean'],
        ]) + ['is_published' => $request->boolean('is_published')];

        if ($request->hasFile('media')) {
            $expectedType = str_starts_with($request->file('media')->getMimeType(), 'video/') ? 'video' : 'image';
            if (($data['media_type'] ?? null) !== $expectedType) {
                throw ValidationException::withMessages([
                    'media_type' => 'Jenis media harus sesuai dengan file yang diunggah.',
                ]);
            }
        }

        return $data;
    }
}
