@extends('layouts.app')

@section('content')
    <section class="panel narrow">
        <div class="panel-head">
            <h2>Add Project</h2>
            <a class="button secondary" href="{{ route('projects.index') }}">Back</a>
        </div>

        <form method="post" action="{{ route('projects.store') }}">
            @csrf
            @include('projects._form')
        </form>
    </section>
@endsection
