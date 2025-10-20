@extends('layouts.base') {{-- Importa el layout base con el header y el chatbot flotante --}}

@section('title', 'Código Penal y Tipos de Delitos')
@section('header_title', 'El Código Penal y los Tipos de Delitos')

@section('content')
<div class="contenedor-info">
    <h2>El Código Penal Argentino</h2>
    <p>Vigente desde 1921 (con reformas). Contiene los tipos de delitos y sus penas.</p>
    <p>Se divide en:</p>
    <ul>
        <li>Parte general (principios, penas, participación).</li>
        <li>Parte especial (delitos específicos: homicidio, robo, abuso, corrupción, etc.).</li>
    </ul>

    <h2>Tipos de delitos</h2>
    <ul>
        <li>Delitos contra la vida (homicidio).</li>
        <li>Contra la integridad sexual (abuso).</li>
        <li>Contra la propiedad (robo, hurto).</li>
        <li>Delitos económicos, ambientales, informáticos, etc.</li>
    </ul>

    <h2>¿Cómo se aplica el Derecho Penal?</h2>
    <p>A través de un Código Penal, que es un conjunto de normas que dicen:</p>
    <ul>
        <li>Qué actos son delitos.</li>
        <li>Qué penas se aplican.</li>
        <li>Qué circunstancias pueden agravar o reducir la pena (por ejemplo, si fue con violencia o si el acusado es menor de edad).</li>
    </ul>

    <h2>Cuadro comparativo – Derecho Penal Argentino</h2>
    <ul>
        <li><strong>Definición de Derecho Penal:</strong> Libro Primero – Título I: Aplicación de la Ley Penal (arts. 1 a 4)</li>
        <li><strong>Tipos de Derecho Penal:</strong> No aparece en el índice del Código Penal.</li>
        <li><strong>Bienes Jurídicos protegidos:</strong> Libro Segundo – De los Delitos (varios títulos)</li>
        <li><strong>Penas:</strong> No está en el Código Penal.</li>
        <li><strong>Denuncias:</strong> Libro Primero – Título XI: Del ejercicio de las acciones (arts. 71 a 76)</li>
    </ul>

    <h2>Tipos de delitos (con ejemplos)</h2>
    <ul>
        <li>Delitos contra la vida: Caso femicidio en Salta, sancionado con prisión perpetua.</li>
        <li>Delitos contra la propiedad: Robo de electrodomésticos con violencia o arma.</li>
        <li>Delitos sexuales: Caso de abuso sexual en escuela, agravado si víctima menor.</li>
        <li>Delitos informáticos: Hackeo de cuenta bancaria con estafa electrónica.</li>
    </ul>
</div>
@endsection