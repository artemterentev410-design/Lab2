@extends('layouts.app')
@section('title', 'Покупатели')
@section('heading', 'Покупатели')
@section('content')
<div class="page-actions"><p>База клиентов автосалона и история их покупок.</p><a class="button" href="{{ route('customers.create') }}">＋ Добавить покупателя</a></div>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>ИМЯ</th><th>ЭЛЕКТРОННАЯ ПОЧТА</th><th>ЗАКАЗЫ</th><th>ПОТРАЧЕНО</th><th>ДЕЙСТВИЯ</th></tr></thead><tbody>
@forelse($customers as $customer)<tr><td><strong>{{ $customer->name }}</strong></td><td>{{ $customer->email }}</td><td><span class="count-pill">{{ $customer->orders_count }}</span></td><td class="price">{{ number_format((float)$customer->orders_sum_total_price, 0, ',', ' ') }} ₽</td><td class="actions"><a href="{{ route('customers.edit', $customer) }}">Изменить</a><form method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Удалить покупателя?')">@csrf @method('DELETE')<button class="link-danger">Удалить</button></form></td></tr>
@empty<tr><td colspan="5" class="empty">Покупателей пока нет. Добавьте первого клиента.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $customers->links() }}</div></section>
@endsection
