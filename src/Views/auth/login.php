<div class="row">
    <div class="col s12 m6 offset-m3">
        <div class="card">
            <div class="card-content">
                <h4 class="blue-text center">Iniciar Sesión</h4>

                <form method="POST" action="?controller=auth&action=doLogin">
                    
                    <div class="input-field">
                        <input type="email" name="email" required>
                        <label>Email</label>
                    </div>

                    <div class="input-field">
                        <input type="password" name="password" required>
                        <label>Contraseña</label>
                    </div>

                    <br>
                    <button class="btn blue darken-3 waves-effect" type="submit">
                        Entrar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
