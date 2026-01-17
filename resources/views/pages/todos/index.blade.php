@extends('layouts.app')
@section('content')

<h1>Todos List</h1>
<a href="{{ route('pages.todos.create') }}" class="btn btn-primary">Create Todo</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Title</th>
            <th scope="col">category</th>
            <th scope="col">Status</th>
            <th scope="col">Priority</th>
            <th scope="col">Due Date</th>
            <th scope="col">Completed At</th>
            <th scope="col">Is Starred</th>
            <th scope="col">check</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($todos as $todo)
        <tr>
            <th scope="row">{{ $todo->id }}</th>
            <td><a href="{{ route('pages.todos.show', $todo->id) }}">{{ $todo->title }}</a></td>
            <td>{{ $todo->category?->name ?? 'N/A' }}</td>
            <td>{{ $todo->status }}</td>
            <td>{{ $todo->priority }}</td>
            <td>{{ $todo->due_date }}</td>
            <td>{{ $todo->completed_at }}</td>
            <td>{{ $todo->is_starred ? 'Yes' : 'No' }}</td>
            <td>
                <form action="{{ route('pages.todos.check', $todo->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="checkbox" name="checked" value="1" {{ $todo->status == 'completed' ? 'checked' : '' }} onchange ="this.form.submit()">
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
    {{ $todos->appends(request()->query())->links('pagination::bootstrap-5')  }}
</table>
@endsection