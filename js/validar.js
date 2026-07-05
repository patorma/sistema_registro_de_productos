$("#formProducto").on("submit", function (e) {
  e.preventDefault();

  let hasError = false;

  const codigo_producto = $("#codigo").val().trim();
  const nombre = $("#nombre_producto").val().trim();
  const precio = $("#precio").val().trim();
  const descripcion = $("#descripcion").val().trim();
  const materialesSeleccionados = $(
    '#materiales input[type="checkbox"]:checked',
  ).length;

  const letrasNumeros =/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z0-9]{5,15}$/;
  const patronPrecio = /^\d+(\.\d{1,2})?$/;

  if (
    codigo_producto === "" ||
    nombre === "" ||
    precio === "" ||
    descripcion === ""
  ) {
    alert("Todos los campos son obligatorios.");
    hasError = true;
  } else if (!letrasNumeros.test(codigo_producto)) {
    alert(
      "El código debe tener entre 5 y 15 caracteres. Además tener letras y números",
    );
    hasError = true;
  } else if (nombre.length < 2 || nombre.length > 50) {
    alert("El nombre del producto debe tener entre 2 y 50 caracteres.");
    hasError = true;
  } else if (!patronPrecio.test(precio)) {
    alert("El precio debe ser un número válido. Ejemplo: 100 o 100.50");
    hasError = true;
  } else if (materialesSeleccionados < 2) {
    alert("Debe seleccionar al menos dos materiales.");
    hasError = true;
  } else if (descripcion.length < 10 || descripcion.length > 1000) {
    alert("La descripción debe tener entre 10 y 1000 caracteres.");
    hasError = true;
  }
  if (hasError) return; // si hay error se detiene

  $.ajax({
    url: "buscarProducto.php",
    method: "POST",
    data: { codigo: $("#codigo").val() },
    dataType: "html",
    success: function (response) {
      $("#resultado").html(response);
      if (response.includes("existe")) {
        console.log(response);
        alert(
          "El código del producto ya existe. Por favor, elija otro código.",
        );
      } else {
        $.ajax({
          url: "insertarProducto.php",
          method: "POST",
          data: $("#formProducto").serialize(),
          dataType: "json",
          success: function (response) {
            if(response.estado == "ok"){
                alert(response.mensaje)
                 $("#formProducto")[0].reset();
            } else {
                alert(response.mensaje)
            }
            //$("#resultado").html(response);
           
            // alert("Producto creado correctamente");
            // window.location.href = "http://localhost:8005/index.php";
          },
          error: function (xhr, status, error) {
            console.log("Error AJAX:", error);

            $("#resultado").html(
              '<span style="color:red">Error en la petición AJAX</span>',
            );
          },
        });
      }
    },
    error: function () {
      alert("Error al verificar el código del producto.");
    },
  });
});
