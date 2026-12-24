@extends('layouts.app')
@section('title', 'Заказы')
@section('heading', 'Заказы')
@section('content')
<div class="page-actions"><p>Все покупки клиентов. В одном заказе может быть несколько автомобилей.</p><a class="button" href="{{ route('orders.create') }}">＋ Создать заказ</a></div>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>ЗАКАЗ</th><th>ПОКУПАТЕЛЬ</th><th>АВТОМОБИЛИ</th><th>СУММА</th><th>ДАТА</th><th>ДЕЙСТВИЯ</th></tr></thead><tbody>
@forelse($orders as $order)<tr><td><a class="order-id" href="{{ route('orders.show', $order) }}">#{{ $order->id }}</a></td><td>{{ $order->customer->name }}</td><td>{{ $order->cars->pluck('name')->join(', ') }}</td><td class="price">{{ number_format((float)$order->total_price, 0, ',', ' ') }} ₽</td><td>{{ $order->created_at->format('d.m.Y') }}</td><td class="actions"><a href="{{ route('orders.show', $order) }}">Открыть</a><form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Удалить заказ?')">@csrf @method('DELETE')<button class="link-danger">Удалить</button></form></td></tr>
@empty<tr><td colspan="6" class="empty">Заказов пока нет. Создайте первый заказ.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $orders->links() }}</div></section>
@endsection
