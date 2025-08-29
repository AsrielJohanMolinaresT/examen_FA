@extends('layouts.panel')
@section('title', 'dentistas')

@section('content')

   <div class="row">
       <div class="col">
           <div class="card shadow">
               <div class="card-header border-0">
                   <div class="d-flex justify-content-between align-items-center">
                       <h3 class="mb-0"> dentistas</h3>
                       <a href="{{ route('dentists.create') }}" class="btn btn-primary">
                           <i class="fas fa-plus"></i> Nuevo Dentista
                       </a>
                   </div>
               </div>
   <div class="table-responsive">
       <table class="table align-items-center table-flush">
           <thead class="thead-light">
               <tr>
                   
                   <th scope="col">Nombre</th>
                   <th scope="col">edad</th>
                   <th scope="col">Especialidad</th>
                   <th scope="col">Teléfono</th>
                   <th scope="col">Cédula</th>
                   <th scope="col">Correo</th>
                   <th scope="col">Dirección</th>
                   <th scope="col">Fecha de Registro</th>
                   <th scope="col">Acciones</th>
               </tr>
           </thead>
           <tbody>
               @foreach ($dentists as $dentist)
                   <tr>
                       
                       <td>{{ $dentist->name }}</td>
                       <td>{{ $dentist->years_old }}</td>
                       <td>{{ $dentist->specialty }}</td>
                       <td>{{ $dentist->phone }}</td>
                       <td>{{ $dentist->identification_card }}</td>
                       <td>{{ $dentist->email }}</td>
                       <td>{{ $dentist->address }}</td>
                       <td>{{ $dentist->created_at }}</td>


                       <td style="white-space: nowrap; display: flex; align-items: center;">
                           <a href="{{ route('dentists.show', $dentist->id) }}" class="btn btn-primary btn-sm"
                               style="margin-right: 5px">
                               <i class="fas fa-eye"></i> Mostrar
                           </a>
                           <a href="{{ route('dentists.edit', $dentist->id) }}" class="btn btn-info btn-sm"
                               style="margin-right: 5px">
                               <i class="fas fa-edit"></i> Editar
                           </a>
                           <form action="{{ route('dentists.destroy', $dentist->id) }}" method="POST"
                               style="display: inline-block; margin: 0; display: flex; align-items: center;"
                               onsubmit="return confirm('¿Estas seguro que desea eliminar este dentista? Esta acción no se puede deshacer.');">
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
           {{ $dentists->links() }}
       </nav>
   </div>



@endsection

