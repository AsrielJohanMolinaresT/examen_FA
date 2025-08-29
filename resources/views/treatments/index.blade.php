@extends('layouts.panel')

@section('title', 'tratamientos')



@section('content')


   <div class="row">
       <div class="col">
           <div class="card shadow">
               <div class="card-header border-0">
                   <div class="d-flex justify-content-between align-items-center">
                       <h3 class="mb-0"> Tratamientos</h3>
                       <a href="{{ route('treatments.create') }}" class="btn btn-primary">
                           <i class="fas fa-plus"></i> Nuevo tratamiento
                       </a>
                   </div>
               </div>


   <div class="table-responsive">
       <table class="table align-items-center table-flush">
           <thead class="thead-light">
               <tr>
                   
                   <th scope="col">Nombre del tratamiento</th>
                   <th scope="col">Descripciòn del tratamiento</th>
                   <th scope="col">costo del tratamiento</th>
                   <th scope="col">Especialidad</th>
                   <th scope="col">Nombre del Dentista<</th>
                   <th scope="col">Fecha de Registro</th>
                   <th scope="col">Acciones</th>
   
               </tr>
           </thead>
           <tbody>
               @foreach ($treatments as $treatment)
                   <tr>
                       
                       <td>{{ $treatment->name }}</td>
                       <td>{{ $treatment->description }}</td>
                       <td>{{ $treatment->cost }}</td>
                       <td>{{ $treatment->specialty }}</td>
                       <td>{{ $treatment->dentist->name }}</td>
                       <td>{{ $treatment->created_at }}</td>


                       <td style="white-space: nowrap; display: flex; align-items: center;">
                           <a href="{{ route('treatments.show', $treatment->id) }}" class="btn btn-primary btn-sm"
                               style="margin-right: 5px">
                               <i class="fas fa-eye"></i> Mostrar
                           </a>
                           <a href="{{ route('treatments.edit', $treatment->id) }}" class="btn btn-info btn-sm"
                               style="margin-right: 5px">
                               <i class="fas fa-edit"></i> Editar
                           </a>
                           <form action="{{ route('treatments.destroy', $treatment->id) }}" method="POST"
                               style="display: inline-block; margin: 0; display: flex; align-items: center;"
                               onsubmit="return confirm('¿Estas seguro que desea eliminar este tratamiento? Esta acción no se puede deshacer.');">
                               @csrf
                               @method('Delete')
                               <button type="submit" class="btn btn-danger btn-sm">
                                   <i class="fas fa-trash"></i> Eliminar
                               </button>
                           </form>
                       </td>
                   </tr>
               @endforeach
           </tbody>
       </table>
   </div>
   <div class="card-footer py-4">
       <nav aria-label="..." class="d-flex flex-wrap justify-content-center justify-content-lg-start">

           {{ $treatments->links() }}
       </nav>
   </div>



@endsection



