@extends('layouts.app')

@section('content')
<div style="padding: 2rem 1rem;">
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <h1 style="margin: 0; font-weight: 700; color: #333;">{{ $type === 'roles' ? 'Roles' : 'Permissions' }}</h1>
        <a href="{{ route($type === 'roles' ? 'beheer.access.roles.create' : 'beheer.access.permissions.create') }}" style="padding: 0.6rem 1.2rem; background: #28a745; color: white; text-decoration: none; border-radius: 6px; font-weight: 600;"><i class="bi bi-plus-circle"></i> Add {{ $type === 'roles' ? 'Role' : 'Permission' }}</a>
    </div>

    @session('success')
        <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 6px; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
            <span><i class="bi bi-check-circle"></i> {{ $value }}</span>
            <button type="button" style="background: none; border: none; color: #155724; font-size: 1.5rem; cursor: pointer;" onclick="this.parentElement.style.display='none';">&times;</button>
        </div>
    @endsession

    @forelse ($items as $item)
        @if ($loop->first)
        <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem;">
                <thead>
                    <tr style="background: #f8f9fa; border-bottom: 1px solid #dee2e6;">
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: #333;">#</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: #333;">Name</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; color: #333;">Guard</th>
                        <th style="padding: 1rem; text-align: center; font-weight: 600; color: #333;">Actions</th>
                    </tr>
                </thead>
                <tbody>
        @endif
                    <tr style="border-bottom: 1px solid #dee2e6;">
                        <td style="padding: 1rem; color: #6c757d;">{{ $items->firstItem() + $loop->index }}</td>
                        <td style="padding: 1rem; color: #333; font-weight: 500;">{{ $item->name }}</td>
                        <td style="padding: 1rem; color: #333;">{{ $item->guard_name }}</td>
                        <td style="padding: 1rem; text-align: center;">
                            <a href="{{ route('beheer.access.show', [$type, $item->id]) }}" style="display: inline-block; padding: 0.4rem 0.7rem; background: #e7f3ff; color: #0056b3; text-decoration: none; border-radius: 4px; margin: 0 0.25rem; font-size: 0.9rem;" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('beheer.access.edit', [$type, $item->id]) }}" style="display: inline-block; padding: 0.4rem 0.7rem; background: #e7f1ff; color: #0056b3; text-decoration: none; border-radius: 4px; margin: 0 0.25rem; font-size: 0.9rem;" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('beheer.access.destroy', [$type, $item->id]) }}" method="post" style="display: inline;">@csrf @method('DELETE')
                                <button type="submit" style="padding: 0.4rem 0.7rem; background: #ffe7e7; color: #dc3545; border: none; border-radius: 4px; margin: 0 0.25rem; font-size: 0.9rem; cursor: pointer;" title="Delete" onclick="return confirm('Delete this {{ $type === 'roles' ? 'role' : 'permission' }}?');"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
        @if ($loop->last)
                </tbody>
            </table>
        </div>
        @endif
    @empty
        <div style="background: white; border-radius: 8px; padding: 3rem; text-align: center;">
            <i class="bi bi-inbox" style="font-size: 3rem; color: #dee2e6; display: block; margin-bottom: 1rem;"></i>
            <p style="color: #6c757d; margin: 0;">No {{ $type }} yet</p>
            <a href="{{ route($type === 'roles' ? 'beheer.access.roles.create' : 'beheer.access.permissions.create') }}" style="color: #007bff; text-decoration: none; margin-top: 0.5rem; display: block;">Create one now</a>
        </div>
    @endforelse

    @if ($items->hasPages())
        <div style="display: flex; justify-content: center; margin-top: 2rem;">{{ $items->links() }}</div>
    @endif
</div>
@endsection
