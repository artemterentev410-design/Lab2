@extends('layouts.app')
@section('title', 'Изменить автомобиль')
@section('heading', 'Редактировать автомобиль')
@section('content')
<section class="panel form-panel"><form method="POST" action="{{ route('cars.update', $car) }}">@csrf @method('PUT')
<label>Название автомобиля<input name="name" value="{{ old('name', $car->name) }}" required></label>
<label>Цена, ₽<input type="number" min="0" step="0.01" name="price" value="{{ old('price', $car->price) }}" required></label>
<div class="form-actions"><a class="button button-outline" href="{{ route('cars.index') }}">Отмена</a><button class="button">Сохранить изменения</button></div>
</form></section>
@endsection
