@extends('layouts.guest')
@section('title', 'Restablecer Contraseña')
@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
  <div class="card shadow p-4" style="max-width: 400px; width: 100%;">
    <div class="text-center mb-3">
      <i class="bi bi-key-fill fs-1 text-primary"></i>
      <h4 class="mt-2">Restablecer Contraseña</h4>
      <p class="text-muted" style="font-size: 0.9rem;">Ingresa tu nueva contraseña</p>
    </div>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @if (session('status'))
      <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.resetSave') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">

      <div class="mb-3">
        <label for="password" class="form-label">Nueva contraseña</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="**" required autofocus>
      </div>

      <div class="mb-3">
        <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="**" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Actualizar contraseña</button>

      <div class="text-center mt-3">
        <a href="{{ url('/login') }}" class="text-decoration-none">Volver al inicio de sesión</a>
      </div>
    </form>
  </div>
</div>
@endsection