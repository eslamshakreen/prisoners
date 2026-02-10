@extends('layouts.app')

@section('title', 'تعديل بيانات السجين')

@section('content')
    <h1>Edit Prisoner</h1>

    @if ($errors->any())
        <div style="color:red">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/prisoners/{{ $prisoner->id }}">
        @csrf
        @method('PUT')

        <input name="first_name" value="{{ old('first_name', $prisoner->first_name) }}"><br>
        <input name="last_name" value="{{ old('last_name', $prisoner->last_name) }}"><br>
        <input name="national_id" value="{{ old('national_id', $prisoner->national_id) }}"><br>
        <input name="prisoner_number" value="{{ old('prisoner_number', $prisoner->prisoner_number) }}"><br>
        <input name="prisoner_card_id" value="{{ old('prisoner_card_id', $prisoner->prisoner_card_id) }}"><br>
        <input name="phone_number" value="{{ old('phone_number', $prisoner->phone_number) }}"><br>
        <input name="date_of_birth" value="{{ old('date_of_birth', $prisoner->date_of_birth) }}"><br>
        <label>
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $prisoner->is_active) }}>
            Active
        </label>
        <br>
        <input name="entry_date" value="{{ old('entry_date', $prisoner->entry_date) }}"><br>


        <button>Update</button>
    </form>

    <a href="/prisoners">Back</a>
@endsection