<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\DataPackage;
use App\Models\User;
use App\Models\VotingEvent;
use App\Support\GasVoteData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminEventController extends Controller
{
    /**
     * Tampilkan halaman admin kelola event, kandidat, dan paket data.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if (! $this->isAuthorizedAdmin()) {
            return redirect()->route('admin.login');
        }

        /** @var User $user */
        $user = Auth::user();
        $data = config('gasvote.admin_events');
        $selectedCode = $request->string('event')->trim()->toString();

        if (GasVoteData::hasTable('voting_events') && VotingEvent::query()->exists()) {
            $eventModels = VotingEvent::query()->with('candidates')->orderBy('id')->get();
            $statusMap = [
                'draft' => 'Draft',
                'berlangsung' => 'Berlangsung',
                'segera' => 'Segera hadir',
                'selesai' => 'Selesai',
            ];

            $selectedModel = $selectedCode !== ''
                ? ($eventModels->firstWhere('code', $selectedCode) ?? $eventModels->first())
                : $eventModels->first();

            $data['events'] = $eventModels->values()->map(fn (VotingEvent $event): array => [
                'model_id' => $event->id,
                'id' => $event->code,
                'slug' => $event->slug,
                'title' => $event->title,
                'period' => $event->date_label,
                'status' => $statusMap[$event->status] ?? 'Berlangsung',
                'description' => $event->description,
                'start_date' => $event->starts_at?->format('d / m / Y') ?? '01 / 12 / 2026',
                'end_date' => $event->ends_at?->format('d / m / Y') ?? '15 / 12 / 2026',
                'selected' => $selectedModel !== null && $event->id === $selectedModel->id,
            ])->all();

            $data['candidates'] = $selectedModel !== null
                ? $selectedModel->candidates->map(fn (Candidate $candidate): array => [
                    'id' => $candidate->id,
                    'number' => $candidate->number,
                    'name' => $candidate->name,
                    'bio' => $candidate->bio ?? '',
                    'image' => $candidate->image,
                    'theme' => $candidate->theme,
                ])->all()
                : [];
        }

        if (GasVoteData::hasTable('data_packages') && DataPackage::query()->exists()) {
            $data['packages'] = DataPackage::query()
                ->orderBy('recommended_order')
                ->orderBy('price')
                ->get()
                ->map(fn (DataPackage $pkg): array => [
                    'id' => $pkg->id,
                    'quota' => $pkg->quota,
                    'gb' => $pkg->gb,
                    'name' => "{$pkg->provider} {$pkg->quota}",
                    'duration' => $pkg->duration,
                    'price' => $pkg->price,
                    'bonus' => $pkg->bonus_votes,
                    'is_active' => $pkg->is_active,
                    'status' => $pkg->is_active ? 'Aktif' : 'Nonaktif',
                ])
                ->all();
        }

        return view('admin.events', array_merge(
            [
                'admin' => [
                    'name' => $user->name,
                    'first_name' => $user->firstName(),
                    'email' => $user->email,
                ],
            ],
            $data,
        ));
    }

    /**
     * Buat event voting baru di database.
     */
    public function storeEvent(Request $request): RedirectResponse
    {
        if (! $this->isAuthorizedAdmin()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:500'],
            'date_label' => ['required', 'string', 'max:80'],
            'status' => ['required', 'in:Draft,Berlangsung,Selesai'],
        ]);

        $nextNumber = (int) VotingEvent::query()->max('id') + 1;
        $code = sprintf('EVT-%03d', $nextNumber);
        while (VotingEvent::query()->where('code', $code)->exists()) {
            $nextNumber++;
            $code = sprintf('EVT-%03d', $nextNumber);
        }

        $baseSlug = Str::slug($validated['title']) ?: 'event-gasvote';
        $slug = $baseSlug;
        $suffix = 1;
        while (VotingEvent::query()->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        $event = VotingEvent::query()->create([
            'code' => $code,
            'slug' => $slug,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'tagline' => 'Dukung jagoanmu.',
            'banner' => 'images/event-1.png',
            'status' => strtolower($validated['status']),
            'date_label' => $validated['date_label'],
            'starts_at' => now(),
            'ends_at' => now()->addDays(14),
        ]);

        return redirect()->route('admin.events', ['event' => $event->code])
            ->with('admin_event_status', "Event \"{$event->title}\" ({$event->code}) berhasil dibuat.");
    }

    /**
     * Perbarui informasi event yang dipilih di database.
     */
    public function updateEvent(Request $request): RedirectResponse
    {
        if (! $this->isAuthorizedAdmin()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'event_code' => ['required', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:500'],
            'start_date' => ['nullable', 'string', 'max:30'],
            'end_date' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:Draft,Berlangsung,Selesai'],
        ]);

        $event = VotingEvent::query()->where('code', $validated['event_code'])->first();

        if ($event !== null) {
            $updates = [
                'title' => $validated['title'],
                'description' => $validated['description'],
                'status' => strtolower($validated['status']),
            ];

            if (! empty($validated['start_date'])) {
                $parsedStart = $this->parseIndonesianDate($validated['start_date']);
                if ($parsedStart !== null) {
                    $updates['starts_at'] = $parsedStart;
                }
            }

            if (! empty($validated['end_date'])) {
                $parsedEnd = $this->parseIndonesianDate($validated['end_date']);
                if ($parsedEnd !== null) {
                    $updates['ends_at'] = $parsedEnd->endOfDay();
                }
            }

            $event->update($updates);
        }

        return redirect()->route('admin.events', ['event' => $validated['event_code']])
            ->with('admin_event_status', "Perubahan untuk \"{$validated['title']}\" berhasil disimpan ke database.");
    }

    /**
     * Hapus event voting beserta kandidatnya.
     */
    public function destroyEvent(VotingEvent $event): RedirectResponse
    {
        if (! $this->isAuthorizedAdmin()) {
            return redirect()->route('admin.login');
        }

        $title = $event->title;
        $event->delete();

        return redirect()->route('admin.events')
            ->with('admin_event_status', "Event \"{$title}\" berhasil dihapus.");
    }

    /**
     * Tambah kandidat baru ke event voting tertentu.
     */
    public function storeCandidate(Request $request, VotingEvent $event): RedirectResponse
    {
        if (! $this->isAuthorizedAdmin()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:255'],
            'theme' => ['required', 'in:lavender,peach,lime'],
        ]);

        $nextNumber = $event->candidates()->count() + 1;
        $imageByTheme = [
            'lavender' => 'images/candidate-nara.png',
            'peach' => 'images/candidate-bima.png',
            'lime' => 'images/candidate-citra.png',
        ];

        $event->candidates()->create([
            'number' => str_pad((string) $nextNumber, 2, '0', STR_PAD_LEFT),
            'name' => $validated['name'],
            'bio' => $validated['bio'] ?: 'Kandidat pilihan komunitas GasVote.',
            'theme' => $validated['theme'],
            'image' => $imageByTheme[$validated['theme']] ?? 'images/candidate-nara.png',
            'votes_count' => 0,
        ]);

        return redirect()->route('admin.events', ['event' => $event->code])
            ->with('admin_event_status', "Kandidat \"{$validated['name']}\" berhasil ditambahkan ke {$event->title}.");
    }

    /**
     * Perbarui data kandidat.
     */
    public function updateCandidate(Request $request, Candidate $candidate): RedirectResponse
    {
        if (! $this->isAuthorizedAdmin()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:255'],
            'theme' => ['required', 'in:lavender,peach,lime'],
        ]);

        $candidate->update([
            'name' => $validated['name'],
            'bio' => $validated['bio'] ?: $candidate->bio,
            'theme' => $validated['theme'],
        ]);

        return redirect()->route('admin.events', ['event' => $candidate->votingEvent?->code])
            ->with('admin_event_status', "Data kandidat \"{$candidate->name}\" berhasil diperbarui.");
    }

    /**
     * Hapus kandidat dari event voting.
     */
    public function destroyCandidate(Candidate $candidate): RedirectResponse
    {
        if (! $this->isAuthorizedAdmin()) {
            return redirect()->route('admin.login');
        }

        $eventCode = $candidate->votingEvent?->code;
        $name = $candidate->name;
        $candidate->delete();

        return redirect()->route('admin.events', ['event' => $eventCode])
            ->with('admin_event_status', "Kandidat \"{$name}\" berhasil dihapus.");
    }

    /**
     * Tambah paket data Telkomsel & bonus suara baru.
     */
    public function storePackage(Request $request): RedirectResponse
    {
        if (! $this->isAuthorizedAdmin()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'gb' => ['required', 'integer', 'min:1', 'max:1000'],
            'duration' => ['required', 'string', 'max:40'],
            'price' => ['required', 'integer', 'min:1000'],
            'bonus_votes' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $quota = "{$validated['gb']} GB";
        $baseSlug = Str::slug($quota);
        $slug = $baseSlug;
        $suffix = 1;
        while (DataPackage::query()->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        DataPackage::query()->create([
            'slug' => $slug,
            'provider' => 'Telkomsel',
            'quota' => $quota,
            'gb' => (int) $validated['gb'],
            'detail' => "{$validated['duration']} · Kuota nasional",
            'duration' => $validated['duration'],
            'price' => (int) $validated['price'],
            'bonus_votes' => (int) $validated['bonus_votes'],
            'recommended_order' => (int) DataPackage::query()->max('recommended_order') + 1,
            'is_active' => $request->boolean('is_active', true),
            'is_featured_landing' => false,
            'is_highlighted' => false,
        ]);

        return redirect()->route('admin.events')
            ->with('admin_event_status', "Paket Telkomsel {$quota} berhasil ditambahkan.");
    }

    /**
     * Perbarui paket data Telkomsel & bonus suara.
     */
    public function updatePackage(Request $request, DataPackage $package): RedirectResponse
    {
        if (! $this->isAuthorizedAdmin()) {
            return redirect()->route('admin.login');
        }

        $validated = $request->validate([
            'gb' => ['required', 'integer', 'min:1', 'max:1000'],
            'duration' => ['required', 'string', 'max:40'],
            'price' => ['required', 'integer', 'min:1000'],
            'bonus_votes' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $quota = "{$validated['gb']} GB";

        $package->update([
            'quota' => $quota,
            'gb' => (int) $validated['gb'],
            'duration' => $validated['duration'],
            'detail' => "{$validated['duration']} · Kuota nasional",
            'price' => (int) $validated['price'],
            'bonus_votes' => (int) $validated['bonus_votes'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.events')
            ->with('admin_event_status', "Paket Telkomsel {$quota} berhasil diperbarui.");
    }

    /**
     * Hapus paket data Telkomsel.
     */
    public function destroyPackage(DataPackage $package): RedirectResponse
    {
        if (! $this->isAuthorizedAdmin()) {
            return redirect()->route('admin.login');
        }

        $label = "{$package->provider} {$package->quota}";
        $package->delete();

        return redirect()->route('admin.events')
            ->with('admin_event_status', "Paket {$label} berhasil dihapus.");
    }

    private function isAuthorizedAdmin(): bool
    {
        $user = Auth::user();

        return $user instanceof User && $user->isAdmin();
    }

    private function parseIndonesianDate(string $value): ?Carbon
    {
        $cleaned = preg_replace('/\s+/', '', $value);

        if ($cleaned === null) {
            return null;
        }

        try {
            return Carbon::createFromFormat('d/m/Y', $cleaned, 'Asia/Jakarta');
        } catch (\Throwable) {
            return null;
        }
    }
}
