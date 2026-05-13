<?php include $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/Alumnos/templates_alumnos/cabecera.php'; ?>
    
    <a>Chat General de Tutorías</a>

    <div id="chat-box" class="chat-box"></div>

    <form id="form-chat" class="mensaje">
        <input type="hidden" name="nombre" value="<?php echo $_SESSION['alumno']; ?>">
        <textarea class="message" name="mensaje" placeholder="Escribe tu mensaje..." required></textarea>
        <button class="enviar" type="submit">Enviar</button>
    </form>

    <script>
        // Cargar mensajes cada 3 segundos
        setInterval(() => {
            fetch('cargar_mensajes.php')
                .then(res => res.text())
                .then(data => {
                    document.getElementById('chat-box').innerHTML = data;
                    document.getElementById('chat-box').scrollTop = document.getElementById('chat-box').scrollHeight;
                });
        }, 3000);

        // Enviar mensaje
        document.getElementById('form-chat').addEventListener('submit', function(e) {
            e.preventDefault();
            fetch('guardar_mensaje.php', {
                method: 'POST',
                body: new FormData(this)
            }).then(() => {
                this.reset();
            });
        });
    </script>
    
<?php include $_SERVER['DOCUMENT_ROOT'] . '/Tutorias/Alumnos/templates_alumnos/pie.php'; ?>
