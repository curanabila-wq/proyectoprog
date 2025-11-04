@extends('layouts.guest')
@section('title', 'Recuperar Contraseña')
@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
  <div class="card shadow p-4" style="max-width: 400px; width: 100%;">
    <div class="text-center mb-3">
      <i class="bi bi-envelope-fill fs-1 text-primary"></i>
      <h4 class="mt-2">Recuperar Contraseña</h4>
      <p class="text-muted" style="font-size: 0.9rem;">Ingresa tu correo electrónico</p>
    </div>

    @if ($errors->any())
      <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    @if (session('status'))
      <div class="alert alert-success">{!! session('status') !!}</div>
    @endif

    <form method="POST" action="{{ route('password.sendLink') }}">
      @csrf
      <div class="mb-3">
        <label for="correo" class="form-label">Correo electrónico</label>
        <input type="email" name="correo" id="correo" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Enviar enlace</button>
    </form>

    <div class="text-center mt-3">
      <a href="{{ url('/login') }}" class="text-decoration-none">Volver al inicio de sesión</a>
    </div>
  </div>
</div>
@endsection
