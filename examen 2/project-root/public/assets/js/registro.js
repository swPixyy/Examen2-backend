document.getElementById('registroForm').addEventListener('submit', async (e) => {
  e.preventDefault();

  const correo = document.getElementById('correo').value.trim();
  const password = document.getElementById('password').value.trim();

  const mensajeDiv = document.getElementById('mensaje');
  mensajeDiv.textContent = 'Procesando...';

  try {
    const response = await fetch('../api/registro.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ correo, password })
    });

    const data = await response.json();

    if (data.success) {
      mensajeDiv.textContent = data.message;
      mensajeDiv.className = 'alert alert-success';
    } else {
      mensajeDiv.textContent = data.message + (data.errors ? ' → ' + data.errors.join(', ') : '');
      mensajeDiv.className = 'alert alert-danger';
    }
  } catch (error) {
    mensajeDiv.textContent = 'Error de conexión con el servidor';
    mensajeDiv.className = 'alert alert-danger';
  }
});
