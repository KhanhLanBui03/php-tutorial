@extends('products.layout')

@section('title', 'Chi tiết Sản phẩm')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex mb-3" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-2 text-sm text-slate-500">
                    <li>
                        <a href="{{ route('products.index') }}" class="hover:text-slate-700 transition-colors">Sản phẩm</a>
                    </li>
                    <li>
                        <span class="mx-1.5"><i class="fa-solid fa-chevron-right text-[10px]"></i></span>
                    </li>
                    <li class="text-slate-800 font-semibold" aria-current="page">{{ $product->sku }}</li>
                </ol>
            </nav>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Chi Tiết Sản Phẩm</h2>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('products.edit', $product) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 hover:text-slate-900 transition-all">
                <i class="fa-solid fa-pen-to-square"></i> Chỉnh sửa
            </a>
            <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" 
                onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md hover:bg-rose-500 transition-all duration-200">
                    <i class="fa-solid fa-trash"></i> Xóa bỏ
                </button>
            </form>
        </div>
    </div>

    <!-- Product Card Details -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <!-- Card Header Info -->
        <div class="bg-gradient-to-r from-slate-900 to-slate-800 p-6 sm:p-8 text-white">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="space-y-1">
                    <span class="inline-flex items-center rounded-md bg-indigo-500/20 px-2.5 py-1 text-xs font-semibold text-indigo-300 ring-1 ring-inset ring-indigo-400/30">
                        {{ $product->sku }}
                    </span>
                    <h3 class="text-xl font-bold sm:text-2xl">{{ $product->name }}</h3>
                </div>
                <div class="text-left sm:text-right">
                    <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Giá bán đề xuất</p>
                    <p class="text-2xl font-black text-indigo-400 mt-1">{{ number_format($product->price, 0, ',', '.') }} đ</p>
                </div>
            </div>
        </div>

        <!-- Detail Grid -->
        <div class="p-6 sm:p-8">
            <dl class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-2">
                <!-- SKU -->
                <div class="border-b border-slate-100 pb-4">
                    <dt class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Mã định danh (SKU)</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $product->sku }}</dd>
                </div>

                <!-- Stock status -->
                <div class="border-b border-slate-100 pb-4">
                    <dt class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Trạng thái kho</dt>
                    <dd class="mt-1.5">
                        @if($product->stock > 10)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-55 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                {{ $product->stock }} sản phẩm (Còn hàng)
                            </span>
                        @elseif($product->stock > 0)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/10">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                {{ $product->stock }} sản phẩm (Sắp hết hàng)
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/10">
                                <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                Hết hàng trong kho
                            </span>
                        @endif
                    </dd>
                </div>

                <!-- Date created -->
                <div class="border-b border-slate-100 pb-4">
                    <dt class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Ngày tạo</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $product->created_at->format('H:i d/m/Y') }}</dd>
                </div>

                <!-- Date updated -->
                <div class="border-b border-slate-100 pb-4">
                    <dt class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Cập nhật lần cuối</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-900">{{ $product->updated_at->format('H:i d/m/Y') }}</dd>
                </div>

                <!-- Description -->
                <div class="col-span-1 sm:col-span-2 pt-2">
                    <dt class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Mô tả sản phẩm</dt>
                    <dd class="mt-2 text-sm text-slate-700 leading-relaxed bg-slate-50 rounded-xl p-4 border border-slate-100">
                        {!! nl2br(e($product->description)) ?: '<span class="text-slate-400 italic">Không có mô tả cho sản phẩm này.</span>' !!}
                    </dd>
                </div>
            </dl>
        </div>

        <!-- Card Footer -->
        <div class="border-t border-slate-100 bg-slate-55/70 bg-slate-50/50 px-6 py-4 flex justify-between">
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 hover:text-indigo-500 transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách
            </a>
        </div>
    </div>
</div>
@endsection
