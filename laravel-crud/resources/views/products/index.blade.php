@extends('products.layout')

@section('title', 'Danh sách Sản phẩm')

@section('content')
<div class="space-y-6">
    <!-- Page Header & Action -->
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Danh Sách Sản Phẩm</h2>
            <p class="mt-1.5 text-sm text-slate-500">Quản lý kho hàng sản phẩm, bao gồm thêm mới, sửa, xóa, tìm kiếm và phân trang.</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0">
            <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-indigo-100 hover:bg-indigo-500 transition-all duration-200 hover:translate-y-[-1px] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                <i class="fa-solid fa-plus text-xs"></i> Thêm sản phẩm mới
            </a>
        </div>
    </div>

    <!-- Search Box and Stats -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-2xl bg-white p-5 border border-slate-200/80 shadow-sm">
        <form action="{{ route('products.index') }}" method="GET" class="w-full sm:max-w-md">
            <div class="relative flex items-center">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" name="search" value="{{ $search }}" placeholder="Tìm kiếm theo Tên, SKU hoặc Mô tả..." 
                    class="block w-full rounded-xl border border-slate-300 py-2.5 pl-10 pr-24 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-shadow">
                <div class="absolute inset-y-1.5 right-1.5 flex gap-1">
                    @if($search)
                        <a href="{{ route('products.index') }}" class="flex items-center justify-center rounded-lg px-2 text-slate-400 hover:text-slate-600 text-xs font-semibold transition-colors">
                            Xóa
                        </a>
                    @endif
                    <button type="submit" class="rounded-lg bg-slate-900 px-4 text-xs font-semibold text-white shadow hover:bg-slate-800 transition-colors">
                        Tìm kiếm
                    </button>
                </div>
            </div>
        </form>
        
        <div class="text-sm font-medium text-slate-500">
            @if($search)
                Tìm thấy <span class="text-slate-900 font-semibold">{{ $products->total() }}</span> kết quả cho "{{ $search }}"
            @else
                Tổng số sản phẩm: <span class="text-slate-900 font-semibold">{{ $products->total() }}</span>
            @endif
        </div>
    </div>

    <!-- Products Table -->
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-55/70 bg-slate-50/50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold tracking-wider text-slate-500 uppercase">Sản phẩm</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold tracking-wider text-slate-500 uppercase">Mã SKU</th>
                        <th scope="col" class="px-6 py-4 class text-left text-xs font-semibold tracking-wider text-slate-500 uppercase">Giá bán</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold tracking-wider text-slate-500 uppercase">Tồn kho</th>
                        <th scope="col" class="relative px-6 py-4 text-right text-xs font-semibold tracking-wider text-slate-500 uppercase">Hành động</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($products as $product)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500 group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-colors">
                                        <i class="fa-solid fa-box text-lg"></i>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">{{ $product->name }}</div>
                                        <div class="text-xs text-slate-400 max-w-[200px] truncate">{{ $product->description ?: 'Không có mô tả' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-1 text-xs font-medium text-slate-700 ring-1 ring-inset ring-slate-600/10">
                                    {{ $product->sku }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 font-medium text-slate-900">
                                {{ number_format($product->price, 0, ',', '.') }} đ
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @if($product->stock > 10)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        {{ $product->stock }} (Còn hàng)
                                    </span>
                                @elseif($product->stock > 0)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/10">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        {{ $product->stock }} (Sắp hết)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700 ring-1 ring-inset ring-rose-600/10">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                        Hết hàng
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('products.show', $product) }}" class="text-slate-400 hover:text-slate-600 transition-colors" title="Xem chi tiết">
                                        <i class="fa-solid fa-eye text-base"></i>
                                    </a>
                                    <a href="{{ route('products.edit', $product) }}" class="text-indigo-400 hover:text-indigo-600 transition-colors" title="Sửa">
                                        <i class="fa-solid fa-pen-to-square text-base"></i>
                                    </a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" 
                                        onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-400 hover:text-rose-600 transition-colors" title="Xóa">
                                            <i class="fa-solid fa-trash text-base"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <i class="fa-solid fa-ban text-xl"></i>
                                    </div>
                                    <h3 class="mt-4 text-sm font-semibold text-slate-900">Không tìm thấy sản phẩm nào</h3>
                                    <p class="mt-1 text-xs text-slate-500">Hãy thử nhập từ khóa tìm kiếm khác hoặc tạo một sản phẩm mới.</p>
                                    <div class="mt-6">
                                        <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-md hover:bg-indigo-500 transition-colors">
                                            <i class="fa-solid fa-plus text-xs"></i> Tạo sản phẩm mới
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Links -->
        @if($products->hasPages())
            <div class="border-t border-slate-100 bg-slate-50/50 px-6 py-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
