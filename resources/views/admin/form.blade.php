@extends('admin.layout')
@section('content')
<h1>{{ $row->exists ? 'Edit' : 'New' }}: {{ $type }}</h1>
<form method="post" enctype="multipart/form-data" class="feed stack"
    action="{{ $row->exists ? route('admin.update', [$type, $row->id]) : route('admin.store', $type) }}">
    @csrf
    @if ($row->exists) @method('PUT') @endif
    @foreach ($def['fields'] as $name => $field)
        @php([$label, $input] = $field)
        @php($format = $input === 'datetime-local' ? 'Y-m-d\TH:i' : 'Y-m-d')
        @php($current = $row->$name ?? ($input === 'datetime-local' || ($input === 'date' && $name !== 'released_on') ? now() : ''))
        @php($value = old($name, $current instanceof \DateTimeInterface ? $current->format($format) : $current))
        <label @class(['check' => $input === 'checkbox'])><span>{!! str_replace('(Markdown)',
            '(<a href="https://www.markdownguide.org/cheat-sheet/" target="_blank" rel="noopener" title="Markdown cheat sheet (opens in a new tab)">Markdown ⓘ</a>)',
            e($label)) !!}</span>
        @if ($input === 'textarea')
            <textarea name="{{ $name }}" rows="10">{{ $value }}</textarea>
        @elseif ($input === 'select')
            <select name="{{ $name }}">
                <option value="">–</option>
                @foreach ($field[3]() as $key => $text)<option value="{{ $key }}" @selected((string) $value === (string) $key)>{{ $text }}</option>@endforeach
            </select>
        @elseif ($input === 'image')
            @if ($row->$name)<img class="thumb" {!! \App\Support\Image::attrs($row->$name) !!} alt="Current image">@endif
            <input type="file" name="{{ $name }}" accept="image/*">
        @elseif ($input === 'checkbox')
            <input type="checkbox" name="{{ $name }}" value="1" @checked($value)>
        @elseif ($input === 'bandcamp')
            <textarea name="{{ $name }}" rows="3">{{ $value }}</textarea>
        @else
            <input type="{{ $input }}" name="{{ $name }}" value="{{ $value }}">
        @endif
        </label>
    @endforeach
    <button>Save</button>
</form>
@if ($type === 'artists' && $row->exists)
    <section class="feed">
        <h2>Releases</h2>
        <table>
        @forelse ($row->releases as $release)
            <tr>
                <td><a href="{{ route('admin.edit', ['releases', $release->id]) }}">{{ $release->title }}</a></td>
                <td>{{ $release->released_on->format('j M Y') }}</td>
                <td>{{ $release->bandcamp ? 'Has player' : 'No player' }}</td>
            </tr>
        @empty
            <tr><td>No releases yet.</td></tr>
        @endforelse
        </table>
        <p><a class="button" href="{{ route('admin.create', ['type' => 'releases', 'artist_id' => $row->id]) }}">+ Add release</a></p>
    </section>
@endif
@endsection
