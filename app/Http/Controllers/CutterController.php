<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\PartnerType;
use Illuminate\Http\Request;

class CutterController extends Controller
{
    /**
     * جلب ID نوع "cutter"
     */
    protected function cutterTypeId(): int
    {
        static $id = null;

        if ($id !== null) {
            return $id;
        }

        $id = (int) PartnerType::where('code', 'cutter')->value('id');

        if (!$id) {
            abort(500, "نوع الشريك (cutter) غير موجود في جدول partner_types.");
        }

        return $id;
    }

    /**
     * استعلام القصاصين فقط
     */
    protected function cuttersQuery(bool $withTrashed = false)
    {
        $q = Partner::query()
            ->where('partner_type_id', $this->cutterTypeId());

        if ($withTrashed) {
            $q->withTrashed();
        }

        return $q;
    }

    public function index()
    {
        $cutters = $this->cuttersQuery()
            ->orderBy('id', 'DESC')
            ->paginate(15);

        return view('cutters.index', compact('cutters'));
    }

    public function create()
    {
        return view('cutters.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:30',
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            // إذا عندك active في الفورم:
            'active'  => 'sometimes|boolean',
        ]);

        Partner::create([
            'partner_type_id' => $this->cutterTypeId(),
            'name'            => $validated['name'],
            'phone'           => $validated['phone']   ?? null,
            'email'           => $validated['email']   ?? null,
            'address'         => $validated['address'] ?? null,
            'active'          => $validated['active']  ?? true, // افتراضي فعال
        ]);

        return redirect()->route('cutters.index')
            ->with('success','تم إضافة القصّاف بنجاح.');
    }

    public function edit($id)
    {
        $cutter = $this->cuttersQuery(true)->findOrFail($id);

        return view('cutters.edit', compact('cutter'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:30',
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'active'  => 'sometimes|boolean',
        ]);

        $cutter = $this->cuttersQuery(true)->findOrFail($id);

        $cutter->update([
            'name'    => $validated['name'],
            'phone'   => $validated['phone']   ?? null,
            'email'   => $validated['email']   ?? null,
            'address' => $validated['address'] ?? null,
            'active'  => $validated['active']  ?? $cutter->active,
        ]);

        return redirect()->route('cutters.index')
            ->with('success','تم تحديث بيانات القصّاف.');
    }

    public function destroy($id)
    {
        $cutter = $this->cuttersQuery(true)->findOrFail($id);
        $cutter->delete();

        return redirect()->route('cutters.index')
            ->with('success','تم حذف القصّاف.');
    }

    public function restore($id)
    {
        $cutter = $this->cuttersQuery(true)->onlyTrashed()->findOrFail($id);
        $cutter->restore();

        return redirect()->route('cutters.index')
            ->with('success','تم استعادة القصّاف.');
    }
}
