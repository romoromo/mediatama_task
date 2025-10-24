@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Reports</h1>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (auth()->user()->role === 'manager' || auth()->user()->role === 'agent')
        <table class="table">
            <thead><tr><th>Title</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($reports as $report)
                    <tr>
                        <td>{{ $report->title }}</td>
                        <td>{{ $report->description }}</td>
                        <td>
                            @if (auth()->user()->role === 'manager')
                                <a href="{{ route('reports.edit', $report) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form method="POST" action="{{ route('reports.destroy', $report) }}" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>As admin, you can only create reports. <a href="{{ route('reports.create') }}">Create New</a></p>
    @endif

    @if (in_array(auth()->user()->role, ['admin', 'manager']))
        <a href="{{ route('reports.create') }}" class="btn btn-success">Create New Report</a>
    @endif
</div>
@endsection