<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\PartnerType;
use Illuminate\Http\Request;

class TailorController extends Controller
{
    /**
     * جلب ID نوع "tailor"
     */
    protected function tailorTypeId(): int
    {
        static $id = null;

        if ($id !== null) {
            return $id;
        }

        $id = (int) PartnerType::where('code', 'tailor')->value('id');

        if (!$id) {
            abort(500, "نوع الشريك (tailor) غير موجود في جدول partner_types.");
        }

        return $id;
    }

    /**
     * استعلام الخياطين فقط
     */
    protected function tailorsQuery(bool $withTrashed = false)
    {
        $q = Partner::query()
            ->where('partner_type_id', $this->tailorTypeId());

        if ($withTrashed) {
            $q->withTrashed();
        }

        return $q;
    }

    public function index()
    {
        $tailors = $this->tailorsQuery()
            ->orderBy('id', 'DESC')
            ->paginate(20);

        return view('tailors.index', compact('tailors'));
    }

    public function create()
    {
        return view('tailors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'active'  => 'sometimes|boolean',
        ]);

        Partner::create([
            'partner_type_id' => $this->tailorTypeId(),
            'name'            => $validated['name'],
            'phone'           => $validated['phone']   ?? null,
            'email'           => $validated['email']   ?? null,
            'address'         => $validated['address'] ?? null,
            'active'          => $validated['active']  ?? true,
        ]);

        return redirect()->route('tailors.index')
            ->with('success', 'تم إضافة الخياط بنجاح.');
    }

    public function edit($id)
    {
        $tailor = $this->tailorsQuery(true)->findOrFail($id);

        return view('tailors.edit', compact('tailor'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'active'  => 'sometimes|boolean',
        ]);

        $tailor = $this->tailorsQuery(true)->findOrFail($id);

        $tailor->update([
            'name'    => $validated['name'],
            'phone'   => $validated['phone']   ?? null,
            'email'   => $validated['email']   ?? null,
            'address' => $validated['address'] ?? null,
            // إذا لم يُرسل active نخليه كما هو (أفضل من جعله false تلقائيًا)
            'active'  => array_key_exists('active', $validated) ? $validated['active'] : $tailor->active,
        ]);

        return redirect()->route('tailors.index')
            ->with('success', 'تم تحديث بيانات الخياط.');
    }

    public function destroy($id)
    {
        $tailor = $this->tailorsQuery(true)->findOrFail($id);
        $tailor->delete();

        return redirect()->route('tailors.index')
            ->with('success', 'تم حذف الخياط.');
    }

    public function restore($id)
    {
        $tailor = $this->tailorsQuery(true)->onlyTrashed()->findOrFail($id);
        $tailor->restore();

        return redirect()->route('tailors.index')
            ->with('success', 'تم استعادة الخياط.');
    }
}
