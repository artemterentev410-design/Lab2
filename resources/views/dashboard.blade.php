@extends('layouts.app')
@section('title', 'Главная')
@section('heading', 'Обзор автосалона')
@section('content')
<div class="welcome"><div><div class="eyebrow">ВАШ БИЗНЕС В ОДНОМ МЕСТЕ</div><h2>Добро пожаловать в AutoSalon</h2><p>Контролируйте покупателей, автомобили и продажи.</p></div><div class="welcome-icon">✦</div></div>
<div class="stats-grid">
    <div class="stat-card"><div class="stat-top"><span>Покупатели</span><span class="stat-icon purple">♙</span></div><strong>{{ $customersCount }}</strong><small>Всего клиентов</small></div>
    <div class="stat-card"><div class="stat-top"><span>Автомобили</span><span class="stat-icon blue">▣</span></div><strong>{{ $carsCount }}</strong><small>В каталоге</small></div>
    <div class="stat-card"><div class="stat-top"><span>Заказы</span><span class="stat-icon orange">▤</span></div><strong>{{ $ordersCount }}</strong><small>Оформлено заказов</small></div>
    <div class="stat-card"><div class="stat-top"><span>Выручка</span><span class="stat-icon green">₽</span></div><strong>{{ number_format($revenue, 0, ',', ' ') }} ₽</strong><small>Сумма всех заказов</small></div>
</div>
<div class="section-grid">
    <section class="panel"><div class="panel-heading"><div><h3>Топ покупателей</h3><p>Клиенты с наибольшими расходами</p></div><a href="{{ route('customers.index') }}">Все клиенты →</a></div>
        @forelse($topCustomers as $index => $customer)
        <div class="rank-row"><div class="rank-number">{{ $index + 1 }}</div><div class="person"><strong>{{ $customer->name }}</strong><small>{{ $customer->orders_count }} заказ(ов)</small></div><b>{{ number_format((float) $customer->orders_sum_total_price, 0, ',', ' ') }} ₽</b></div>
        @empty <div class="empty">Пока нет покупателей с заказами.</div> @endforelse
    </section>
    <section class="panel"><div class="panel-heading"><div><h3>Ключевые показатели</h3><p>Статистика продаж</p></div></div>
        <div class="metric"><span>Средняя сумма заказа</span><strong>{{ number_format($averageOrder, 0, ',', ' ') }} ₽</strong></div>
        <div class="metric"><span>Самый дорогой автомобиль</span><strong>{{ $mostExpensiveCar ? $mostExpensiveCar->name : 'Нет автомобилей' }}</strong><small>{{ $mostExpensiveCar ? number_format((float)$mostExpensiveCar->price, 0, ',', ' ').' ₽' : '' }}</small></div>
        <a class="button button-outline full" href="{{ route('orders.create') }}">＋ Создать заказ</a>
    </section>
</div>
<section class="panel"><div class="panel-heading"><div><h3>Последние заказы</h3><p>Недавно оформленные покупки</p></div><a href="{{ route('orders.index') }}">Все заказы →</a></div>
    <div class="table-wrap"><table><thead><tr><th>ЗАКАЗ</th><th>ПОКУПАТЕЛЬ</th><th>АВТОМОБИЛИ</th><th>СУММА</th><th>ДАТА</th></tr></thead><tbody>
    @forelse($recentOrders as $order)<tr><td><a class="order-id" href="{{ route('orders.show', $order) }}">#{{ $order->id }}</a></td><td>{{ $order->customer->name }}</td><td>{{ $order->cars->count() }}</td><td class="price">{{ number_format((float)$order->total_price, 0, ',', ' ') }} ₽</td><td>{{ $order->created_at->format('d.m.Y') }}</td></tr>
    @empty<tr><td colspan="5" class="empty">Заказов пока нет.</td></tr>@endforelse
    </tbody></table></div>
</section>
@endsection
