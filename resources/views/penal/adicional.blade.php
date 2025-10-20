@extends('layouts.base') {{-- Importa el layout base con el header y el chatbot --}}

@section('title', 'Clasificaciones Adicionales - Derecho Penal')
@section('header_title', 'Clasificaciones Adicionales y Ejemplos')

@section('content')
<div class="contenedor-info">
    <h1>Clasificaciones Adicionales y Ejemplos de Aplicación</h1>
    
    <h2>Delitos de Acción Pública vs. Privada</h2>
    <p>La clasificación de los delitos según quién puede iniciar la acción penal es fundamental en el Derecho Argentino:</p>
    <ul>
        <li>**Acción Pública:** La persecución del delito es obligatoria por parte del Estado (fiscalía), sin depender de la voluntad del particular. Ejemplos: Homicidio, Robo.</li>
        <li>**Acción Dependiente de Instancia Privada:** El fiscal solo puede iniciar la acción si la víctima o su representante realiza la denuncia o "instancia". Ejemplos: Lesiones leves, Abuso sexual (salvo ciertas circunstancias).</li>
        <li>**Acción Privada:** Solo puede ser iniciada por la víctima a través de una querella. El Estado no actúa de oficio. Ejemplos: Calumnias e injurias.</li>
    </ul>

    <h2>Delitos Dolosos vs. Culposos</h2>
    <p>Distingue la intención del autor al cometer el hecho:</p>
    <ul>
        <li>**Dolosos (Intencionales):** El autor tiene la voluntad y el conocimiento de realizar el tipo penal. Sabe lo que hace y lo quiere. Ejemplo: Un ladrón que dispara a la víctima para robarle.</li>
        <li>**Culposos (Negligentes):** El autor causa el resultado delictivo por imprudencia, negligencia, impericia o inobservancia de los reglamentos. No quiso el resultado, pero lo causó por falta de cuidado. Ejemplo: Un conductor que excede la velocidad y atropella a un peatón.</li>
    </ul>
    
</div>
@endsection