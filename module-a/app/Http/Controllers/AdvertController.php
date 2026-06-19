<?php

namespace App\Http\Controllers;

use App\Models\Advert;
use App\Models\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdvertController extends Controller
{
    private array $userTransitions = [
        'draft'     => ['moderation', 'archived'],
        'published' => ['draft', 'archived'],
        'declined'  => ['draft', 'archived'],
    ];

    private array $moderatorTransitions = [
        'moderation' => ['published', 'declined'],
        'published'  => ['declined'],
    ];

    public function index(Request $request)
    {
        $col   = $request->input('sort_by') === 'price' ? 'price' : 'created_at';
        $order = in_array($request->input('sort'), ['asc', 'desc']) ? $request->input('sort') : 'desc';

        $top = $this->buildQuery($request, applyText: true, applyPrice: true, priceTolerance: 0)
            ->whereHas('activeServices', fn($q) => $q->where('type', 'top'))
            ->with(['activeServices' => fn($q) => $q->where('type', 'top')])
            ->get()
            ->sortByDesc(fn($a) => optional($a->activeServices->where('type', 'top')->first())->created_at)
            ->values();

        $vip = $this->buildQuery($request, applyText: false, applyPrice: true, priceTolerance: 100)
            ->whereHas('activeServices', fn($q) => $q->where('type', 'vip'))
            ->whereNotIn('id', $top->pluck('id'))
            ->get()->shuffle()->take(3)->values();

        $regular = $this->buildQuery($request, applyText: true, applyPrice: true, priceTolerance: 0)
            ->whereNotIn('id', $top->pluck('id')->merge($vip->pluck('id')))
            ->orderBy($col, $order)->get();

        $all     = $top->concat($vip)->concat($regular)->values();
        $page    = max(1, (int) $request->input('page', 1));
        $perPage = max(1, (int) $request->input('per_page', 10));
        $total   = $all->count();

        return response()->json([
            'data' => $all->forPage($page, $perPage)->values(),
            'meta' => ['current_page' => $page, 'per_page' => $perPage, 'total' => $total, 'last_page' => (int) ceil($total / $perPage)],
        ]);
    }

    public function show(Request $request, int $id)
    {
        $advert = Advert::with(['user', 'category'])->findOrFail($id);
        $user   = Auth::user();

        if ($user?->role === 'user')
            View::updateOrCreate(['advert_id' => $id, 'user_id' => $user->id], ['updated_at' => now()]);

        return response()->json($advert);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:200',
            'text'        => 'required|string|max:1000',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'photos'      => 'required|array|min:1',
            'photos.*'    => 'required',
        ]);

        return response()->json(Advert::create([
            ...$data,
            'photos'  => $this->handlePhotos($request, 'photos'),
            'user_id' => Auth::id(),
            'status'  => 'draft',
        ])->load(['user', 'category']), 201);
    }

    public function update(Request $request, int $id)
    {
        $advert = Advert::findOrFail($id);
        $user   = Auth::user();

        if ($user->role === 'user') {
            if ($advert->user_id !== $user->id)
                return response()->json(['message' => 'Forbidden'], 403);
            if ($advert->status !== 'draft')
                return response()->json(['message' => 'Only draft adverts can be edited'], 422);
        }

        $data = $request->validate([
            'title'       => 'sometimes|string|max:200',
            'text'        => 'sometimes|string|max:1000',
            'price'       => 'sometimes|numeric|min:0',
            'category_id' => 'sometimes|exists:categories,id',
            'photos'      => 'sometimes|array|min:1',
            'photos.*'    => 'sometimes',
        ]);

        if ($request->hasFile('photos') || $request->has('photos'))
            $data['photos'] = $this->handlePhotos($request, 'photos');

        $advert->update($data);
        return response()->json($advert->fresh()->load(['user', 'category']));
    }

    public function destroy(int $id)
    {
        $advert = Advert::findOrFail($id);
        $user   = Auth::user();

        if ($advert->user_id !== $user->id)
            return response()->json(['message' => 'Forbidden'], 403);
        if (!in_array($advert->status, ['draft', 'archived']))
            return response()->json(['message' => 'Only draft or archived adverts can be deleted'], 422);

        $advert->delete();
        return response()->json(['message' => 'Deleted']);
    }

    public function changeStatus(Request $request, int $id)
    {
        $advert = Advert::findOrFail($id);
        $user   = Auth::user();

        ['status' => $new] = $request->validate([
            'status' => 'required|in:draft,moderation,declined,published,archived',
        ]);

        $cur = $advert->status;

        if ($user->role === 'moderator') {
            $allowed = $this->moderatorTransitions[$cur] ?? [];
        } else {
            if ($advert->user_id !== $user->id)
                return response()->json(['message' => 'Forbidden'], 403);
            $allowed = $this->userTransitions[$cur] ?? [];
        }

        if (!in_array($new, $allowed))
            return response()->json(['message' => "Cannot transition from {$cur} to {$new}"], 422);

        $advert->update(['status' => $new]);
        return response()->json($advert->fresh()->load(['user', 'category']));
    }

    private function handlePhotos(Request $request, string $field): array
    {
        if ($request->hasFile($field))
            return collect($request->file($field))
                ->map(fn($f) => url('storage/' . $f->store('photos', 'public')))
                ->all();

        return $request->input($field, []);
    }

    private function buildQuery(Request $request, bool $applyText, bool $applyPrice, int $priceTolerance)
    {
        $q = Advert::with(['user', 'category'])->where('status', 'published');

        if ($request->filled('category_id'))
            $q->where('category_id', $request->category_id);

        if ($applyText && $request->filled('search')) {
            $s = $request->search;
            $q->where(fn($sub) => $sub
                ->where('title', 'like', "%{$s}%")
                ->orWhere('text', 'like', "%{$s}%")
                ->orWhereHas('category', fn($c) => $c->where('name', 'like', "%{$s}%"))
                ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$s}%"))
            );
        }

        if ($applyPrice && $request->filled('price_from'))
            $q->where('price', '>=', (float) $request->price_from - $priceTolerance);
        if ($applyPrice && $request->filled('price_to'))
            $q->where('price', '<=', (float) $request->price_to + $priceTolerance);

        return $q;
    }
    
}
