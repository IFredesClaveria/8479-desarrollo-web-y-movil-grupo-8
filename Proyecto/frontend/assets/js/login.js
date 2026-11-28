
document.addEventListener('DOMContentLoaded', () => {
    const formLogin = document.getElementById('formLoginMain');
    const formRegistro = document.getElemntById('formRegistroMain');
    const alertContainer = document.getElementById('alertContainer');

    if(formLogin) {
        formLogin.addEventListener('submit', async function(e) {
            e.preventDefault(); // Detener el envío tradicional del navegador

            const email = document.getElementById('emailLogin').value.trim();
            const password = document.getElementById('passLogin').value.trim();

            try {
                //Petición al API Gateway (puerto 8000)
                const response = await fetch(`${API_BASE_URL}/clients/login`, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({email: email, password: password})
                });

                const result = await response.json();

                if(response.ok) {
                    const userData = result.data || result;
                    const {access_token, nombre, rol} = userData;

                    // Alerta de éxito
                    if(alertContainer){
                        alertContainer.innerHTML = `
                            <div class="alert laert-success alert-dismissible fade show shadow-sm borde-0 mb-4" role="alert">
                                <i class="bi bi-check-circle-fill me-2 fs-5"></i> ¡Bienvenido/a, ${result.data.nombre}! Redirigiendo...
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `;
                    }

                    // Guardar credenciales y token JWT en localStorage
                    localStorage.setItem('access_token', access_token);
                    localStorage.setItem('user_name', nombre);
                    localStorage.setItem('user_role', rol);

                    setTimeout(() => {
                        if(result.data.rol === 'admin') {
                        window.location.href = 'admin/index.php';
                        } else {
                        window.location.href = 'index.php';
                        }
                    }, 1500);

                } else{
                    // Alerta de error de credenciales incorrectas
                    const errorMsg = result.detail || result.message || 'Credenciales incorrectas';
                    if (alertContainer) {
                        alertContainer.innerHTML = `
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i> Error de ingreso: ${errorMsg}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        `;
                    }
                }
            } catch (error){
                console.error('Error al conectar con el Gateway:', error);
                if (alertContainer) {
                    alertContainer.innerHTML = `
                    <div role="alert">
                        <i></i> No se pudo conectar con el servidor backend (http://localhost:8000). Revisa Docker.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    `;
                }
            }
        });
    }

    if(formRegistro) {
        formRegistro.addEventListener('submit', async function(e) {
            e.preventDefault();

            const nombre = document.getElementById('nombreReg').value.trim();
            const rut = document.getElementById('rutReg').value.trim();
            const email = document.getElementById('emailReg').value.trim();
            const telefono = document.getElementById('telefonoReg').value.trim();
            const comuna = document.getElementById('comunaReg').value;
            const direccion = document.getElementById('direccionReg').value.trim();
            const pass1 = document.getElementById('pass1Reg').value;
            const pass2 = document.getElementById('pass2Reg').value;

            if(pass1 !== pass2) {
                if(alertContainer) {
                    alertContainer.innerHTML = `
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i> Las contraseñas no coinciden. Inténtalo de nuevo.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `;
                }
                return;
            }

            try {
                const response = await fetch(`${API_BASE_URL}/clients/register`, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        rut: rut,
                        nombre: nombre,
                        email: email,
                        telefono: telefono,
                        comuna: comuna,
                        direccion: direccion,
                        password: pass1
                    })
                });

                const result = await response.json();

                if(response.ok) {
                     if (alertContainer) {
                        alertContainer.innerHTML = `
                            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                                <i class="bi bi-check-circle-fill me-2 fs-5"></i> ¡Registro completado con éxito, ${nombre}! Tu cuenta ha sido creada en MongoDB. Ahora puedes iniciar sesión.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `;
                    }
                    formRegistro.reset();
                } else {
                    const errorMsg = result.detail || result.message || 'Error al registrar cliente';
                    if (alertContainer) {
                        alertContainer.innerHTML = `
                            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i> Error de registro: ${errorMsg}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `;
                    }
                }
            } catch(error) {
                console.error('Error al conectar con el Gateway:', error);
                if (alertContainer) {
                    alertContainer.innerHTML = `
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i> No se pudo conectar con el servidor backend (http://localhost:8000). Revisa Docker.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `;
                }
            }
        });
    }
});