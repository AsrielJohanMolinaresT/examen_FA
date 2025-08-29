@extends('layouts.panel')

@section('title', 'appointments/show')



@section('content')
   <div class="col-x1-12 order-x1-1">
       <div class="card bg-secondary shadow">
           <div class="card-header bg-white border-0">
               <div class="row align-items-center">
                   <div class="col-8">
                       <h3 class="mb-0"><i class="fas fa-newspaper"></i> Ver Cita</h3>
                   </div>
                   <div class="col-4 text-right">
                       <a href="{{ route('appointment.index') }}" class="btn btn-sm btn-primary">
                           <i class="fas fa-list"></i> Volver
                       </a>
                   </div>
               </div>
           </div>


           <div class="card-body">
               <h6 class="heading-small text-muted mb-4">Información de la Asignatura</h6>
               <div class="pl-lg-4">
                   <div class="row">
                       <div class="col-lg-12">
                           <div class="form-group">
                               <label class="form-control-label" for="date_appoitment">
                                   <i class="fas fa-user"></i> Fecha de la cita 
                               </label>
                               <p>{{ $appointments->date_appoitment }}</p>
                           </div>
                       </div>
                   </div>


                    <div class="row">
                       <div class="col-lg-12">
                           <div class="form-group">
                               <label class="form-control-label" for="time">
                                   <i class="fas fa-user"></i> Seleccion de turno
                               </label>
                               <p>{{ $appointments->time }}</p>
                           </div>
                       </div>
                   </div>

                   <div class="row">
                       <div class="col-lg-12">
                           <div class="form-group">
                               <label class="form-control-label" for="dentist_id">
                                   <i class="fas fa-user"></i> Dentista
                               </label>
                               <p>{{ $appointments->dentist->name }}</p>
                           </div>
                       </div>
                   </div>
                   
                   <div class="row">
                       <div class="col-lg-12">
                           <div class="form-group">
                               <label class="form-control-label" for="patient_id">
                                   <i class="fas fa-user"></i> Paciente
                               </label>
                               <p>{{ $appointments->patient->name }}</p>
                           </div>
                       </div>
                   </div>


                   <div class="row">
                       <div class="col-lg-12">
                           <div class="form-group">
                               <label class="form-control-label" for="register\_date">
                                   <i class="fas fa-calender-check"></i> Fecha de Registro
                               </label>
                               <p>{{ $appointments->created_at }}</p>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>





@endsection
