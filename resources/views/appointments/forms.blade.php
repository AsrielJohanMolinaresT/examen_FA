<div class="pl-lg-4">


       <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="date_appoitment">Fecha de Cita</label>
               <input type="date" id='date_appoitment' name="date_appoitment" class="form-control form-control-alternative"
                  value="{{ old('date_appoitment', isset($appointments->date_appoitment) ? $appointments->date_appoitment :'')}}">
           </div>
       </div>
   </div>

  <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
                <label for="time">Turno</label>
             <select name="time" id="time" class="form-control">
               <option value="" disabled>Seleccione el Turno de la cita</option>
               <option value="En la mañana" {{ old('time', $appointments->time ?? '') == 'En la mañana' ? 'selected' : '' }}>En la mañana</option>
               <option value="A medio día" {{ old('time', $appointments->time ?? '') == 'A medio día' ? 'selected' : '' }}>A medio día</option>
               <option value="En la tarde" {{ old('time', $appointments->time ?? '') == 'En la tarde' ? 'selected' : '' }}>En la tarde</option>
             </select>
           </div>
       </div>
   </div>

    <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="dentist_id"><i class="fas fa-graduation-cap"></i>Dentista</label>
               <select name="dentist_id" id="dentist_id" class="form-control form-control-alternative">
                   <option disabled>Seleccionar el dentista</option>
                   @foreach ($dentists as $dentist)
                   <option value="{{$dentist->id}}" @selected(old ('dentist_id', $appointments->dentist_id) == $dentist->id )>
                       {{$dentist->name}}
                   </option>
                   @endforeach
               </select>
           </div>
       </div>
   </div>


   <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="patient_id"><i class="fas fa-graduation-cap"></i>Paciente</label>
               <select name="patient_id" id="patient_id" class="form-control form-control-alternative">
                   <option disabled>Seleccionar un Paciente</option>
                   @foreach ($patients as $patient)
                   <option value="{{$patient->id}}" @selected(old ('patient_id', $appointments->patient_id) == $patient->id )>
                       {{$patient->name}}
                   </option>
                   @endforeach
               </select>
           </div>
       </div>
   </div>

</div>



<hr class="my-4" />

<div class="pl-lg-4">
   <div class="form-group">
       <button type="submit" class="btn btn-primary">
           <i class="fas fa-save"></i> Guardar Cita
       </button>
   </div>

</div>

