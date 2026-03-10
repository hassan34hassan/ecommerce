@extends('layouts.app')
@section('title','Reviews — VAULT Admin')
@section('page-title','Reviews')

@section('content')
<div class="tbl-wrap">
    <table class="tbl">
        <thead><tr><th>Reviewer</th><th>Product</th><th>Rating</th><th>Comment</th><th>Date</th><th></th></tr></thead>
        <tbody>
        @forelse($reviews as $r)
        <tr>
            <td><strong>{{ $r->user->name }}</strong></td>
            <td class="text-muted">{{ $r->product->name ?? '—' }}</td>
            <td class="text-gold">@for($i=1;$i<=5;$i++){{ $i<=$r->rating?'★':'☆' }}@endfor</td>
            <td class="text-muted" style="max-width:220px;font-size:.82rem;">{{ \Illuminate\Support\Str::limit($r->comment,60,'…') ?? '—' }}</td>
            <td class="text-muted">{{ $r->created_at->format('M d, Y') }}</td>
            <td>
                <form action="{{ route('admin.reviews.destroy',$r) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn-danger btn-sm" type="submit" onclick="return confirm('Delete?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:2rem;color:#9a8a7a;">No reviews yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="pager">
    <a class="{{ $reviews->onFirstPage()?'disabled':'' }}" href="{{ $reviews->previousPageUrl() }}">←</a>
    @for($p=1;$p<=$reviews->lastPage();$p++)
        <{{ $reviews->currentPage()==$p?'span class="active"':'a href="'.$reviews->url($p).'"' }}>{{ $p }}</{{ $reviews->currentPage()==$p?'span':'a' }}>
    @endfor
    <a class="{{ !$reviews->hasMorePages()?'disabled':'' }}" href="{{ $reviews->nextPageUrl() }}">→</a>
</div>
@endsection
