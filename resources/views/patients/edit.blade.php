@extends ('layouts.panel')

@section('title', 'Pacientes/Actualizar')
@section('content')

   <div class="col-x1-12 order-x1-1">
       <div class="card bg-secondary shadow">
           <div class="card-header bg-white border-0">
               <div class="row align-items-center">
                   <div class="col-8">
                       <h3 class="mb-0">
                           <i class="fa fa-plus-circle"></i> Actualizar Pacientes
                       </h3>
                   </div>
                   <div class="col-4 text-right">
                       <a href="{{ route('patients.index') }}" class="btn btn-sm btn-primary">  
                           <i class="fa fa-arrow-left"></i> Volver
                               
                       </a>
                   </div>
               </div>
           </div>
           <div class="card-body container-fluid">
               <form action="{{ route('patients.update', $patients->id) }}" method="POST">
                   @csrf
                   @method('PUT')
                   @include('patients.forms')
               </form>
           </div>
       </div>
   </div>



@endsection

