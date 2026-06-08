@extends('products.layout')

@section('title', 'Sửa đổi Sản phẩm')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <!-- Breadcrumb & Header -->
    <div>
        <nav class="flex mb-3" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 text-sm text-slate-500">
                <li>
                    <a href="{{ route('products.index') }}" class="hover:text-slate-700 transition-colors">Sản phẩm</a>
                </li>
                <li>
                    <span class="mx-1.5"><i class="fa-solid fa-chevron-right text-[10px]"></i></span>
                </li>
                <li>
                    <a href="{{ route('products.show', $product) }}" class="hover:text-slate-700 transition-colors">{{ $product->sku }}</a>
                </li>
                <li>
                    <span class="mx-1.5"><i class="fa-solid fa-chevron-right text-[10px]"></i></span>
                </li>
                <li class="text-slate-800 font-semibold" aria-current="page">Chỉnh sửa</li>
            </ol>
        </nav>
        <h2 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Chỉnh Sửa Sản Phẩm</h2>
        <p class="mt-1.5 text-sm text-slate-500">Chỉnh sửa các thông tin sản phẩm và lưu lại thay đổi.</p>
    </div>

    <!-- Form Container -->
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm p-6 sm:p-8">
        <form action="{{ route('products.update', $product) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Form Error Summary if any -->
            @if ($errors->any())
                <div class="rounded-xl border border-rose-100 bg-rose-50 p-4 text-rose-800 shadow-sm shadow-rose-50 mb-2">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg"></i>
                        <span class="font-bold text-sm">Có lỗi xảy ra khi cập nhật dữ liệu:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-1 text-rose-600 font-medium pl-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <!-- Name -->
                <div class="col-span-1 sm:col-span-2">
                    <label for="name" class="block text-sm font-semibold text-slate-700">Tên sản phẩm <span class="text-rose-500">*</span></label>
                    <div class="mt-1.5">
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" placeholder="Tên sản phẩm..." 
                            class="block w-full rounded-xl border @error('name') border-rose-300 focus:border-rose-500 focus:ring-rose-500 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 @enderror py-2.5 px-3.5 text-sm placeholder-slate-400 focus:outline-none focus:ring-1 transition-shadow shadow-sm">
                    </div>
                    @error('name')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- SKU -->
                <div>
                    <label for="sku" class="block text-sm font-semibold text-slate-700">Mã SKU sản phẩm <span class="text-rose-500">*</span></label>
                    <div class="mt-1.5">
                        <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}" placeholder="Mã SKU..." 
                            class="block w-full rounded-xl border @error('sku') border-rose-300 focus:border-rose-500 focus:ring-rose-500 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 @enderror py-2.5 px-3.5 text-sm placeholder-slate-400 focus:outline-none focus:ring-1 transition-shadow shadow-sm uppercase">
                    </div>
                    @error('sku')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-sm font-semibold text-slate-700">Giá bán (VNĐ) <span class="text-rose-500">*</span></label>
                    <div class="mt-1.5">
                        <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $product->price) }}" placeholder="Giá bán..." 
                            class="block w-full rounded-xl border @error('price') border-rose-300 focus:border-rose-500 focus:ring-rose-500 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 @enderror py-2.5 px-3.5 text-sm placeholder-slate-400 focus:outline-none focus:ring-1 transition-shadow shadow-sm">
                    </div>
                    @error('price')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Stock -->
                <div>
                    <label for="stock" class="block text-sm font-semibold text-slate-700">Số lượng tồn kho <span class="text-rose-500">*</span></label>
                    <div class="mt-1.5">
                        <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" placeholder="Số lượng..." 
                            class="block w-full rounded-xl border @error('stock') border-rose-300 focus:border-rose-500 focus:ring-rose-500 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 @enderror py-2.5 px-3.5 text-sm placeholder-slate-400 focus:outline-none focus:ring-1 transition-shadow shadow-sm">
                    </div>
                    @error('stock')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="col-span-1 sm:col-span-2">
                    <label for="description" class="block text-sm font-semibold text-slate-700">Mô tả sản phẩm</label>
                    <div class="mt-1.5">
                        <textarea name="description" id="description" rows="4" placeholder="Mô tả về sản phẩm..." 
                            class="block w-full rounded-xl border @error('description') border-rose-300 focus:border-rose-500 focus:ring-rose-500 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 @enderror py-2.5 px-3.5 text-sm placeholder-slate-400 focus:outline-none focus:ring-1 transition-shadow shadow-sm">{{ old('description', $product->description) }}</textarea>
                    </div>
                    @error('description')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <a href="{{ route('products.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 hover:text-slate-900 transition-colors">
                    Hủy bỏ
                </a>
                <button type="submit" class="flex items-center gap-1.5 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md hover:bg-indigo-500 transition-all duration-200 hover:translate-y-[-1px]">
                    <i class="fa-solid fa-floppy-disk"></i> Lưu thay đổi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
