(function () {
  const form = document.getElementById('contactForm');
  const feedback = document.getElementById('feedback');

  function showMessage(type, text) {
    feedback.innerHTML = '';
    const div = document.createElement('div');
    div.className = `alert alert-${type}`;
    div.textContent = text;
    feedback.appendChild(div);
  }

  function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const payload = {
      nombre: form.nombre.value.trim(),
      correo: form.correo.value.trim(),
      asunto: form.asunto.value.trim(),
      mensaje: form.mensaje.value.trim(),
      tipo_consulta: form.tipo_consulta.value,
    };

    // Validaciones básicas en frontend (mejor UX)
    if (!payload.nombre || !payload.correo || !payload.asunto || !payload.mensaje) {
      showMessage('warning', 'Completa todos los campos.');
      return;
    }
    if (!isValidEmail(payload.correo)) {
      showMessage('warning', 'El correo no es válido.');
      return;
    }

    try {
      const res = await fetch('../api/contacto.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
      });

      const data = await res.json();

      if (!res.ok || !data.success) {
        const msg = data?.message || 'Error al enviar el formulario.';
        showMessage('danger', msg);
        return;
      }

      showMessage('success', data.message || 'Contacto registrado correctamente.');
      form.reset();
    } catch (err) {
      showMessage('danger', 'Error de conexión con el servidor.');
    }
  });
})();
