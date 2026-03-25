@extends('layouts.app')

@section('content')
    <section class="panel narrow">
        <div class="panel-head">
            <h2>Add User</h2>
            <a class="button secondary" href="{{ route('users.index') }}">Back</a>
        </div>

        <form method="post" action="{{ route('users.store') }}">
            @csrf
            @include('users._form')
        </form>
    </section>
@endsection
