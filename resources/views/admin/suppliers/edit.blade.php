@extends('layouts.master')

@section('title', 'Sửa nhà cung cấp')

@section('content')

<div class="card-cafe">
    <div class="card-body-cafe">

        <form method="POST" action="{{ route('admin.suppliers.update', $supplier->id) }}">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Tên công ty</label>

                <input type="text" name="name" value="{{ $supplier->name }}" class="form-control-cafe">
            </div>

            <div class="mb-3">
                <label>SĐT</label>

                <input type="text" name="phone" value="{{ $supplier->phone }}" class="form-control-cafe">
            </div>

            <div class="mb-3">
                <label>Email</label>

                <input type="email" name="email" value="{{ $supplier->email }}" class="form-control-cafe">
            </div>

            <div class="mb-3">
                <label>Địa chỉ</label>

                <textarea name="address" class="form-control-cafe">{{ $supplier->address }}</textarea>
            </div>

            <button class="btn-espresso">
                Cập nhật
            </button>

        </form>

    </div>
</div>

@endsection