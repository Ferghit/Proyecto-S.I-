<div class="mb-3">
    <label class="form-label fw-bold">Nombre *</label>
    <input type="text" name="nombre" class="form-control"
           value="{{ old('nombre', $videojuego->nombre ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label fw-bold">Descripción</label>
    <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $videojuego->descripcion ?? '') }}</textarea>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label fw-bold">Precio (S/) *</label>
        <input type="number" name="precio" class="form-control" step="0.01" min="0"
               value="{{ old('precio', $videojuego->precio ?? 75) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold">Género</label>
        <input type="text" name="genero" class="form-control"
               value="{{ old('genero', $videojuego->genero ?? '') }}" placeholder="Ej: Shooter">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold">Plataforma</label>
        <input type="text" name="plataforma" class="form-control"
               value="{{ old('plataforma', $videojuego->plataforma ?? '') }}" placeholder="PC, PS5, Mobile...">
    </div>
</div>

<div class="mb-3 mt-3">
    <label class="form-label fw-bold">Imagen</label>
    @if(isset($videojuego) && $videojuego->imagen)
        <div class="mb-2">
            <img src="{{ $videojuego->imagen_url }}" alt="imagen actual"
                 style="height:80px; border-radius:8px;">
            <span class="text-muted ms-2 small">Imagen actual</span>
        </div>
    @endif
    <input type="file" name="imagen" class="form-control" accept="image/*">
    <div class="form-text">JPG, PNG o WebP. Máx 4MB.</div>
</div>

<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="destacado" id="destacado" value="1"
           {{ old('destacado', $videojuego->destacado ?? false) ? 'checked' : '' }}>
    <label class="form-check-label fw-bold" for="destacado">
        ⭐ Mostrar en carrusel (Juegos del momento)
    </label>
</div>

@if(isset($videojuego))
<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="activo" id="activo" value="1"
           {{ old('activo', $videojuego->activo ?? true) ? 'checked' : '' }}>
    <label class="form-check-label fw-bold" for="activo">
        ✅ Juego activo (visible en tienda)
    </label>
</div>
@endif
