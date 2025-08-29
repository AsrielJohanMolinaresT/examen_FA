@extends ('layouts.panel')



@section('title', 'citas/Actualizar')



@section('content')


   <div class="col-x1-12 order-x1-1">
       <div class="card bg-secondary shadow">
           <div class="card-header bg-white border-0">
               <div class="row align-items-center">
                   <div class="col-8">
                       <h3 class="mb-0">
                           <i class="fa fa-plus-circle"></i> Actualizar Cita
                       </h3>
                   </div>
                   <div class="col-4 text-right">
                       <a href="{{ route('appointment.index') }}" class="btn btn-sm btn-primary">  
                           <i class="fa fa-arrow-left"></i> Volver
                               
                       </a>
                   </div>
               </div>
           </div>
           <div class="card-body container-fluid">
               <form action="{{ route('appointment.update', $appointments->id) }}" method="POST">
                   @csrf
                   @method('PUT')
                   @include('appointments.forms')


               </form>
           </div>
       </div>
   </div>



@endsection


