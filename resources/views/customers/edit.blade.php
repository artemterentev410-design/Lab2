@extends('layouts.app')
@section('title', 'Изменить покупателя')
@section('heading', 'Редактировать покупателя')
@section('content')
<section class="panel form-panel"><form method="POST" action="{{ route('customers.update', $customer) }}">@csrf @method('PUT')
<label>Имя покупателя<input name="name" value="{{ old('name', $customer->name) }}" required></label>
<label>Электронная почта<input type="email" name="email" value="{{ old('email', $customer->email) }}" required></label>
<div class="form-actions"><a class="button button-outline" href="{{ route('customers.index') }}">Отмена</a><button class="button">Сохранить изменения</button></div>
</form></section>
@endsection
