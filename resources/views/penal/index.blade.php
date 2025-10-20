@extends('layouts.base') {{-- ¡Llama al diseño moderno! --}}

@section('title', 'Inicio - Derecho Penal')
@section('header_title', 'Inicio del Código Penal Argentino')

@section('content')
<div class="contenedor-info">
    {{-- Pega aquí el contenido de texto que corresponde a la página de inicio --}}
    
    <h2>Bienvenido al Recorrido por el Derecho Penal</h2>
    <p>Utiliza el menú desplegable en la barra superior para navegar por los conceptos fundamentales, clasificaciones y el proceso penal argentino. Nuestro asistente chatbot (ícono de chat en la esquina) puede ayudarte con consultas rápidas.</p>
    
    {{-- Puedes enlazar aquí al contenido de conceptos.blade.php --}}
    <h3>Comienza tu lectura aquí:</h3>
    <a href="{{ route('conceptos') }}" style="color: yellow; font-weight: bold;">Ir a Conceptos Fundamentales</a>

</div>
@endsection