@extends('layouts.master')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h3>Quản lý nguyên liệu</h3>

    <a href="{{ route('admin.ingredients.create') }}" class="btn btn-success">

        + Thêm nguyên liệu

    </a>

</div>

<div class="card">

    <div class="card-body">

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th width="70">ID</th>

                    <th width="100">Ảnh</th>

                    <th>Tên</th>

                    <th>Nhà cung cấp</th>

                    <th>Tồn kho</th>

                    <th>Đơn vị</th>

                    <th width="150">Thao tác</th>

                </tr>

            </thead>

            <tbody>

                @forelse($ingredients as $ingredient)

                <tr>

                    {{-- ID --}}
                    <td>

                        {{ $ingredient->id }}

                    </td>

                    {{-- ẢNH --}}
                    <td>

                        @if($ingredient->image)

                        <img src="{{ asset('storage/' . $ingredient->image) }}" width="70" height="70" style="
                                object-fit: cover;
                                border-radius: 10px;
                                border:1px solid #ddd;
                            ">

                        @else

                        <div style="
                            width:70px;
                            height:70px;
                            background:#f1f1f1;
                            border-radius:10px;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            font-size:30px;
                        ">
                            📦
                        </div>

                        @endif

                    </td>

                    {{-- TÊN --}}
                    <td>

                        <strong>
                            {{ $ingredient->name }}
                        </strong>

                    </td>

                    {{-- NHÀ CUNG CẤP --}}
                    <td>

                        {{ $ingredient->supplier->name ?? '---' }}

                    </td>

                    {{-- TỒN KHO --}}
                    <td>

                        <strong>
                            {{ $ingredient->stock }}
                        </strong>

                    </td>

                    {{-- ĐƠN VỊ --}}
                    <td>

                        {{ $ingredient->unit }}

                    </td>

                    {{-- THAO TÁC --}}
                    <td>

                        <a href="{{ route('admin.ingredients.edit', $ingredient->id) }}" class="btn btn-primary btn-sm">

                            Sửa

                        </a>

                        <form action="{{ route('admin.ingredients.destroy', $ingredient->id) }}" method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm" onclick="return confirm('Xóa nguyên liệu?')">

                                Xóa

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7" class="text-center">

                        Chưa có nguyên liệu

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection