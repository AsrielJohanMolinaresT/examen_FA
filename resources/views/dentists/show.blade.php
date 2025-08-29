@extends('layouts.panel')
@section('title', 'dentist/show')



@section('content')
   <div class="col-x1-12 order-x1-1">
       <div class="card bg-secondary shadow">
           <div class="card-header bg-white border-0">
               <div class="row align-items-center">
                   <div class="col-8">
                       <h3 class="mb-0"><i class="fas fa-newspaper"></i> Ver destinta</h3>
                   </div>
                   <div class="col-4 text-right">
                       <a href="{{ route('dentists.index') }}" class="btn btn-sm btn-primary">
                           <i class="fas fa-list"></i> Volver
                       </a>
                   </div>
               </div>
           </div>


           <div class="card-body">
               <h6 class="heading-small text-muted mb-4">Información del Dentista</h6>
               <div class="pl-lg-4">
                   <div class="row">
                       <div class="col-lg-12">
                           <div class="form-group">
                               <label class="form-control-label" for="name">
                                   <i class="fas fa-user"></i> Nombre Completo
                                </label>
                                <p>{{ $dentists->name }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" for="years_old">
                                    <i class="fas fa-user"></i> Edad
                                </label>
                                <p>{{ $dentists->years_old }}</p>
                            </div>
                        </div>
                    </div> 

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" for="specialty">
                                    <i class="fas fa-user"></i> Especialidad
                                </label>
                                <p>{{ $dentists->specialty }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label class="form-control-label" for="phone">
                                    <i class="fas fa-user"></i> Teléfono
                                </label>
                                <p>{{ $dentists->phone }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                       <div class="col-lg-12">
                           <div class="form-group">
                               <label class="form-control-label" for="identification\_card">
                                   <i class="fas fa-user"></i> Cédula
                               </label>
                               <p>{{ $dentists->identification_card }}</p>
                           </div>
                       </div>
                   </div>

                   <div class="row">
                       <div class="col-lg-12">
                           <div class="form-group">
                               <label class="form-control-label" for="email">
                                   <i class="fas fa-envelope"></i> Correo
                               </label>
                               <p>{{ $dentists->email }}</p>
                           </div>
                       </div>
                   </div>

                   <div class="row">
                       <div class="col-lg-12">
                           <div class="form-group">
                               <label class="form-control-label" for="address">
                                   <i class="fas fa-user"></i> Dirección
                               </label>
                               <p>{{ $dentists->address }}</p>
                           </div>
                       </div>
                   </div>

                   <div class="row">
                       <div class="col-lg-12">
                           <div class="form-group">
                               <label class="form-control-label" for="register_date">
                                   <i class="fas fa-calender-check"></i> Fecha de Registro
                               </label>
                               <p>{{ $dentists->created_at }}</p>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
    <div>




@endsection

