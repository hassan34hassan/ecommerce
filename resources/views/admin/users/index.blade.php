@extends('layouts.app')
@section('title','Users — VAULT Admin')
@section('page-title','Users')

@section('content')
<div class="tbl-wrap">
    <table class="tbl">
        <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Roles</th><th>Status</th><th>Joined</th><th></th></tr></thead>
        <tbody>
        @foreach($users as $user)
        <tr>
            <td class="text-muted">{{ $user->id }}</td>
            <td><strong>{{ $user->name }}</strong></td>
            <td class="text-muted">{{ $user->email }}</td>
            <td>
                @foreach($user->roles as $role)
                    <span class="badge {{ $role->name==='admin' ? 'badge-orange' : 'badge-gray' }}">{{ $role->name }}</span>
                @endforeach
            </td>
            <td>
                @if($user->is_suspended)<span class="badge badge-red">Suspended</span>
                @else<span class="badge badge-green">Active</span>@endif
            </td>
            <td class="text-muted">{{ $user->created_at->format('M d, Y') }}</td>
            <td><a href="{{ route('admin.users.edit',$user) }}" class="btn-outline btn-sm">Edit</a></td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="pager">
    <a class="{{ $users->onFirstPage()?'disabled':'' }}" href="{{ $users->previousPageUrl() }}">←</a>
    @for($p=1;$p<=$users->lastPage();$p++)
        <{{ $users->currentPage()==$p?'span class="active"':'a href="'.$users->url($p).'"' }}>{{ $p }}</{{ $users->currentPage()==$p?'span':'a' }}>
    @endfor
    <a class="{{ !$users->hasMorePages()?'disabled':'' }}" href="{{ $users->nextPageUrl() }}">→</a>
</div>
@endsection
