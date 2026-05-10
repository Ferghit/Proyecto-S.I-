@extends('layouts.app')

@section('title', 'Pago - Nexus Gaming')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/style2.css') }}">
<link rel="stylesheet" href="{{ asset('css/pagos.css') }}">
@endpush

@section('content')
<div class="pago-wrapper">
    <div class="pago-card">

        <div class="resumen-juego">
            <div style="width: 100%;">
                <h5>Resumen del carrito</h5>
                @foreach($items as $item)
                    <div style="display:flex; justify-content:space-between; gap:12px; margin-top:8px;">
                        <span>{{ $item['videojuego']->nombre }} x {{ $item['cantidad'] }}</span>
                        <strong>S/{{ number_format($item['subtotal'], 2) }}</strong>
                    </div>
                @endforeach
                <div style="display:flex; justify-content:space-between; gap:12px; margin-top:14px; padding-top:12px; border-top:1px solid rgba(255,255,255,0.12);">
                    <span>Total</span>
                    <strong>S/{{ number_format($total, 2) }}</strong>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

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
