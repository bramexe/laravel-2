@extends('layouts.app')

@section('content')
<div style="min-height: 100vh; display: flex; align-items: center; padding: 2rem 1rem;">
    <div style="width: 100%; max-width: 450px; margin: 0 auto;">
        @session('success')
            <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem;">{{ $value }}</div>
        @endsession
        <div style="background: white; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 2.5rem;">
            <h2 style="text-align: center; margin: 0 0 2rem 0; font-weight: 700; color: #333; font-size: 1.75rem;">Edit {{ $type === 'roles' ? 'Role' : 'Permission' }}</h2>

            <form action="{{ route('beheer.access.update', [$type, $item->id]) }}" method="post">
                @csrf
                @method('PUT')
                <div style="margin-bottom: 1.5rem;">
                    <label for="name" style="display: block; font-weight: 600; color: #333; margin-bottom: 0.5rem;">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $item->name) }}" style="width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; box-sizing: border-box;" required>
                    @error('name')<div style="color: #dc3545; margin-top: 0.5rem; font-size: 0.85rem;">{{ $message }}</div>@enderror
                </div>
                <div style="display: grid; gap: 0.75rem;">
                    <button type="submit" style="padding: 0.75rem; background: #007bff; color: white; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer;">Update {{ $type === 'roles' ? 'Role' : 'Permission' }}</button>
                    <a href="{{ route('beheer.access.index', $type) }}" style="padding: 0.75rem; background: #f8f9fa; color: #333; text-decoration: none; text-align: center; border-radius: 6px; font-size: 1rem; font-weight: 600; border: 1px solid #ddd;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
