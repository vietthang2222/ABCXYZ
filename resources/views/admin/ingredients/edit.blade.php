@extends('layouts.master')

@section('content')

<h3 class="mb-4">Sửa nguyên liệu</h3>

<form action="{{ route('admin.ingredients.update', $ingredient->id) }}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PUT')

    {{-- TÊN --}}
    <div class="mb-3">

        <label class="form-label">
            Tên nguyên liệu
        </label>

        <input type="text" name="name" value="{{ old('name', $ingredient->name) }}" class="form-control">

    </div>

    {{-- ẢNH --}}
    <div class="mb-3">

        <label class="form-label">
            Ảnh nguyên liệu
        </label>

        <br>

        @if($ingredient->image)

        <img src="{{ asset('storage/' . $ingredient->image) }}" width="120" height="120" style="
                object-fit:cover;
                border-radius:12px;
                border:1px solid #ddd;
                margin-bottom:10px;
            ">

        @endif

        <input type="file" name="image" class="form-control">

    </div>


    {{-- Loại nguyên liệu --}}

    <div class="mb-3">

        <label>Loại nguyên liệu</label>

        <select name="type" class="form-control">

            <option value="normal" {{ $ingredient->type == 'normal' ? 'selected' : '' }}>
                Bình thường
            </option>

            <option value="sugar" {{ $ingredient->type == 'sugar' ? 'selected' : '' }}>
                Đường
            </option>

            <option value="ice" {{ $ingredient->type == 'ice' ? 'selected' : '' }}>
                Đá
            </option>

        </select>

    </div>


    {{-- NHÀ CUNG CẤP --}}
    <div class="mb-3">

        <label class="form-label">
            Nhà cung cấp
        </label>

        <select name="supplier_id" class="form-control">

            <option value="">
                -- Chọn nhà cung cấp --
            </option>

            @foreach($suppliers as $supplier)

            <option value="{{ $supplier->id }}" {{ $ingredient->supplier_id == $supplier->id ? 'selected' : '' }}>

                {{ $supplier->name }}

            </option>

            @endforeach

        </select>

    </div>

    {{-- TỒN KHO --}}
    <div class="mb-3">

        <label class="form-label">
            Tồn kho
        </label>

        <input type="number" step="0.1" name="stock" value="{{ old('stock', $ingredient->stock) }}"
            class="form-control">

    </div>

    {{-- ĐƠN VỊ --}}
    <div class="mb-3">

        <label class="form-label">
            Đơn vị
        </label>

        <select name="unit" class="form-control">

            <option value="g" {{ $ingredient->unit == 'g' ? 'selected' : '' }}>
                Gram (g)
            </option>

            <option value="ml" {{ $ingredient->unit == 'ml' ? 'selected' : '' }}>
                Mililít (ml)
            </option>

            <option value="piece" {{ $ingredient->unit == 'piece' ? 'selected' : '' }}>
                Cái
            </option>

            <option value="fruit" {{ $ingredient->unit == 'fruit' ? 'selected' : '' }}>
                Quả
            </option>

        </select>

    </div>

    <button class="btn btn-primary">

        Cập nhật

    </button>

</form>

@endsection