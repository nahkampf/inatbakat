@extends('admin.layout')
@push('head')<script type="module" src="/vendor/altcha.min.js"></script>@endpush
@section('content')
<h1>Log in</h1>
<form method="post" action="{{ route('login') }}" class="feed stack">
    @csrf
    <label>Email <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required></label>
    <label>Password <input type="password" name="password" autocomplete="current-password" required></label>
    <label class="check"><input type="checkbox" name="remember" value="1"> Remember me</label>
    <altcha-widget challenge="/altcha"></altcha-widget>
    <button>Log in</button>
</form>
@endsection
