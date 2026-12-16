@extends('layouts.app')

@section('content')
<div style="padding: 2rem 1rem; max-width: 760px; margin: 0 auto;">
    <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <div style="padding: 1rem; background: #f8f9fa; border-bottom: 1px solid #dee2e6; display: flex; justify-content: space-between; align-items: center;">
            <strong>{{ $type === 'roles' ? 'Role' : 'Permission' }} Information</strong>
            <a href="{{ route('beheer.access.index', $type) }}" style="padding: 0.4rem 0.7rem; background: #007bff; color: white; border-radius: 4px; text-decoration: none;">&larr; Back</a>
        </div>
        <div style="padding: 1.5rem;">
            <div style="padding: 0.75rem 0; border-bottom: 1px solid #dee2e6;"><strong>Name:</strong> {{ $item->name }}</div>
            <div style="padding: 0.75rem 0;"><strong>Guard:</strong> {{ $item->guard_name }}</div>
        </div>
    </div>
</div>
@endsection
