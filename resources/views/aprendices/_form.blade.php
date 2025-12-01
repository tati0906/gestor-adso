@csrf
@if ($errors->any())
<div style="background:#fff5f5;border:1px solid #ffc9c9;padding:.5rem
.75rem;margin:.5rem 0;">
<ul style="margin:0;padding-left:1rem;">
@foreach($errors->all() as $e)
<li>{{ $e }}</li>
@endforeach
</ul>
</div>
@endif
<label>Nombres
<input name="nombre" value="{{ old('nombre', $aprendiz->nombre ?? '') }}" required>
</label><br>
<label>Apellidos
<input name="apellido" value="{{ old('apellido', $aprendiz->apellido ?? '') }}" required>
</label><br>
<label>Documento
<input name="documento" value="{{ old('documento', $aprendiz->documento ?? '') }}"
required>
</label><br>
<label>Competencia
<input name="competencia" value="{{ old('competencia', $aprendiz->competencia ?? '') }}" required>
</label><br>
<label>Jornada
<input name="jornada" value="{{ old('jornada', $aprendiz->jornada ?? '') }}" required>
</label><br>
label>Correo
<input type="email" name="correo" value="{{ old('correo', $aprendiz->correo ?? '') }}"
required>
</label><br>
<label>Ficha ID
<input type="number" name="ficha_id" value="{{ old('ficha_id', $aprendiz->ficha_id ?? '')
}}">
</label><br>
<button type="submit">{{ $submit ?? 'Guardar' }}</button>
