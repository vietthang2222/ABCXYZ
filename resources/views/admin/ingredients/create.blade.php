@extends('layouts.master')

@section('content')

<h3 class="mb-4">Thêm nguyên liệu</h3>

<form action="{{ route('admin.ingredients.store') }}" method="POST" enctype="multipart/form-data">

    @csrf

    {{-- TÊN --}}
    <div class="mb-3">

        <label class="form-label">
            Tên nguyên liệu
        </label>

        <input type="text" name="name" class="form-control" placeholder="VD: Cafe, Sữa, Matcha"
            value="{{ old('name') }}">

    </div>

    {{-- ẢNH --}}
    <div class="mb-3">

        <label class="form-label">
            Ảnh nguyên liệu
        </label>

        <input type="file" name="image" class="form-control">

    </div>


    {{-- Loại nguyên liệu --}}
    <div class="mb-3">

        <label>Loại nguyên liệu</label>

        <select name="type" class="form-control">

            <option value="normal">
                Bình thường
            </option>

            <option value="sugar">
                Đường
            </option>

            <option value="ice">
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

            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>

                {{ $supplier->name }}

            </option>

            @endforeach

        </select>

    </div>

    {{-- TỒN KHO --}}
    <div class="mb-3">

        <label class="form-label">
            Tồn kho ban đầu
        </label>

        <input type="number" step="0.1" name="stock" class="form-control" placeholder="VD: 1000"
            value="{{ old('stock') }}">

    </div>

    {{-- ĐƠN VỊ --}}
    <div class="mb-3">

        <label class="form-label">
            Đơn vị
        </label>

        <select name="unit" class="form-control">

            <option value="g">
                Gram (g)
            </option>

            <option value="ml">
                Mililít (ml)
            </option>

            <option value="piece">
                Cái
            </option>

            <option value="fruit">
                Quả
            </option>

        </select>

    </div>

    <button class="btn btn-success">

        Lưu nguyên liệu

    </button>

</form>

@endsection