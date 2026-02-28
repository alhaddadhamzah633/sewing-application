<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemGroup;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    private $uploadPath = 'uploads/items';

    public function __construct()
    {
        // إنشاء مجلد الرفع تلقائياً
        if (!is_dir(public_path($this->uploadPath))) {
            mkdir(public_path($this->uploadPath), 0777, true);
        }
    }

    public function index()
    {
        $items = Item::with('group')->orderBy('id', 'DESC')->paginate(20);
        return view('items.index', compact('items'));
    }

    public function create()
    {
        $groups = ItemGroup::orderBy('name')->get();
        return view('items.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'barcode'       => 'nullable|string|max:255',
            'item_group_id' => 'nullable|exists:item_groups,id',
            'image'         => 'nullable|image|max:4096',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {

            $file = $request->file('image');
            $name = time().'_'.$file->getClientOriginalName();

            $file->move(public_path($this->uploadPath), $name);

            $data['image'] = $this->uploadPath.'/'.$name;
        }

        Item::create($data);

        return redirect()->route('items.index')->with('success', 'تم إضافة الصنف بنجاح');
    }

    public function edit(Item $item)
    {
        $groups = ItemGroup::orderBy('name')->get();
        return view('items.edit', compact('item','groups'));
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'barcode'       => 'nullable|string|max:255',
            'item_group_id' => 'nullable|exists:item_groups,id',
            'image'         => 'nullable|image|max:4096',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {

            if ($item->image && file_exists(public_path($item->image))) {
                @unlink(public_path($item->image));
            }

            $file = $request->file('image');
            $name = time().'_'.$file->getClientOriginalName();

            $file->move(public_path($this->uploadPath), $name);

            $data['image'] = $this->uploadPath.'/'.$name;
        }

        $item->update($data);

        return redirect()->route('items.index')->with('success', 'تم تحديث الصنف');
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('items.index')->with('success', 'تم حذف الصنف');
    }

    public function restore($id)
    {
        $item = Item::withTrashed()->findOrFail($id);
        $item->restore();

        return redirect()->route('items.index')->with('success', 'تم استعادة الصنف');
    }
}
