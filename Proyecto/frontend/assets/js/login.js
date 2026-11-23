
document.addEventListener('DOMContentLoaded', () => {
    const formLogin = document.getElementById('formLoginMain');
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
});