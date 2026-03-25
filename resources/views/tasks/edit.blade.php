@extends('layouts.app')

@section('content')
    <section class="panel narrow">
        <div class="panel-head">
            <div>
                <h2>Edit Task</h2>
                <p class="muted">Project: {{ $project->title }}</p>
            </div>
            <a class="button secondary" href="{{ route('projects.show', $project) }}">Back</a>
        </div>

        <form method="post" action="{{ route('projects.tasks.update', [$project, $task]) }}">
            @csrf
            @method('PUT')
            @include('tasks._form')
        </form>
    </section>
@endsection
