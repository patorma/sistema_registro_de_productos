//se obtiene el valor de la bodega seleccionada para buscar las sucursales asociadas
document.getElementById('bodega_id').addEventListener('change',function(){
   let bodegaId = this.value;
   fetch('sucursales/sucursales.php?bodega_id=' + bodegaId)
   .then(res => res.json())
   .then(data => {
      let sucursalSelect = document.getElementById('sucursal_id');
      sucursalSelect.innerHTML = '<option value=""></option>';
      data.forEach(sucursal =>{
       sucursalSelect.innerHTML += `<option value="${sucursal.id_sucursal}">${sucursal.nombre_sucursal}</option>`
      });
   });
});