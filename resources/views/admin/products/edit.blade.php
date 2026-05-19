@extends('layouts.master')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h3>Sửa sản phẩm</h3>

    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">

        Quay lại

    </a>

</div>

<form method="POST" enctype="multipart/form-data" action="{{ route('admin.products.update', $product->id) }}">

    @csrf
    @method('PUT')

    {{-- ================= THÔNG TIN CƠ BẢN ================= --}}
    <div class="row">

        {{-- tên --}}
        <div class="col-md-6 mb-3">

            <label class="form-label">
                Tên sản phẩm
            </label>

            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control"
                placeholder="VD: Cafe sữa">

        </div>

        {{-- giá --}}
        <div class="col-md-6 mb-3">

            <label class="form-label">
                Giá cơ bản
            </label>

            <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control"
                placeholder="VD: 30000">

        </div>

        {{-- category --}}
        <div class="col-md-6 mb-3">

            <label class="form-label">
                Danh mục
            </label>

            <select name="category_id" class="form-control">

                @foreach($categories as $c)

                <option value="{{ $c->id }}" {{ $c->id == $product->category_id ? 'selected' : '' }}>

                    {{ $c->name }}

                </option>

                @endforeach

            </select>

        </div>

        {{-- ảnh --}}
        <div class="col-md-6 mb-3">

            <label class="form-label d-block">
                Ảnh sản phẩm
            </label>

            @if($product->image)

            <img src="/storage/{{ $product->image }}" width="120" class="rounded border mb-2">

            @endif

            <input type="file" name="image" class="form-control">

        </div>

        {{-- mô tả --}}
        <div class="col-md-12 mb-4">

            <label class="form-label">
                Mô tả
            </label>

            <textarea name="description" rows="3" class="form-control"
                placeholder="Mô tả sản phẩm">{{ old('description', $product->description) }}</textarea>

        </div>

    </div>

    {{-- ================= SIZE ================= --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">
                Size & Giá
            </h5>

        </div>

        <div class="card-body">

            @php
            $sizes = $product->sizes->keyBy('size');
            @endphp

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Size S
                    </label>

                    <input type="number" name="sizes[S]" class="form-control" value="{{ $sizes['S']->price ?? '' }}"
                        placeholder="Giá thêm">

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Size M
                    </label>

                    <input type="number" name="sizes[M]" class="form-control" value="{{ $sizes['M']->price ?? '' }}"
                        placeholder="Giá thêm">

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Size L
                    </label>

                    <input type="number" name="sizes[L]" class="form-control" value="{{ $sizes['L']->price ?? '' }}"
                        placeholder="Giá thêm">

                </div>

            </div>

        </div>

    </div>

    {{-- ================= NGUYÊN LIỆU ================= --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                Công thức nguyên liệu
            </h5>

            <button type="button" class="btn btn-light btn-sm" onclick="addIngredientRow()">

                + Thêm nguyên liệu

            </button>

        </div>

        <div class="card-body">

            <div id="ingredientWrapper">

                @foreach($product->ingredients as $item)

                <div class="ingredient-item border rounded p-3 mb-3 bg-light">

                    <div class="row">

                        {{-- nguyên liệu --}}
                        <div class="col-md-5 mb-2">

                            <label class="form-label">
                                Nguyên liệu
                            </label>

                            <select name="ingredient_ids[]" class="form-control">

                                <option value="">
                                    -- Chọn nguyên liệu --
                                </option>

                                @foreach($ingredients as $ingredient)

                                <option value="{{ $ingredient->id }}"
                                    {{ $ingredient->id == $item->id ? 'selected' : '' }}>

                                    {{ $ingredient->name }}
                                    ({{ $ingredient->unit }})

                                </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- số lượng --}}
                        <div class="col-md-5 mb-2">

                            <label class="form-label">
                                Số lượng dùng
                            </label>

                            <input type="number" step="0.1" name="ingredient_quantities[]" class="form-control"
                                value="{{ $item->pivot->quantity }}" placeholder="VD: 10">

                        </div>

                        {{-- xóa --}}
                        <div class="col-md-2 mb-2 d-flex align-items-end">

                            <button type="button" class="btn btn-danger w-100" onclick="removeIngredientRow(this)">

                                Xóa

                            </button>

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

    </div>

    {{-- BUTTON --}}
    <div class="mt-4">

        <button class="btn btn-primary px-4">

            Cập nhật sản phẩm

        </button>

    </div>

</form>

{{-- ================= TEMPLATE ================= --}}
<div id="ingredientTemplate" style="display:none;">

    <div class="ingredient-item border rounded p-3 mb-3 bg-light">

        <div class="row">

            {{-- nguyên liệu --}}
            <div class="col-md-5 mb-2">

                <label class="form-label">
                    Nguyên liệu
                </label>

                <select name="ingredient_ids[]" class="form-control">

                    <option value="">
                        -- Chọn nguyên liệu --
                    </option>

                    @foreach($ingredients as $ingredient)

                    <option value="{{ $ingredient->id }}">

                        {{ $ingredient->name }}
                        ({{ $ingredient->unit }})

                    </option>

                    @endforeach

                </select>

            </div>

            {{-- số lượng --}}
            <div class="col-md-5 mb-2">

                <label class="form-label">
                    Số lượng dùng
                </label>

                <input type="number" step="0.1" name="ingredient_quantities[]" class="form-control"
                    placeholder="VD: 10">

            </div>

            {{-- xóa --}}
            <div class="col-md-2 mb-2 d-flex align-items-end">

                <button type="button" class="btn btn-danger w-100" onclick="removeIngredientRow(this)">

                    Xóa

                </button>

            </div>

        </div>

    </div>

</div>

<script>
    // ================= THÊM =================
    function addIngredientRow() {

        let template =
            document.getElementById(
                'ingredientTemplate'
            ).innerHTML;

        document.getElementById(
            'ingredientWrapper'
        ).insertAdjacentHTML(
            'beforeend',
            template
        );
    }

    // ================= XÓA =================
    function removeIngredientRow(button) {

        button.closest(
            '.ingredient-item'
        ).remove();
    }

    // nếu chưa có nguyên liệu thì thêm 1 dòng mặc định
    window.onload = function() {

        let wrapper =
            document.getElementById(
                'ingredientWrapper'
            );

        if (
            wrapper.children.length === 0
        ) {
            addIngredientRow();
        }
    }
</script>

@endsection