<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    /**
     * عرض قائمة الفروع
     */
    public function index()
    {
        $branches = Branch::orderBy('id', 'DESC')->paginate(15);
        return view('branches.index', compact('branches'));
    }

    /**
     * فورم إنشاء فرع جديد
     */
    public function create()
    {
        return view('branches.create');
    }

    /**
     * حفظ الفرع
     */
    public function store(Request $request)
    {
        $request->validate([
            'branch_number' => 'required|numeric|unique:branches,branch_number',
            'name_ar'       => 'required|string',
            'phone_1'       => 'nullable|string',
            'logo'          => 'nullable|image|max:2048',
        ]);

        $data = $request->except('logo');

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $name = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('branch-logos'), $name);
            $data['logo'] = $name;
        }

        Branch::create($data);

        return redirect()->route('branches.index')
            ->with('success','تم إضافة الفرع بنجاح.');
    }

    /**
     * فورم تعديل
     */
    public function edit(Branch $branch)
    {
        return view('branches.edit', compact('branch'));
    }

    /**
     * تحديث الفرع
     */
    public function update(Request $request, Branch $branch)
    {
        $request->validate([
            'branch_number' => 'required|numeric|unique:branches,branch_number,' . $branch->id,
            'name_ar'       => 'required|string',
            'logo'          => 'nullable|image|max:2048',
        ]);

        $data = $request->except('logo');

        if ($request->hasFile('logo')) {

            // حذف القديم لو موجود
            if ($branch->logo && file_exists(public_path("branch-logos/{$branch->logo}"))) {
                @unlink(public_path("branch-logos/{$branch->logo}"));
            }

            $file = $request->file('logo');
            $name = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('branch-logos'), $name);
            $data['logo'] = $name;
        }

        $branch->update($data);

        return redirect()->route('branches.index')
            ->with('success','تم تحديث بيانات الفرع بنجاح.');
    }

    /**
     * حذف الفرع (SoftDelete)
     */
    public function destroy(Branch $branch)
    {
        $branch->delete();

        return redirect()->route('branches.index')
            ->with('success','تم حذف الفرع.');
    }

    /**
     * استعادة فرع محذوف
     */
    public function restore($id)
    {
        $branch = Branch::withTrashed()->findOrFail($id);
        $branch->restore();

        return redirect()->route('branches.index')
            ->with('success','تم استعادة الفرع.');
    }
}
