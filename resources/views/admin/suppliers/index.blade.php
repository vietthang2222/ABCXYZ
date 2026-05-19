@extends('layouts.master')

@section('title', 'Nhà cung cấp')

@section('content')

<div style="display:flex;justify-content:space-between;margin-bottom:20px">
    <h3>Danh sách nhà cung cấp</h3>

    <a href="{{ route('admin.suppliers.create') }}"
        class="btn-espresso">
        Thêm nhà cung cấp
    </a>
</div>

<div class="card-cafe">
    <div class="card-body-cafe">

        <table class="table-cafe">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>SĐT</th>
                    <th>Email</th>
                    <th>Địa chỉ</th>
                    <th width="150">Thao tác</th>
                </tr>
            </thead>

            <tbody>

                @forelse($suppliers as $supplier)

                <tr>
                    <td>{{ $supplier->id }}</td>

                    <td>{{ $supplier->name }}</td>

                    <td>{{ $supplier->phone }}</td>

                    <td>{{ $supplier->email }}</td>

                    <td>{{ $supplier->address }}</td>

                    <td>
                        <div style="display:flex;gap:8px">

                            <a href="{{ route('admin.suppliers.edit', $supplier->id) }}"
                                class="btn-outline-cafe">
                                Sửa
                            </a>

                            <form method="POST"
                                action="{{ route('admin.suppliers.destroy', $supplier->id) }}">

                                @csrf
                                @method('DELETE')

                                <button class="btn-danger-cafe">
                                    Xóa
                                </button>

                            </form>

                        </div>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center">
                        Chưa có nhà cung cấp
                    </td>
                </tr>

                @endforelse

            </tbody>
        </table>

    </div>
</div>

@endsection