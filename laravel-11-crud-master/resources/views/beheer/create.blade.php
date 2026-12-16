@extends('layouts.app')

@section('content')
<div style="min-height: 100vh; display: flex; align-items: center; padding: 2rem 1rem;">
    <div style="width: 100%; max-width: 450px; margin: 0 auto;">
        <div style="background: white; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 2.5rem;">
            <h2 style="text-align: center; margin: 0 0 2rem 0; font-weight: 700; color: #333; font-size: 1.75rem;">
                {{ $type === 'role-permissions' ? 'Permission aan rol koppelen' : 'Rol aan user koppelen' }}
            </h2>

            <form action="{{ route('beheer.store', $type) }}" method="post">
                @csrf
                @if ($type === 'role-permissions')
                    <div style="margin-bottom: 1.5rem;">
                        <label for="role_id" style="display: block; font-weight: 600; color: #333; margin-bottom: 0.5rem;">Rol</label>
                        <select id="role_id" name="role_id" required style="width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; box-sizing: border-box;">
                            @foreach ($roles as $role)<option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->name }}</option>@endforeach
                        </select>
                        @error('role_id')<div style="color: #dc3545; margin-top: 0.5rem; font-size: 0.85rem;">{{ $message }}</div>@enderror
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label for="permission_id" style="display: block; font-weight: 600; color: #333; margin-bottom: 0.5rem;">Permission</label>
                        <select id="permission_id" name="permission_id" required style="width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; box-sizing: border-box;">
                            @foreach ($permissions as $permission)<option value="{{ $permission->id }}" @selected(old('permission_id') == $permission->id)>{{ $permission->name }}</option>@endforeach
                        </select>
                        @error('permission_id')<div style="color: #dc3545; margin-top: 0.5rem; font-size: 0.85rem;">{{ $message }}</div>@enderror
                    </div>
                @else
                    <div style="margin-bottom: 1.5rem;">
                        <label for="user_id" style="display: block; font-weight: 600; color: #333; margin-bottom: 0.5rem;">User</label>
                        <select id="user_id" name="user_id" required style="width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; box-sizing: border-box;">
                            @foreach ($users as $user)<option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }}</option>@endforeach
                        </select>
                        @error('user_id')<div style="color: #dc3545; margin-top: 0.5rem; font-size: 0.85rem;">{{ $message }}</div>@enderror
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label for="role_id" style="display: block; font-weight: 600; color: #333; margin-bottom: 0.5rem;">Rol</label>
                        <select id="role_id" name="role_id" required style="width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; box-sizing: border-box;">
                            @foreach ($roles as $role)<option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->name }}</option>@endforeach
                        </select>
                        @error('role_id')<div style="color: #dc3545; margin-top: 0.5rem; font-size: 0.85rem;">{{ $message }}</div>@enderror
                    </div>
                @endif

                <div style="display: grid; gap: 0.75rem;">
                    <button type="submit" style="padding: 0.75rem; background: #28a745; color: white; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer;">Voeg toe</button>
                    <a href="{{ route($type === 'role-permissions' ? 'beheer.role-permissions' : 'beheer.user-roles') }}" style="padding: 0.75rem; background: #f8f9fa; color: #333; text-decoration: none; text-align: center; border-radius: 6px; font-size: 1rem; font-weight: 600; border: 1px solid #ddd;">Annuleren</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
