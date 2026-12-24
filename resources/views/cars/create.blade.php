@extends('layouts.app')
@section('title', 'Новый автомобиль')
@section('heading', 'Добавить автомобиль')
@section('content')
<section class="panel form-panel"><form method="POST" action="{{ route('cars.store') }}">@csrf
<label>Название автомобиля<input name="name" value="{{ old('name') }}" placeholder="Например, BMW M5" required></label>
<label>Цена, ₽<input type="number" min="0" step="0.01" name="price" value="{{ old('price') }}" placeholder="12500000" required></label>
<div class="form-actions"><a class="button button-outline" href="{{ route('cars.index') }}">Отмена</a><button class="button">Сохранить автомобиль</button></div>
</form></section>
@endsection
