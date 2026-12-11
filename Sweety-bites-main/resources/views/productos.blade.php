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
        @foreach ($categorias as $categoria)
        <button type="button">{{$categoria->nombre }}</button>
        @endforeach   
        </div> 
    </div>
   
<br>
    <div class="post">
    @forelse ($productos as $producto)
    <div class="produc">
        @if ($producto->imagen)
        <img src="{{ asset('images/' . $producto->imagen)}}" alt="{{ $producto->nombre }}" width="200">        
        @endif
        <h4>{{ $producto->nombre }}</h4>
        <p>{{ $producto->descripcion }}</p>
        <p>${{ number_format($producto->precio, 0, ',', '.') }}</p>
        <p>{{ $producto->disponible ? 'Disponible' : 'Agotado' }}</p>
        <button type="button">Agregar producto</button>
    </div>
    @empty
        <p>No hay productos todavía.</p>
    @endforelse
           
       
    </div>
   
    
</section>
@endsection
    


