@extends('layouts.master')

@section('content')

<h3 class="mb-4">Thêm sản phẩm</h3>

<form method="POST" enctype="multipart/form-data" action="{{ route('admin.products.store') }}">

    @csrf

    {{-- ================= THÔNG TIN CƠ BẢN ================= --}}
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">
                Thông tin sản phẩm
            </h5>
        </div>

        <div class="card-body">

            <div class="row">

                {{-- tên --}}
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Tên sản phẩm
                    </label>

                    <input type="text" name="name" class="form-control" placeholder="VD: Cafe sữa">

                </div>

                {{-- giá --}}
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Giá bán
                    </label>

                    <input type="number" name="price" class="form-control" placeholder="VD: 30000">

                </div>

                {{-- danh mục --}}
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Danh mục
                    </label>

                    <select name="category_id" class="form-control">

                        @foreach($categories as $c)

                        <option value="{{ $c->id }}">
                            {{ $c->name }}
                        </option>

                        @endforeach

                    </select>

                </div>

                {{-- ảnh --}}
                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Ảnh sản phẩm
                    </label>

                    <input type="file" name="image" class="form-control">

                </div>

                {{-- mô tả --}}
                <div class="col-md-12 mb-3">

                    <label class="form-label">
                        Mô tả
                    </label>

                    <textarea name="description" rows="4" class="form-control"
                        placeholder="Nhập mô tả sản phẩm"></textarea>

                </div>

            </div>

        </div>

    </div>

    {{-- ================= SIZE ================= --}}
    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                Size & Giá
            </h5>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Size S
                    </label>

                    <input type="number" name="sizes[S]" class="form-control" placeholder="VD: 25000">

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Size M
                    </label>

                    <input type="number" name="sizes[M]" class="form-control" placeholder="VD: 30000">

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">
                        Size L
                    </label>

                    <input type="number" name="sizes[L]" class="form-control" placeholder="VD: 35000">

                </div>

            </div>

        </div>

    </div>

    {{-- ================= NGUYÊN LIỆU ================= --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                Công thức nguyên liệu
            </h5>

            <button type="button" class="btn btn-light btn-sm" onclick="addIngredientRow()">

                + Thêm nguyên liệu

            </button>

        </div>

        <div class="card-body">

            <div id="ingredientWrapper">

            </div>

        </div>

    </div>

    {{-- submit --}}
    <div class="mt-4">

        <button class="btn btn-success px-4">
            Lưu sản phẩm
        </button>

    </div>

</form>

{{-- ================= TEMPLATE ================= --}}
<div id="ingredientTemplate" style="display:none;">

    <div class="ingredient-item border rounded p-3 mb-3 bg-light">

        <div class="row align-items-end">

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
            <div class="col-md-2 mb-2">

                <button type="button" class="btn btn-danger w-100" onclick="removeIngredientRow(this)">

                    Xóa

                </button>

            </div>

        </div>

    </div>

</div>

<script>
    // ================= THÊM NGUYÊN LIỆU =================
    function addIngredientRow() {
        let template =
            document.getElementById('ingredientTemplate')
            .innerHTML;

        document.getElementById('ingredientWrapper')
            .insertAdjacentHTML(
                'beforeend',
                template
            );
    }

    // ================= XÓA =================
    function removeIngredientRow(button) {
        button.closest('.ingredient-item')
            .remove();
    }

    // tự tạo 1 dòng mặc định
    addIngredientRow();
</script>

@endsection