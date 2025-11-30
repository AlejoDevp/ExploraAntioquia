<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Error de ingreso</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
  <script>
    Swal.fire({
      icon: 'error',
      title: 'Credenciales inválidas',
      text: 'Usuario o contraseña incorrectos',
      confirmButtonText: 'Volver'
    }).then(() => {
      window.location = "../adminPanel/index.html";
    });
  </script>

</body>
</html>
