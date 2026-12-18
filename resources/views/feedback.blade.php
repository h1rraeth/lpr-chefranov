@extends('layouts.app')

@section('content')

<h1>{{ $title }}</h1>

<form method="POST" action="{{ route('feedback.send') }}" class="col-md-6">

    @csrf

    <input type="text"
           name="name"
           placeholder="Ваше имя"
           class="form-control mb-2">

    <textarea name="message"
              placeholder="Сообщение"
              class="form-control mb-2"
              rows="3"></textarea>

    <button class="btn btn-primary">
        Отправить
    </button>

</form>

@endsection