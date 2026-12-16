@extends('layouts.app')

@section('content')

<div style="min-height: 100vh; display: flex; align-items: center; padding: 2rem 1rem;">
    <div style="width: 100%; max-width: 450px; margin: 0 auto;">
        <div style="background: white; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 2.5rem;">
            <h2 style="text-align: center; margin: 0 0 2rem 0; font-weight: 700; color: #333; font-size: 1.75rem;">Add Product</h2>

            <form action="{{ route('products.store') }}" method="post">
                @csrf

                <div style="margin-bottom: 1.5rem;">
                    <label for="code" style="display: block; font-weight: 600; color: #333; margin-bottom: 0.5rem;">Code</label>
                    <input type="text" id="code" name="code" value="{{ old('code') }}" 
                           style="width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; box-sizing: border-box;"
                           required>
                    @error('code')
                        <div style="color: #dc3545; margin-top: 0.5rem; font-size: 0.85rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label for="name" style="display: block; font-weight: 600; color: #333; margin-bottom: 0.5rem;">Product Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           style="width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; box-sizing: border-box;"
                           required>
                    @error('name')
                        <div style="color: #dc3545; margin-top: 0.5rem; font-size: 0.85rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <label for="quantity" style="display: block; font-weight: 600; color: #333; margin-bottom: 0.5rem;">Quantity</label>
                        <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}"
                               style="width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; box-sizing: border-box;"
                               required>
                        @error('quantity')
                            <div style="color: #dc3545; margin-top: 0.5rem; font-size: 0.85rem;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="price" style="display: block; font-weight: 600; color: #333; margin-bottom: 0.5rem;">Price</label>
                        <input type="number" step="0.01" id="price" name="price" value="{{ old('price') }}"
                               style="width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; box-sizing: border-box;"
                               required>
                        @error('price')
                            <div style="color: #dc3545; margin-top: 0.5rem; font-size: 0.85rem;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div style="margin-bottom: 2rem;">
                    <label for="description" style="display: block; font-weight: 600; color: #333; margin-bottom: 0.5rem;">Description</label>
                    <textarea id="description" name="description" rows="3"
                              style="width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; box-sizing: border-box; font-family: inherit;">{{ old('description') }}</textarea>
                    @error('description')
                        <div style="color: #dc3545; margin-top: 0.5rem; font-size: 0.85rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display: grid; gap: 0.75rem;">
                    <button type="submit" style="padding: 0.75rem; background: #28a745; color: white; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer;">
                        Create Product
                    </button>
                    <a href="{{ route('products.index') }}" style="padding: 0.75rem; background: #f8f9fa; color: #333; text-decoration: none; text-align: center; border-radius: 6px; font-size: 1rem; font-weight: 600; border: 1px solid #ddd;">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
    
@endsection