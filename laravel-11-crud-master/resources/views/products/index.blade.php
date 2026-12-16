@extends('layouts.app')

@section('content')

<div style="padding: 2rem 1rem;">
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <h1 style="margin: 0; font-weight: 700; color: #333;">Products</h1>
        @role("admin")
        <a href="{{ route('products.create') }}" style="padding: 0.6rem 1.2rem; background: #28a745; color: white; text-decoration: none; border-radius: 6px; font-weight: 600;">
            <i class="bi bi-plus-circle"></i> Add Product
        </a>
        @endrole
    </div>

    @session('success')
        <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
            <span><i class="bi bi-check-circle"></i> {{ $value }}</span>
            <button type="button" style="background: none; border: none; color: #155724; font-size: 1.5rem; cursor: pointer;" onclick="this.parentElement.style.display='none';">×</button>
        </div>
    @endsession

    @forelse ($products as $product)
        @if($loop->first)
        <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem;">
                <thead>
                    <tr style="background: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: #333;">#</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: #333;">Code</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: #333;">Name</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: #333;">Quantity</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: #333;">Price</th>
                        @role("admin")
                            <th style="padding: 1rem; text-align: center; font-weight: 600; color: #333;">Actions</th>
                        @endrole
                    </tr>
                </thead>
                <tbody>
        @endif
                    <tr style="border-bottom: 1px solid #dee2e6;">
                        <td style="padding: 1rem; color: #6c757d;">{{ $loop->iteration }}</td>
                        <td style="padding: 1rem; color: #333;">{{ $product->code }}</td>
                        <td style="padding: 1rem; color: #333; font-weight: 500;">{{ $product->name }}</td>
                        <td style="padding: 1rem; color: #333;">{{ $product->quantity }}</td>
                        <td style="padding: 1rem; color: #28a745; font-weight: 600;">${{ number_format($product->price, 2) }}</td>
                        @role("admin")
                            <td style="padding: 1rem; text-align: center;">
                                <a href="{{ route('products.show', $product->id) }}" style="display: inline-block; padding: 0.4rem 0.7rem; background: #e7f3ff; color: #0056b3; text-decoration: none; border-radius: 4px; margin: 0 0.25rem; font-size: 0.9rem;" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('products.edit', $product->id) }}" style="display: inline-block; padding: 0.4rem 0.7rem; background: #e7f1ff; color: #0056b3; text-decoration: none; border-radius: 4px; margin: 0 0.25rem; font-size: 0.9rem;" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="post" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="padding: 0.4rem 0.7rem; background: #ffe7e7; color: #dc3545; border: none; border-radius: 4px; margin: 0 0.25rem; font-size: 0.9rem; cursor: pointer;" title="Delete" onclick="return confirm('Delete this product?');"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        @endrole
                    </tr>
        @if($loop->last)
                </tbody>
            </table>
        </div>
        @endif
    @empty
        <div style="background: white; border-radius: 8px; padding: 3rem; text-align: center;">
            <i class="bi bi-inbox" style="font-size: 3rem; color: #dee2e6; display: block; margin-bottom: 1rem;"></i>
            <p style="color: #6c757d; margin: 0;">No products yet</p>
            @role("admin")
            <a href="{{ route('products.create') }}" style="color: #007bff; text-decoration: none; margin-top: 0.5rem; display: block;">Create one now</a>
            @endrole
        </div>
    @endforelse

    @if($products->hasPages())
    <div style="display: flex; justify-content: center; margin-top: 2rem;">
        {{ $products->links() }}
    </div>
    @endif
</div>

@endsection
