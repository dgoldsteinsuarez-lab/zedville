<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ParticipationService;
use App\Services\Wardrobe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * The closet of a student: the things that last which they have bought in the shops (App\Services\Wardrobe reads them from
 * the orders, so nothing has to be added here when something is bought). The catalogue below is an older list, of its own.
 */
class ClosetController extends Controller
{
    /** GET /closet: one's own; with ?student=, for their tutor or their school, a student's. */
    public function index(Request $request)
    {
        $user = $request->user();
        if ($request->filled('student')) {
            abort_unless($user->isAdminOrTutor() && $user->canManageStudent($request->integer('student')), 403);

            return view('closet.index', ['wardrobe' => Wardrobe::page(User::where('role', 4)->findOrFail($request->integer('student')), false)]);
        }
        app(ParticipationService::class)->award($user->id, 'closet_enter');

        return view('closet.index', ['wardrobe' => Wardrobe::page($user)]);
    }

    // ── AUTH HELPERS ──────────────────────────────────────────

    private function requireAuth()
    {
        if (!auth()->check()) {
            abort(401, 'Unauthorized');
        }
    }

    private function requireAdminOrTutor()
    {
        if (!auth()->user()->isAdminOrTutor()) {
            abort(403, 'Forbidden');
        }
    }

    /** The catalogue is the same for every school. */
    private function requireOwner()
    {
        if (!auth()->user()->isOwner()) {
            abort(403, 'Forbidden');
        }
    }

    // ── STUDENT ROUTES ────────────────────────────────────────

    /**
     * GET /closet/mine
     * Returns the logged-in student's full closet as JSON.
     *
     * Response: { items: [ ClosetItem ], totalValue: number }
     */
    public function mine()
    {
        $this->requireAuth();

        return $this->json(auth()->user());
    }

    /**
     * GET /closet/student/{studentId}
     * Tutor/admin: view any student's closet.
     */
    public function studentCloset(string $studentId)
    {
        $this->requireAuth();
        $this->requireAdminOrTutor();
        // Staff only see students in their own scope (Tutor = own classes, School Admin = own school).
        abort_unless(auth()->user()->canManageStudent($studentId), 403);

        return $this->json(User::findOrFail($studentId));
    }

    // ── CATALOG ROUTES ────────────────────────────────────────

    /**
     * GET /closet/catalog
     * Returns all active durable goods in the catalog.
     */
    public function catalog()
    {
        $this->requireAuth();

        $rows = DB::table('durable_goods_catalog')
            ->where('is_active', 1)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return response()->json([
            'items' => $rows->map(fn($r) => $this->formatCatalogItem($r)),
        ]);
    }

    /**
     * POST /closet/catalog
     * Admin: add a new item to the catalog.
     * Body (JSON): { name, category, icon, priceZeds, lifespanYears, description? }
     */
    public function catalogStore(Request $request)
    {
        $this->requireAuth();
        $this->requireOwner();

        $data = $request->validate([
            'name' => 'required|string|max:128',
            'category' => 'required|string|in:tech,transport,home,clothing,tools,other',
            'icon' => 'required|string|max:8',
            'priceZeds' => 'required|integer|min:1',
            'lifespanYears' => 'required|integer|min:3',
            'description' => 'nullable|string',
        ]);

        $id = DB::table('durable_goods_catalog')->insertGetId([
            'name' => $data['name'],
            'category' => $data['category'],
            'icon' => $data['icon'],
            'price_zeds' => $data['priceZeds'],
            'lifespan_years' => $data['lifespanYears'],
            'description' => $data['description'] ?? null,
            'is_active' => 1,
            'created_at' => now(),
        ]);

        $item = DB::table('durable_goods_catalog')->find($id);

        return response()->json(['item' => $this->formatCatalogItem($item)], 201);
    }

    /**
     * PUT /closet/catalog/{id}
     * Admin: update a catalog item.
     */
    public function catalogUpdate(Request $request, int $id)
    {
        $this->requireAuth();
        $this->requireOwner();

        $data = $request->validate([
            'name' => 'sometimes|string|max:128',
            'category' => 'sometimes|string|in:tech,transport,home,clothing,tools,other',
            'icon' => 'sometimes|string|max:8',
            'priceZeds' => 'sometimes|integer|min:1',
            'lifespanYears' => 'sometimes|integer|min:3',
            'description' => 'nullable|string',
            'isActive' => 'sometimes|boolean',
        ]);

        $update = array_filter([
            'name' => $data['name'] ?? null,
            'category' => $data['category'] ?? null,
            'icon' => $data['icon'] ?? null,
            'price_zeds' => $data['priceZeds'] ?? null,
            'lifespan_years' => $data['lifespanYears'] ?? null,
            'description' => $data['description'] ?? null,
            'is_active' => isset($data['isActive']) ? (int) $data['isActive'] : null,
        ], fn($v) => !is_null($v));

        if (empty($update)) {
            return response()->json(['error' => 'No fields to update'], 400);
        }

        $affected = DB::table('durable_goods_catalog')->where('id', $id)->update($update);

        if (!$affected) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        $item = DB::table('durable_goods_catalog')->find($id);
        return response()->json(['item' => $this->formatCatalogItem($item)]);
    }

    // ── PRIVATE HELPERS ───────────────────────────────────────

    private function json(User $student)
    {
        $items = Wardrobe::things($student)->map(fn ($thing) => [
            'id' => $thing->id,
            'name' => $thing->name,
            'icon' => $thing->picture,
            'purchaseDate' => $thing->bought->toDateString(),
            'pricePaidZeds' => $thing->price,
            'lifespanYears' => $thing->years,
            'lifeUsedPct' => (int) round(100 * min(1, $thing->bought->floatDiffInYears(now()) / $thing->years)),
            'costPerYear' => $thing->year,
        ]);

        return response()->json(['items' => $items, 'totalValue' => $items->sum('pricePaidZeds')]);
    }

    private function formatCatalogItem(object $row): array
    {
        return [
            'id' => $row->id,
            'name' => \App\Support\ContentTranslations::get('products', $row->name),
            'category' => $row->category,

            // Your products table has "image"
            'icon' => $row->image ?? '',

            'priceZeds' => (int) ($row->price_zeds ?? $row->price ?? 0),
            'lifespanYears' => (int) ($row->lifespan_years ?? 3),
            'description' => $row->description ?? '',
            'isActive' => (bool) ($row->is_active ?? true),
        ];
    }
}
