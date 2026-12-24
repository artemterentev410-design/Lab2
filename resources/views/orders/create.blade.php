@extends('layouts.app')
@section('title', 'Новый заказ')
@section('heading', 'Создать заказ')
@section('content')
<section class="panel form-panel"><form method="POST" action="{{ route('orders.store') }}">@csrf
<label>Покупатель<select name="customer_id" required><option value="">Выберите покупателя</option>@foreach($customers as $customer)<option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->name }} — {{ $customer->email }}</option>@endforeach</select></label>
<div class="field-label">Автомобили в заказе</div>
@if($cars->isEmpty())<div class="empty">Сначала добавьте автомобили в каталог.</div>@else
<div class="car-picker">@foreach($cars as $car)<label class="car-option"><input type="checkbox" name="cars[]" value="{{ $car->id }}" data-price="{{ $car->price }}" @checked(collect(old('cars', []))->contains($car->id))><span><strong>{{ $car->name }}</strong><small>{{ number_format((float)$car->price, 0, ',', ' ') }} ₽</small></span></label>@endforeach</div>
<div class="total-preview">Предварительная сумма <strong id="order-total">0 ₽</strong></div>
@endif
<div class="form-actions"><a class="button button-outline" href="{{ route('orders.index') }}">Отмена</a><button class="button" @disabled($cars->isEmpty() || $customers->isEmpty())>Оформить заказ</button></div>
@if($customers->isEmpty())<p class="form-hint">Чтобы оформить заказ, сначала добавьте покупателя.</p>@endif
</form></section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const boxes = document.querySelectorAll('input[name="cars[]"]');
    const total = document.getElementById('order-total');
    const format = value => new Intl.NumberFormat('ru-RU', {maximumFractionDigits: 2}).format(value) + ' ₽';
    function update() {
        let sum = 0;
        boxes.forEach(box => { if (box.checked) sum += Number(box.dataset.price || 0); });
        if (total) total.textContent = format(sum);
    }
    boxes.forEach(box => box.addEventListener('change', update));
    update();
});
</script>
@endsection
