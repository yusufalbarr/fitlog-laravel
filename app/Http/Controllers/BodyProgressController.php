<?php

namespace App\Http\Controllers;

use App\Models\BodyProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BodyProgressController extends Controller
{
    /** Foto progres disimpan di disk privat (bukan public) dan disajikan lewat controller. */
    private const DISK = 'local';

    public function index(Request $request): View
    {
        $user = $request->user();

        $records = $user->bodyProgress()
            ->orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->paginate(10);

        $series = $user->bodyProgress()
            ->orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->limit(60)
            ->get(['recorded_at', 'weight_kg'])
            ->reverse()
            ->values();

        return view('body-progress.index', [
            'records' => $records,
            'chart' => [
                'labels' => $series->map(fn ($r) => $r->recorded_at->format('d M'))->all(),
                'data' => $series->map(fn ($r) => (float) $r->weight_kg)->all(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('body-progress.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $user = $request->user();

        $path = $request->hasFile('photo')
            ? $request->file('photo')->store("body-progress/{$user->id}", self::DISK)
            : null;

        $user->bodyProgress()->create([
            'recorded_at' => $data['recorded_at'],
            'weight_kg' => $data['weight_kg'],
            'body_fat_percent' => $data['body_fat_percent'] ?? null,
            'waist_cm' => $data['waist_cm'] ?? null,
            'notes' => $data['notes'] ?? null,
            'photo_path' => $path,
        ]);

        return redirect()->route('body-progress.index')
            ->with('status', 'Catatan progres tubuh disimpan.');
    }

    public function edit(BodyProgress $bodyProgress): View
    {
        Gate::authorize('update', $bodyProgress);

        return view('body-progress.edit', ['record' => $bodyProgress]);
    }

    public function update(Request $request, BodyProgress $bodyProgress): RedirectResponse
    {
        Gate::authorize('update', $bodyProgress);

        $data = $request->validate($this->rules());

        $path = $bodyProgress->photo_path;

        if ($request->hasFile('photo')) {
            $this->deletePhoto($path); // hapus file lama agar tidak menumpuk
            $path = $request->file('photo')->store("body-progress/{$bodyProgress->user_id}", self::DISK);
        } elseif ($request->boolean('remove_photo')) {
            $this->deletePhoto($path);
            $path = null;
        }

        $bodyProgress->update([
            'recorded_at' => $data['recorded_at'],
            'weight_kg' => $data['weight_kg'],
            'body_fat_percent' => $data['body_fat_percent'] ?? null,
            'waist_cm' => $data['waist_cm'] ?? null,
            'notes' => $data['notes'] ?? null,
            'photo_path' => $path,
        ]);

        return redirect()->route('body-progress.index')
            ->with('status', 'Catatan progres tubuh diperbarui.');
    }

    public function destroy(BodyProgress $bodyProgress): RedirectResponse
    {
        Gate::authorize('delete', $bodyProgress);

        $this->deletePhoto($bodyProgress->photo_path);
        $bodyProgress->delete();

        return redirect()->route('body-progress.index')
            ->with('status', 'Catatan progres dihapus.');
    }

    /** Menyajikan foto hanya kepada pemiliknya. */
    public function photo(BodyProgress $bodyProgress): StreamedResponse
    {
        Gate::authorize('view', $bodyProgress);

        abort_unless(
            $bodyProgress->photo_path && Storage::disk(self::DISK)->exists($bodyProgress->photo_path),
            404
        );

        return Storage::disk(self::DISK)->response($bodyProgress->photo_path);
    }

    private function rules(): array
    {
        return [
            'recorded_at' => ['required', 'date', 'before_or_equal:today'],
            'weight_kg' => ['required', 'numeric', 'min:20', 'max:400'],
            'body_fat_percent' => ['nullable', 'numeric', 'min:1', 'max:70'],
            'waist_cm' => ['nullable', 'numeric', 'min:30', 'max:250'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function deletePhoto(?string $path): void
    {
        if ($path && Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}
