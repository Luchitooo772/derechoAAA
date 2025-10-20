@extends('layouts.base') {{-- Importa el layout base con el header y el chatbot flotante --}}

@section('title', 'Proceso Penal y Denuncias')
@section('header_title', 'El Proceso Penal y las Denuncias')

@section('content')
<div class="contenedor-info">
    <h2>¿Cómo se trata un caso penal?</h2>
    <p>Investigación → Imputación → Juicio oral → Sentencia. Participan: fiscal, defensor, juez, testigos, víctima, imputado. Principio de defensa en juicio, debido proceso y juicio público.</p>

    <h2>Investigación</h2>
    <p>Si alguien comete un delito, se hace una investigación para reunir pruebas.</p>

    <h2>Proceso penal</h2>
    <p>Se inicia un juicio para determinar si la persona es culpable o no. Incluye defensa y acusación, sentencia y cumplimiento de la pena (prisión, multa, trabajo comunitario, etc.).</p>

    <h2>¿Qué hacer frente a un delito?</h2>
    <ul>
        <li>Denunciar: informar a la policía o fiscalía.</li>
        <li>Recabar pruebas: guardar todo lo que pruebe lo ocurrido.</li>
        <li>Buscar asesoría legal.</li>
        <li>Seguir el proceso como testigo, víctima o acusado.</li>
    </ul>

    <h2>Etapas del proceso penal argentino</h2>
    <ul>
        <li>Denuncia o actuación de oficio.</li>
        <li>Investigación penal preparatoria.</li>
        <li>Etapa intermedia: decidir si va a juicio.</li>
        <li>Juicio oral y público.</li>
        <li>Ejecución de la pena.</li>
    </ul>

    <h2>Denuncias</h2>
    <p>Se puede denunciar ante policía, fiscalía o juzgado penal. Cualquier persona puede hacerlo, incluso si no fue víctima directa.</p>

    <h2>Ejemplo práctico</h2>
    <ul>
        <li>Persona denuncia un robo.</li>
        <li>El fiscal investiga.</li>
        <li>El juez decide si hay pruebas para juicio.</li>
        <li>Juicio oral: testigos y pruebas.</li>
        <li>Juez dicta sentencia.</li>
        <li>Acusado tiene derecho a abogado defensor.</li>
    </ul>
</div>
@endsection