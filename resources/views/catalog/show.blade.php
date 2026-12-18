@extends('layouts.app')

@section('content')

<h1>{{ $recipe['title'] }}</h1>

<p>ID: {{ $recipe['id'] }}</p>
<p>Код: {{ $recipe['code'] }}</p>
<p>Кухня: {{ $recipe['cuisine'] }}</p>
<p>Время приготовления: {{ $recipe['cook_time_min'] }} мин.</p>
<p>Количество порций: {{ $recipe['portions'] }}</p>
<p>Сложность: {{ $recipe['difficulty'] }}</p>

<p>
    Вегетарианское:
    {{ $recipe['is_vegetarian'] ? 'Да' : 'Нет' }}
</p>

<a href="{{ route('catalog.index') }}">
    Вернуться в каталог
</a>

@endsection