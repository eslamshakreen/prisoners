@extends('layouts.app')

@section('title', 'قائمة السجناء')


@section('content')

    <h1>Prisoners</h1>


    @if ($success)
        <div style="color:green">
            {{ $success }}
        </div>
    @endif

    <form action="/prisoners" method="post">
        @csrf
        <input type="text" name="search" placeholder="البحث باسم السجين">
        <button type="submit">Search</button>
    </form>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($prisoners as $prisoner)
                <tr>
                    <td>{{ $prisoner->first_name }}</td>
                    <td>{{ $prisoner->last_name }}</td>
                    <td>
                        <form action="/prisoners/{{ $prisoner->id }}" method="post" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button style="display:inline-block;">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

@endsection