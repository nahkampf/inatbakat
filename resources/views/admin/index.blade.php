@extends('admin.layout')
@section('content')
<h1>{{ ucfirst($type) }}</h1>
@unless ($def['fixed'])<p><a class="button" href="{{ route('admin.create', $type) }}">+ New</a></p>@endunless
<table>
@forelse ($rows as $row)
    <tr>
        <td><a href="{{ route('admin.edit', [$type, $row->id]) }}">{{ \Illuminate\Support\Str::limit($row->{$def['title']}, 70) }}</a></td>
        @if ($type === 'news')
            <td>{{ $row->published_at->isFuture() ? 'Scheduled' : 'Published' }} {{ $row->published_at->format('j M Y H:i') }}</td>
        @endif
        @if ($type === 'products')
            <td>{{ \App\Models\Product::CATEGORIES[$row->category] }}{{ $row->position ? ', position '.$row->position : '' }}</td>
        @endif
        @unless ($def['fixed'])
            <td><form method="post" action="{{ route('admin.destroy', [$type, $row->id]) }}" onsubmit="return confirm('Delete this?')">@csrf @method('DELETE')<button>Delete</button></form></td>
        @endunless
    </tr>
@empty
    <tr><td>Nothing yet.</td></tr>
@endforelse
</table>
@endsection
