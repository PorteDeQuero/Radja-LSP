<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Lapangan;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::latest()->paginate(12);

        return view('admin.lapangans.index', compact('lapangans'));
    }

    public function create()
    {
        return view('admin.lapangans.form', ['lapangan' => new Lapangan]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('foto')) {
            $data['foto_path'] = $request->file('foto')->store('lapangan', 'public');
        }
        unset($data['foto']);
        Lapangan::create($data);

        return redirect()->route('admin.lapangans.index')->with('success', 'Lapangan berhasil ditambahkan.');
    }

    public function edit(Lapangan $lapangan)
    {
        return view('admin.lapangans.form', compact('lapangan'));
    }

    public function update(Request $request, Lapangan $lapangan)
    {
        $data = $this->validated($request);
        if ($request->hasFile('foto')) {
            if ($lapangan->foto_path) {
                Storage::disk('public')->delete($lapangan->foto_path);
            }
            $data['foto_path'] = $request->file('foto')->store('lapangan', 'public');
        }
        unset($data['foto']);
        $lapangan->update($data);

        return redirect()->route('admin.lapangans.index')->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function updateDiscount(Request $request, Lapangan $lapangan): RedirectResponse
    {
        $validated = $request->validate([
            'diskon_persen' => ['required', 'integer', 'min:0', 'max:99'],
            'diskon_berakhir_at' => ['nullable', 'date'],
            'diskon_berakhir_at_iso' => ['nullable', 'date'],
        ]);

        $persen = (int) $validated['diskon_persen'];

        if ($persen === 0) {
            $lapangan->update([
                'diskon_persen' => 0,
                'diskon_berakhir_at' => null,
            ]);

            return back()->with('success', "Diskon untuk {$lapangan->nama_lapangan} telah dihentikan.");
        }

        $rawExpiry = $validated['diskon_berakhir_at_iso'] ?? $validated['diskon_berakhir_at'] ?? null;

        if (! $rawExpiry) {
            throw ValidationException::withMessages([
                'diskon_berakhir_at' => 'Tentukan waktu berakhir agar diskon berhenti otomatis.',
            ]);
        }

        $expiresAt = CarbonImmutable::parse($rawExpiry)->setTimezone(config('app.timezone'));

        if ($expiresAt->lessThanOrEqualTo(now())) {
            throw ValidationException::withMessages([
                'diskon_berakhir_at' => 'Waktu berakhir diskon harus lebih lambat dari waktu saat ini.',
            ]);
        }

        DB::transaction(function () use ($request, $lapangan, $persen, $expiresAt) {
            $lapangan->update([
                'diskon_persen' => $persen,
                'diskon_berakhir_at' => $expiresAt,
            ]);

            $hargaPromo = $lapangan->effectiveHourlyPrice();
            Announcement::create([
                'user_id' => $request->user()->id,
                'judul' => "🔥 PROMO DISKON {$persen}% — {$lapangan->nama_lapangan}",
                'isi' => implode("\n", [
                    'Kabar gembira untuk pecinta badminton! 🏸',
                    "Dapatkan diskon {$persen}% untuk sewa {$lapangan->nama_lapangan}.",
                    'Harga normal: Rp'.number_format((float) $lapangan->harga_per_jam, 0, ',', '.').'/jam.',
                    'Harga promo: Rp'.number_format($hargaPromo, 0, ',', '.').'/jam.',
                    'Promo berlaku sampai '.$expiresAt->format('d M Y, H:i').'.',
                    '',
                    'Yuk, ajak teman main dan booking lapangan sekarang sebelum promonya berakhir! 🎉',
                ]),
                'is_published' => true,
            ]);
        });

        return back()->with('success', "Diskon {$persen}% untuk {$lapangan->nama_lapangan} aktif dan akan berhenti otomatis.");
    }

    public function destroy(Lapangan $lapangan)
    {
        if ($lapangan->bookings()->exists()) {
            return back()->with('error', 'Lapangan memiliki riwayat booking dan tidak dapat dihapus. Nonaktifkan saja lapangan ini.');
        }
        if ($lapangan->foto_path) {
            Storage::disk('public')->delete($lapangan->foto_path);
        }
        $lapangan->delete();

        return back()->with('success', 'Lapangan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama_lapangan' => ['required', 'string', 'max:120'],
            'jenis_lantai' => ['required', 'string', 'max:80'],
            'harga_per_jam' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'deskripsi' => ['nullable', 'string', 'max:3000'],
            'is_active' => ['nullable', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
