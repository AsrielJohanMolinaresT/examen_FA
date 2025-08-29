<div class="pl-lg-4">


   <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="name">Nombre Completo</label>
               <input type="text" id='name' name="name" class="form-control form-control-alternative"
                   placeholder="Ingresar nombre del Dentista" value="{{ old('name', $dentists->name) }}">
           </div>
       </div>
   </div>

   <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="years_old">Edad</label>
               <input type="number" id='years_old' name="years_old" class="form-control form-control-alternative"
                   placeholder="Ingresa la edad" value="{{ old('years_old', $dentists->years_old) }}">
           </div>
       </div> 
   </div>

   <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="specialty">Especialidad</label>
               <input type="text" id='specialty' name="specialty" class="form-control form-control-alternative"
                   placeholder="Ingresar especialidad del Dentista" value="{{ old('specialty', $dentists->specialty) }}">
           </div>
       </div>
   </div>

   <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="phone">Teléfono</label>
               <input type="number" id='phone' name="phone" class="form-control form-control-alternative"
                   placeholder="Ingrese su Teléfono" value="{{ old('phone', $dentists->phone) }}">
           </div>
       </div>
   </div>
   
   <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="identification_card">Cédula</label>
               <input type="text" id='identification_card' name="identification_card" class="form-control form-control-alternative"
                   placeholder="Ingresar la cédula del dentista" value="{{ old('identification_card', $dentists->identification_card) }}">
           </div>
       </div>
   </div>
   
   <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="email">Correo Electrónico</label>
               <input type="text" id='email' name="email" class="form-control form-control-alternative"
                   placeholder="Ingrese su Correo" value="{{ old('email', $dentists->email) }}">
           </div>
       </div>
   </div>
   
    <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="address">Dirección</label>
               <input type="text" id='address' name="address" class="form-control form-control-alternative"
                   placeholder="Ingrese su Dirección" value="{{ old('address', $dentists->address) }}">
           </div>
       </div>
   </div>
</div>


<hr class="my-4" />

<div class="pl-lg-4">
   <div class="form-group">
       <button type="submit" class="btn btn-primary">
           <i class="fas fa-save"></i> Guardar Dentista
       </button>
   </div>

</div>

