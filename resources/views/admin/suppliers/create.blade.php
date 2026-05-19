@extends('layouts.master')

@section('title', 'Thêm nhà cung cấp')

@section('content')

<div class="card-cafe">
    <div class="card-body-cafe">

        <form method="POST"
            action="{{ route('admin.suppliers.store') }}">

            @csrf

            <div class="mb-3">
                <label>Tên công ty</label>

                <input type="text"
                    name="name"
                    class="form-control-cafe">
            </div>

            <div class="mb-3">
                <label>Số điện thoại</label>

                <input type="text"
                    name="phone"
                    class="form-control-cafe">
            </div>

            <div class="mb-3">
                <label>Email</label>

                <input type="email"
                    name="email"
                    class="form-control-cafe">
            </div>

            <div class="mb-3">
                <label>Địa chỉ</label>

                <textarea name="address"
                    class="form-control-cafe"></textarea>
            </div>

            <button class="btn-espresso">
                Lưu
            </button>

        </form>

    </div>
</div>

@endsection