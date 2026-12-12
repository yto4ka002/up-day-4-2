@extends('layout')
@section('content')
<a href="/dashboard">← Мои заявки</a>
<form method="post" class="panel mt-3">
    @csrf
    <h1>Бронирование помещения</h1>
    <fieldset class="mt-4">
        <legend class="fs-5 fw-semibold">Выберите помещение</legend>
        <div class="row g-3">
            @foreach(App\Models\Booking::ROOMS as $i=>$room)
            <div class="col-md-4">
                <label class="choice">
                    <img src="/{{ ['room','cowork','cinema'][$i] }}.jpg" alt="">
                    <span class="d-block p-3">
                        <input type="radio" name="room" required value="{{ $room }}" @checked(old('room')===$room)>
                        {{ $room }}
                    </span>
                </label>
            </div>
            @endforeach
        </div>
    </fieldset>
    <div class="row mb-4">
        <label class="col-md-6">Начало конференции (Екатеринбург)
            <input required type="datetime-local" name="starts_at" class="form-control" min="{{ now()->format('Y-m-d\TH:i') }}" value="{{ old('starts_at') }}">
        </label>
        <label class="col-md-6">Способ оплаты
            <select required class="form-select" name="payment">
                @foreach(App\Models\Booking::PAYMENTS as $payment)
                    <option @selected(old('payment')===$payment)>{{ $payment }}</option>
                @endforeach
            </select>
        </label>
    </div>
    <button class="btn btn-primary">Отправить заявку</button>
</form>
@endsection
