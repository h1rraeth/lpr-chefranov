@extends('layouts.app')

@section('content')

<h1>{{ $title }}</h1>

<form method="GET" action="{{ route('catalog.index') }}"
      class="row g-2 mb-3">

    <div class="col-auto">
        <input type="text" name="q"
               value="{{ $search }}"
               placeholder="Название рецепта"
               class="form-control">
    </div>

    <div class="col-auto">
        <select name="sort" class="form-select">

            <option value="title" @selected($sort === 'title')>
                По названию
            </option>

            <option value="cook_time_min" @selected($sort === 'cook_time_min')>
                По времени приготовления
            </option>

            <option value="portions" @selected($sort === 'portions')>
                По количеству порций
            </option>

        </select>
    </div>

    <div class="col-auto">
        <button class="btn btn-secondary">Найти</button>
    </div>

</form>

<table class="table table-bordered">

    <tr>
        <th>№</th>
        <th>Название</th>
        <th>Кухня</th>
        <th>Время приготовления</th>
        <th>Порции</th>
        <th>Особенности</th>
    </tr>

    @forelse ($recipes as $recipe)

        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>
                <a href="{{ route('catalog.show', ['id' => $recipe['id']]) }}">
                    {{ $recipe['title'] }}
                </a>
            </td>

            <td>
                <a href="{{ route('catalog.cuisine', $recipe['cuisine']) }}">
                    {{ $recipe['cuisine'] }}
                </a>
            </td>

            <td>{{ $recipe['cook_time_min'] }} мин.</td>
            <td>{{ $recipe['portions'] }}</td>

            <td>
                @if ($recipe['is_vegetarian'])
                    <span class="badge bg-success">
                        Вегетарианское
                    </span>
                @endif
            </td>
        </tr>

    @empty

        <tr>
            <td colspan="6">Ничего не найдено</td>
        </tr>

    @endforelse

</table>

@endsection