@extends('layouts.app')

@section('title','Aprendices')

@section('content')
  <h1>Aprendices</h1>

  {{-- Flash de éxito --}}
  @if(session('ok'))
    <div style="background:#e6ffed;border:1px solid #b7f5c8;padding:.5rem .75rem;margin:.5rem 0;">
      {{ session('ok') }}
    </div>
  @endif

  <p>
    <a href="{{ route('aprendices.create') }}">➕ Crear aprendiz</a>
  </p>

  @if(isset($aprendices) && $aprendices->count())
    <table style="border-collapse:collapse;width:100%;">
      <thead>
        <tr>
          <th style="text-align:left;border-bottom:1px solid #eee;padding:.5rem .75rem;">Nombre</th>
          <th style="text-align:left;border-bottom:1px solid #eee;padding:.5rem .75rem;">Documento</th>
          <th style="text-align:left;border-bottom:1px solid #eee;padding:.5rem .75rem;">Correo</th>
          <th style="text-align:left;border-bottom:1px solid #eee;padding:.5rem .75rem;">Ficha</th>
          <th style="text-align:left;border-bottom:1px solid #eee;padding:.5rem .75rem;width:160px;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @foreach($aprendices as $a)
          <tr>
            <td style="border-bottom:1px solid #f2f2f2;padding:.5rem .75rem;">{{ $a->nombre }}</td>
            <td style="border-bottom:1px solid #f2f2f2;padding:.5rem .75rem;">{{ $a->documento }}</td>
            <td style="border-bottom:1px solid #f2f2f2;padding:.5rem .75rem;">{{ $a->correo }}</td>
            <td style="border-bottom:1px solid #f2f2f2;padding:.5rem .75rem;">{{ $a->ficha_id ?? '—' }}</td>
            <td style="border-bottom:1px solid #f2f2f2;padding:.5rem .75rem;">
              <a href="{{ route('aprendices.edit', $a) }}">Editar</a>

              <form action="{{ route('aprendices.destroy', $a) }}"
                    method="POST"
                    style="display:inline"
                    onsubmit="return confirm('¿Eliminar este aprendiz?');">
                @csrf
                @method('DELETE')
                <button type="submit" style="margin-left:.5rem;">Eliminar</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>

    @if(method_exists($aprendices,'links'))
      <div style="margin-top:12px;">
        {{ $aprendices->links() }}
      </div>
    @endif
  @else
    <p>No hay aprendices aún.</p>
  @endif
@endsection