<div class="pl-lg-4">


   <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="name">Nombre Completo</label>
               <input type="text" id='name' name="name" class="form-control form-control-alternative"
                   placeholder="Ingresar nombre del Dentista" value="{{ old('name', $patients->name) }}">
           </div>
       </div>
   </div>

   <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="years_old">Edad</label>
               <input type="number" id='years_old' name="years_old" class="form-control form-control-alternative"
                   placeholder="Ingresa la edad" value="{{ old('years_old', $patients->years_old) }}">
           </div>
       </div> 
   </div>

    <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="date_birth">Fecha de Nacimiento</label>
               <input type="date" id='date_birth' name="date_birth" class="form-control form-control-alternative"
                  value="{{ old('date\_birth', isset($patient->date_birth) ? $patients->date_birth->format(Y-m-d) :'')}}">
           </div>
       </div>
   </div>

    <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
             <label for="gender">Género</label>
             <select name="gender" id="gender" class="form-control">
               <option value="" disabled>Seleccione el Género</option>
               <option value="Masculino" {{ old('gender', $patients->gender ?? '') == 'Masculino' ? 'selected' : '' }}>Masculino</option>
               <option value="Femenino" {{ old('gender', $patients->gender ?? '') == 'Femenino' ? 'selected' : '' }}>Femenino</option>
             </select>
           </div>
       </div>
    </div>

    <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="address">Dirección</label>
               <input type="text" id='address' name="address" class="form-control form-control-alternative"
                   placeholder="Ingrese su Dirección" value="{{ old('address', $patients->address) }}">
           </div>
       </div>
   </div>

   <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="phone">Teléfono</label>
               <input type="number" id='phone' name="phone" class="form-control form-control-alternative"
                   placeholder="Ingrese su Teléfono" value="{{ old('phone', $patients->phone) }}">
           </div>
       </div>
   </div>
   
   <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="identification_card">Cédula</label>
               <input type="text" id='identification_card' name="identification_card" class="form-control form-control-alternative"
                   placeholder="Ingresar la cédula del dentista" value="{{ old('identification_card', $patients->identification_card) }}">
           </div>
       </div>
   </div>
   
   <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="email">Correo Electrónico</label>
               <input type="text" id='email' name="email" class="form-control form-control-alternative"
                   placeholder="Ingrese su Correo" value="{{ old('email', $patients->email) }}">
           </div>
       </div>
   </div>
</div>


<hr class="my-4" />

<div class="pl-lg-4">
   <div class="form-group">
       <button type="submit" class="btn btn-primary">
           <i class="fas fa-save"></i> Guardar Paciente
       </button>
   </div>

</div>
