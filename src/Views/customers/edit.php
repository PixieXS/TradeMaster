<h2 style="font-size: 28px; font-weight:700; margin-bottom: 25px;">
    Editar Cliente
</h2>

<div style="
        background:white;
        padding:25px;
        border-radius:10px;
        box-shadow:0 2px 8px rgba(0,0,0,0.1);
        max-width:650px;
    ">

    <form method="POST" action="?controller=customer&action=update">
        <input type="hidden" name="id" value="<?= htmlspecialchars($customer['id']); ?>">

        <div style="margin-bottom:20px;">
            <label for="name" style="font-weight:600; display:block; margin-bottom:6px;">Nombre</label>
            <input 
                type="text" 
                name="name" 
                id="name"
                value="<?= htmlspecialchars($customer['name']); ?>" 
                required
                style="
                    width:100%;
                    padding:12px;
                    border:1px solid #ccc;
                    border-radius:6px;
                    font-size:15px;
                "
            >
        </div>

        <div style="margin-bottom:20px;">
            <label for="email" style="font-weight:600; display:block; margin-bottom:6px;">Email</label>
            <input 
                type="email" 
                name="email" 
                id="email"
                value="<?= htmlspecialchars($customer['email']); ?>"
                style="
                    width:100%;
                    padding:12px;
                    border:1px solid #ccc;
                    border-radius:6px;
                    font-size:15px;
                "
            >
        </div>

        <div style="margin-bottom:20px;">
            <label for="phone" style="font-weight:600; display:block; margin-bottom:6px;">Teléfono</label>
            <input 
                type="text" 
                name="phone" 
                id="phone"
                value="<?= htmlspecialchars($customer['phone']); ?>"
                style="
                    width:100%;
                    padding:12px;
                    border:1px solid #ccc;
                    border-radius:6px;
                    font-size:15px;
                "
            >
        </div>

        <div style="margin-bottom:20px;">
            <label for="address" style="font-weight:600; display:block; margin-bottom:6px;">Dirección</label>
            <textarea 
                name="address"
                id="address"
                style="
                    width:100%;
                    padding:12px;
                    border:1px solid #ccc;
                    border-radius:6px;
                    font-size:15px;
                    height:100px;
                "
            ><?= htmlspecialchars($customer['address']); ?></textarea>
        </div>

        <div style="margin-top:25px;">
            <button 
                class="btn blue darken-2" 
                type="submit"
                style="padding:10px 20px; font-weight:600; border-radius:6px;"
            >
                Guardar Cambios
            </button>

            <a href="?controller=customer&action=index" 
               style="
                    margin-left:18px;
                    font-weight:600;
                    color:#555;
                    text-decoration:none;
               ">
                ← Volver al listado
            </a>
        </div>

    </form>

</div>
