<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Supplier;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DANH SÁCH
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $ingredients = Ingredient::with('supplier')
            ->latest()
            ->get();

        return view(
            'admin.ingredients.index',
            compact('ingredients')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM THÊM
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $suppliers = Supplier::all();

        return view(
            'admin.ingredients.create',
            compact('suppliers')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LƯU
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required',

            'stock' => 'required|numeric|min:0',

            'unit' => 'required',

            'type' => 'required|in:normal,sugar,ice',

            'supplier_id' => 'nullable|exists:suppliers,id',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp'
        ]);

        $data = [

            'name' => $request->name,

            'stock' => $request->stock,

            'unit' => $request->unit,

            // KHÔNG NHẬP GIÁ -> TỰ GÁN 0
            'unit_price' => 0,

            'type' => $request->type,

            'supplier_id' => $request->supplier_id,
        ];

        /*
        |--------------------------------------------------------------------------
        | UPLOAD ẢNH
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            $data['image'] = $request->file('image')
                ->store('ingredients', 'public');
        }

        Ingredient::create($data);

        return redirect()
            ->route('admin.ingredients.index')
            ->with(
                'success',
                'Thêm nguyên liệu thành công'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM SỬA
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $ingredient = Ingredient::findOrFail($id);

        $suppliers = Supplier::all();

        return view(
            'admin.ingredients.edit',
            compact(
                'ingredient',
                'suppliers'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $request->validate([

            'name' => 'required',

            'stock' => 'required|numeric|min:0',

            'unit' => 'required',

            'type' => 'required|in:normal,sugar,ice',

            'supplier_id' => 'nullable|exists:suppliers,id',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp'
        ]);

        $ingredient = Ingredient::findOrFail($id);

        $data = [

            'name' => $request->name,

            'stock' => $request->stock,

            'unit' => $request->unit,

            // GIỮ NGUYÊN GIÁ CŨ
            'unit_price' => $ingredient->unit_price,

            'type' => $request->type,

            'supplier_id' => $request->supplier_id,
        ];

        /*
        |--------------------------------------------------------------------------
        | UPLOAD ẢNH MỚI
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            $data['image'] = $request->file('image')
                ->store('ingredients', 'public');
        }

        $ingredient->update($data);

        return redirect()
            ->route('admin.ingredients.index')
            ->with(
                'success',
                'Cập nhật thành công'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | XÓA
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $ingredient = Ingredient::findOrFail($id);

        $ingredient->delete();

        return back()->with(
            'success',
            'Xóa nguyên liệu thành công'
        );
    }
}
