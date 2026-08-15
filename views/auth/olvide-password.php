<h1 class="nombre-pagina">Olvide Password</h1>
<p class="descripcion-pagina">Restablecer tu Password escribiendo tu email</p>

<?php
include_once __DIR__ . "/../templates/alertas.php";
?>
<?php if ($error)
    return; ?>

<form action="/olvide" class="formulario" method="POST">
    <div class="campo">
        <label for="email">Email</label>
        <input type="email" id="email" placeholder="Tu Email" name="email" />
    </div>
    <input type="submit" class="boton" value="Enviar Instrucciones" />
</form>
<div class="acciones">
    <a href="/">¿Ya tienes una cuenta? Inicia Sesión</a>
    <a href="/crear-cuenta">¿Aún no tienes una cuenta? Crea una</a>
</div>