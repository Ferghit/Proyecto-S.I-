@extends('layouts.app')

@section('title', 'Pago - Nexus Gaming')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/style2.css') }}">
<link rel="stylesheet" href="{{ asset('css/pagos.css') }}">
@endpush

@section('content')
<div class="pago-wrapper">
    <div class="pago-card">

        {{-- Resumen del juego --}}
        @if($videojuego)
        <div class="resumen-juego">
            <img src="{{ $videojuego->imagen_url }}" alt="{{ $videojuego->nombre }}">
            <div>
                <h5>{{ $videojuego->nombre }}</h5>
                <p>S/{{ number_format($videojuego->precio, 2) }}</p>
            </div>
        </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pagos.procesar') }}" method="POST">
            @csrf
            @if($videojuego)
                <input type="hidden" name="videojuego_id" value="{{ $videojuego->id }}">
            @endif

            <div class="row g-4">
                {{-- Columna izquierda: Datos de contacto --}}
                <div class="col-md-6">
                    <h3 class="title">Información de Contacto</h3>

                    <div class="inputBox">
                        <span>Nombres :</span>
                        <input type="text" name="nombres" placeholder="John Doe"
                               value="{{ old('nombres', auth()->user()->name ?? '') }}" required>
                    </div>
                    <div class="inputBox">
                        <span>Correo :</span>
                        <input type="email" name="email" placeholder="example@example.com"
                               value="{{ old('email', auth()->user()->email ?? '') }}" required>
                    </div>
                    <div class="inputBox">
                        <span>Dirección :</span>
                        <input type="text" name="direccion" placeholder="Calle, número, piso"
                               value="{{ old('direccion') }}" required>
                    </div>
                    <div class="inputBox">
                        <span>Ciudad :</span>
                        <input type="text" name="ciudad" placeholder="Lima"
                               value="{{ old('ciudad') }}" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="inputBox">
                                <span>País :</span>
                                <input type="text" name="pais" placeholder="Perú"
                                       value="{{ old('pais') }}" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="inputBox">
                                <span>Código Postal :</span>
                                <input type="text" name="codigo_postal" placeholder="15001"
                                       value="{{ old('codigo_postal') }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Columna derecha: Pago --}}
                <div class="col-md-6">
                    <h3 class="title">Datos de Pago</h3>

                    <div class="inputBox">
                        <span>Tarjetas Aceptadas :</span>
                        <img src="{{ asset('imagenes/card_img.png') }}" alt="Tarjetas aceptadas">
                    </div>
                    <div class="inputBox">
                        <span>Titular de la tarjeta :</span>
                        <input type="text" name="titular_tarjeta" placeholder="John Doe"
                               value="{{ old('titular_tarjeta') }}" required>
                    </div>
                    <div class="inputBox">
                        <span>Número de Tarjeta :</span>
                        <input type="number" name="numero_tarjeta"
                               placeholder="1111222233334444"
                               value="{{ old('numero_tarjeta') }}" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="inputBox">
                                <span>Mes de Expiración :</span>
                                <input type="number" name="mes_expiracion" placeholder="MM (01-12)" min="01" max="12"
                                       value="{{ old('mes_expiracion') }}" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="inputBox">
                                <span>Año de Expiración :</span>
                                <input type="number" name="anio_expiracion" placeholder="2027"
                                       value="{{ old('anio_expiracion') }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="inputBox">
                        <span>CVV :</span>
                        <input type="number" name="cvv" placeholder="123"
                               value="{{ old('cvv') }}" required maxlength="4">
                    </div>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fa-solid fa-lock me-2"></i> Realizar Pago
            </button>
        </form>
    </div>
</div>
@endsection
