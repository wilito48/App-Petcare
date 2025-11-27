<div class="form-group mb-3">
  <label for="estado">Estado</label>
  <select name="estado" id="estado" class="form-control">
    <option value="pendiente" @selected($adoption->estado === 'pendiente')>Pendiente</option>
    <option value="aprobada" @selected($adoption->estado === 'aprobada')>Aprobada</option>
    <option value="rechazada" @selected($adoption->estado === 'rechazada')>Rechazada</option>
  </select>
</div>

<div class="form-group mb-3">
  <label for="notas">Notas</label>
  <textarea name="notas" id="notas" class="form-control" rows="3">{{ old('notas', $adoption->notas) }}</textarea>
</div>
