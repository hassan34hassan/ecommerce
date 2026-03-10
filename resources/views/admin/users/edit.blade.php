@extends('layouts.app')
@section('title','Edit User — VAULT Admin')
@section('page-title','Edit User')

@section('content')
<a href="{{ route('admin.users') }}" class="btn-outline btn-sm" style="display:inline-block;margin-bottom:1.5rem;">← Back</a>
<div style="max-width:440px;">
<div class="card">
    <div style="margin-bottom:1.2rem;padding-bottom:1rem;border-bottom:1px solid #ddd6cc;">
        <strong>{{ $user->name }}</strong><br>
        <span class="text-muted" style="font-size:.84rem;">{{ $user->email }}</span>
    </div>
    <form action="{{ route('admin.users.update',$user) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label class="lbl">Roles</label>
            @foreach($roles as $role)
            <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.4rem;">
                <input type="checkbox" name="roles[]" value="{{ $role->id }}" id="r{{ $role->id }}"
                       {{ $user->roles->contains($role->id)?'checked':'' }}>
                <label for="r{{ $role->id }}" style="font-size:.88rem;">{{ ucfirst($role->name) }}</label>
            </div>
            @endforeach
        </div>
        @if($user->id !== session('user_id'))
        <div class="form-group">
            <div style="display:flex;align-items:center;gap:.5rem;">
                <input type="checkbox" name="is_suspended" value="1" id="susp" {{ $user->is_suspended?'checked':'' }}>
                <label for="susp" style="font-size:.88rem;color:#c8441a;">Suspend account</label>
            </div>
        </div>
        @endif
        <div class="gap-sm mt-2">
            <button class="btn-main" type="submit">Save</button>
            <a href="{{ route('admin.users') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
</div>
</div>
@endsection
