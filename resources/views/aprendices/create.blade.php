@extends('layouts.app')
@section('title','Nuevo Aprendiz')
@section('content')
<h1>Nuevo Aprendiz</h1>
<form action="{{ route('aprendices.store') }}" method="POST">
@include('aprendices._form', ['submit' => 'Crear'])
</form>
<p style="margin-top:1rem;">
<a href="{{ route('aprendices.index') }}">⬅ Volver al listado</a>
</p>
@endsection