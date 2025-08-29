@extends('layouts.panel')
@section('title', 'pacientes')

@section('content')

   <div class="row">
       <div class="col">
           <div class="card shadow">
               <div class="card-header border-0">
                   <div class="d-flex justify-content-between align-items-center">
                       <h3 class="mb-0"> pacientes</h3>
                       <a href="{{ route('patients.create') }}" class="btn btn-primary">
                           <i class="fas fa-plus"></i> Nuevo Paciente
                       </a>
                   </div>
               </div>
   <div class="table-responsive">
       <table class="table align-items-center table-flush">
           <thead class="thead-light">
               <tr>
                   
                   <th scope="col">Nombre</th>
                   <th scope="col">Edad</th>
                   <th scope="col">Fecha de Nacimiento</th>
                   <th scope="col">Género</th>
                   <th scope="col">Dirección</th>
                   <th scope="col">Teléfono</th>
                   <th scope="col">Cédula</th>
                   <th scope="col">Correo</th>
                   <th scope="col">Fecha de Registro</th>
                   <th scope="col">Acciones</th>
               </tr>
           </thead>
           <tbody>
               @foreach ($patients as $patient)
                   <tr>
                       
                       <td>{{ $patient->name }}</td>
                       <td>{{ $patient->years_old }}</td>
                       <td>{{ $patient->date_birth }}</td>
                       <td>{{ $patient->gender }}</td>
                       <td>{{ $patient->address }}</td>
                       <td>{{ $patient->phone }}</td>
                       <td>{{ $patient->identification_card }}</td>
                       <td>{{ $patient->email }}</td>
                       <td>{{ $patient->created_at }}</td>


                       <td style="white-space: nowrap; display: flex; align-items: center;">
                           <a href="{{ route('patients.show', $patient->id) }}" class="btn btn-primary btn-sm"
                               style="margin-right: 5px">
                               <i class="fas fa-eye"></i> Mostrar
                           </a>
                           <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-info btn-sm"
                               style="margin-right: 5px">
                               <i class="fas fa-edit"></i> Editar
                           </a>
                           <form action="{{ route('patients.destroy', $patient->id) }}" method="POST"
                               style="display: inline-block; margin: 0; display: flex; align-items: center;"
                               onsubmit="return confirm('¿Estas seguro que desea eliminar este Paciente? Esta acción no se puede deshacer.');">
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
           {{ $patients->links() }}
       </nav>
   </div>



@endsection
