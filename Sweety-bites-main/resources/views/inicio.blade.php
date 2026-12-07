@extends('layout.app')
@section('titulo', 'inicio')
@section('contenido')
    
<div class="banner-1">
    <h4>Postres hechos con amor</h4>
    <h2>Pequeños placeres</h2>
    <h2>Grandes momentos</h2>

    <p>{{ $descripción }}</p>
    <button type= "button">Agregar producto</button>
</div>


<section class="Our-product">
    <h4>nuestros</h4>
    <h2>Productos destacados</h2>

<div class="products">
 @foreach ($produc as $produc)
        <li>{{ $produc }}</li>
        <button type= "button">Agregar producto</button>
        @endforeach
</div>
</section>

<div class="banner-2">
    <h4>Personaliza tu postre</h4>
    <h2>¡Tu antojo, tus reglas!</h2>
    <h4>Elige, combina y disfruta un postre hecho a tu medida</h4>
    <button type= "button">Personalizar ahora</button>
</div>

<section class="Our-garan">

    <div class="pag">
       <h4>Pagos seguros</h4>
       <h6>Tu compra protegida</h6> 
    </div>

    <div class="prod">
       <h4>Productos frescos</h4>
       <h6>Hechos al momento</h6> 
    </div>

    <div class="Atent">
        <h4>Atención personalizada</h4>
        <h6>Siempre para ti</h6>
    </div>
    
</section>
@endsection
