<div class="pl-lg-4">


    <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="name">Nombre Completo</label>
               <input type="text" id='name' name="name" class="form-control form-control-alternative"
                   placeholder="Ingresar nombre del tratamiento" value="{{ old('name', $treatments->name) }}">
           </div>
       </div>
   </div>

    <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="description">Descripciòn</label>
               <input type="text" id='description' name="description" class="form-control form-control-alternative"
                   placeholder="Ingresar descripciòn del tratamiento" value="{{ old('description', $treatments->description) }}">
           </div>
       </div>
   </div>

   <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="cost">Costo</label>
               <input type="number" id='cost' name="cost" class="form-control form-control-alternative"
                   placeholder="Ingrese el costo" value="{{ old('cost', $treatments->cost) }}">
           </div>
       </div>
   </div>

   <div class="row">
       <div class="col-lg-6">
           <div class="form-group">
               <label class="form-control-label" for="specialty">Especialidad</label>
               <input type="text" id='specialty' name="specialty" class="form-control form-control-alternative"
                   placeholder="Ingresar especialidad del Dentista" value="{{ old('specialty', $treatments->specialty) }}">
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
                   <option value="{{$dentist->id}}" @selected(old ('dentist_id', $treatments->dentist_id) == $dentist->id )>
                       {{$dentist->name}}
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
           <i class="fas fa-save"></i> Guardar tratamiento
       </button>
