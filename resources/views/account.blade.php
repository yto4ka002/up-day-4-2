@extends('layout')
@section('content')
<div class="row g-4 align-items-stretch">
<section class="col-lg-6">
    <div class="hero h-100">
        <h1>Пространства для конференций</h1>
        <p>Аудитория, коворкинг или кинозал</p>
    </div>
</section>
<section class="col-lg-6">
<form method="post" class="panel h-100 d-flex flex-column justify-content-center">
    @csrf
    <h2>{{ $register ? 'Регистрация' : 'Вход в личный кабинет' }}</h2>
    @foreach(['login'=>'Логин','name'=>'ФИО','phone'=>'Телефон','email'=>'Электронная почта','password'=>'Пароль'] as $key=>$label)
        @continue(!$register && !in_array($key,['login','password']))
        <label>{{ $label }}
            <input required class="form-control" name="{{ $key }}" type="{{ ['phone'=>'tel','email'=>'email','password'=>'password'][$key] ?? 'text' }}"
                value="{{ $key === 'password' ? '' : old($key) }}">
        </label>
        @if($register && $key==='login')<small>От 6 символов, латинские буквы и цифры</small>@endif
        @if($register && $key==='password')<small>Не менее 8 символов</small>@endif
    @endforeach
    <button class="btn btn-primary w-100 my-3">{{ $register ? 'Зарегистрироваться' : 'Войти' }}</button>
    <a href="{{ $register ? '/' : '/register' }}">{{ $register ? 'Уже зарегистрированы? Войти' : 'Еще не зарегистрированы? Регистрация' }}</a>
</form>
</section>
</div>
@endsection

