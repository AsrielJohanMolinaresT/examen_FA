@extends('layouts.panel')

@section('title', 'citas')



@section('content')


   <div class="row">
       <div class="col">
           <div class="card shadow">
               <div class="card-header border-0">
                   <div class="d-flex justify-content-between align-items-center">
                       <h3 class="mb-0"> Citas</h3>
                       <a href="{{ route('appointment.create') }}" class="btn btn-primary">
                           <i class="fas fa-plus"></i> Nueva Cita
                       </a>
                   </div>
               </div>


   <div class="table-responsive">
       <table class="table align-items-center table-flush">
           <thead class="thead-light">
               <tr>
                   
                   <th scope="col">Fecha de la cita</th>
                   <th scope="col">tiempo</th>
                   <th scope="col">Nombre del Dentista<</th>
                   <th scope="col">Nombre de el/la Paciente</th>
                   <th scope="col">Fecha de Registro</th>
                   <th scope="col">Acciones</th>
   
               </tr>
           </thead>
           <tbody>
               @foreach ($appointments as $appointment)
                   <tr>
                       
                       <td>{{ $appointment->date_appoitment }}</td>
                       <td>{{ $appointment->time }}</td>
                       <td>{{ $appointment->dentist->name }}</td>
                       <td>{{ $appointment->patient->name }}</td>
                       <td>{{ $appointment->created_at }}</td>


                       <td style="white-space: nowrap; display: flex; align-items: center;">
                           <a href="{{ route('appointment.show', $appointment->id) }}" class="btn btn-primary btn-sm"
                               style="margin-right: 5px">
                               <i class="fas fa-eye"></i> Mostrar
                           </a>
                           <a href="{{ route('appointment.edit', $appointment->id) }}" class="btn btn-info btn-sm"
                               style="margin-right: 5px">
                               <i class="fas fa-edit"></i> Editar
                           </a>
                           <form action="{{ route('appointment.destroy', $appointment->id) }}" method="POST"
                               style="display: inline-block; margin: 0; display: flex; align-items: center;"
                               onsubmit="return confirm('¿Estas seguro que desea eliminar esta cita? Esta acción no se puede deshacer.');">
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

           {{ $appointments->links() }}
       </nav>
   </div>



@endsection


