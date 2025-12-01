@extends('layouts.app')
@section('title','Editar Aprendiz')
@section('content')
<h1>Editar Aprendiz #{{ $aprendiz->id }}</h1>
<form action="{{ route('aprendices.update', $aprendiz) }}" method="POST">
@method('PUT')
@include('aprendices._form', ['aprendiz' => $aprendiz, 'submit' => 'Actualizar'])
</form>
<p style="margin-top:1rem;">
<a href="{{ route('aprendices.index') }}">⬅ Volver al listado</a>
</p>
@endsection