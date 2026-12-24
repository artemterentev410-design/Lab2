@extends('layouts.app')
@section('title', 'Новый покупатель')
@section('heading', 'Добавить покупателя')
@section('content')
<section class="panel form-panel"><form method="POST" action="{{ route('customers.store') }}">@csrf
<label>Имя покупателя<input name="name" value="{{ old('name') }}" placeholder="Например, Иван Петров" required></label>
<label>Электронная почта<input type="email" name="email" value="{{ old('email') }}" placeholder="ivan@example.com" required></label>
<div class="form-actions"><a class="button button-outline" href="{{ route('customers.index') }}">Отмена</a><button class="button">Сохранить покупателя</button></div>
</form></section>
@endsection
