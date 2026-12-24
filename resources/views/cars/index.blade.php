@extends('layouts.app')
@section('title', 'Автомобили')
@section('heading', 'Автомобили')
@section('content')
<div class="page-actions"><p>Каталог автомобилей и их стоимость.</p><a class="button" href="{{ route('cars.create') }}">＋ Добавить автомобиль</a></div>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>№</th><th>НАЗВАНИЕ АВТОМОБИЛЯ</th><th>ЦЕНА</th><th>ДЕЙСТВИЯ</th></tr></thead><tbody>
@forelse($cars as $car)<tr><td class="muted">#{{ $car->id }}</td><td><strong>{{ $car->name }}</strong></td><td class="price">{{ number_format((float)$car->price, 0, ',', ' ') }} ₽</td><td class="actions"><a href="{{ route('cars.edit', $car) }}">Изменить</a><form method="POST" action="{{ route('cars.destroy', $car) }}" onsubmit="return confirm('Удалить автомобиль?')">@csrf @method('DELETE')<button class="link-danger">Удалить</button></form></td></tr>
@empty<tr><td colspan="4" class="empty">Автомобилей пока нет. Добавьте первый автомобиль.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $cars->links() }}</div></section>
@endsection
