async function cargarContactos() {
  const mensajeDiv = document.getElementById('mensaje');
  try {
    const response = await fetch('../api/contactos.php');
    const data = await response.json();

    if (data.success) {
      const tbody = document.querySelector('#tablaContactos tbody');
      tbody.innerHTML = '';
      data.data.forEach(c => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${c.id}</td>
          <td>${c.nombre}</td>
          <td>${c.correo}</td>
          <td>${c.asunto}</td>
          <td>${c.mensaje}</td>
          <td>${c.tipo_consulta}</td>
          <td>${c.leido == 1 ? 'Sí' : 'No'}</td>
          <td>
            ${c.leido == 0 ? `<button class="btn btn-sm btn-success" onclick="marcarLeido(${c.id})">Marcar leído</button>` : ''}
          </td>
        `;
        tbody.appendChild(tr);
      });
    } else {
      mensajeDiv.textContent = data.message;
      mensajeDiv.className = 'alert alert-danger';
    }
  } catch (error) {
    mensajeDiv.textContent = 'Error al cargar contactos';
    mensajeDiv.className = 'alert alert-danger';
  }
}

async function marcarLeido(id) {
  try {
    const response = await fetch('../api/contacto_marcar_leido.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id })
    });
    const data = await response.json();
    if (data.success) {
      cargarContactos();
    } else {
      alert(data.message);
    }
  } catch (error) {
    alert('Error al marcar como leído');
  }
}

document.getElementById('logoutBtn').addEventListener('click', async () => {
  await fetch('../api/logout.php'); // lo creare ahora
  window.location.href = 'login.html';
});

cargarContactos();
