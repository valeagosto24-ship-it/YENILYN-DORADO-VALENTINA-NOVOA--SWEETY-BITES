@extends('layout.app')
@section('titulo', 'productos')
@section('contenido')
<section>
    <div class="titulos">
       <h3>Nuestro menú</h3>
       <h2>Todos nuestros productos</h2> 
    </div>
    
    <div class="modulos">
        <div class="filtros">
       @foreach ($modulos as $modulos)
        <button type= "buttom"> {{ $modulos }}</button>
        @endforeach     
        </div> 
    </div>
   
<br>
    <div class="post">
         @foreach ($productos as $producto)
         <div class="produc">
            <li>{{ $producto }}</li>
            <button type= "button">Agregar producto</button> 
         </div>
         @endforeach
    </div>
   
    
</section>
@endsection
    


