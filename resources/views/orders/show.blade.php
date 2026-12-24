@extends('layouts.app')
@section('title', 'Заказ №'.$order->id)
@section('heading', 'Заказ №'.$order->id)
@section('content')
<section class="panel"><div class="order-summary"><div><span class="muted">ПОКУПАТЕЛЬ</span><h2>{{ $order->customer->name }}</h2><p>{{ $order->customer->email }}</p></div><div><span class="muted">ДАТА ЗАКАЗА</span><h3>{{ $order->created_at->format('d.m.Y H:i') }}</h3></div></div>
<h3 class="subheading">Автомобили в заказе</h3><div class="table-wrap"><table><thead><tr><th>АВТОМОБИЛЬ</th><th>ЦЕНА НА МОМЕНТ ПОКУПКИ</th></tr></thead><tbody>@foreach($order->cars as $car)<tr><td>{{ $car->name }}</td><td class="price">{{ number_format((float)$car->pivot->price, 0, ',', ' ') }} ₽</td></tr>@endforeach</tbody></table></div>
<div class="grand-total"><span>Итого по заказу</span><strong>{{ number_format((float)$order->total_price, 0, ',', ' ') }} ₽</strong></div><a class="button button-outline" href="{{ route('orders.index') }}">← Назад к заказам</a></section>
@endsection
