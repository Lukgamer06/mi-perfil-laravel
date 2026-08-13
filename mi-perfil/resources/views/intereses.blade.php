<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Intereses - Lucas Ardila</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/intereses.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="navbar-brand">Lucas Ardila</div>
        <nav class="navbar-links">
            <a href="/perfil">Perfil</a>
            <a href="/perfil/intereses" class="active">Intereses</a>
            <a href="/perfil/habilidades">Habilidades</a>
            <a href="/perfil/metas">Metas</a>
        </nav>
    </header>

    <main class="container">
        <section class="card">
            <h1>Pasatiempos y Gustos</h1>
            <p class="subtitle">Lo que me apasiona fuera (y dentro) del código</p>
        </section>

        <section class="cards-row">
            <div class="card interest-card">
                <div class="interest-icon">💻</div>
                <h3>Programación</h3>
                <p>Disfruto resolver problemas escribiendo código, aprender nuevos lenguajes y frameworks,
                y construir proyectos que van desde pequeños scripts hasta aplicaciones completas.</p>
            </div>

            <div class="card interest-card">
                <div class="interest-icon">🤖</div>
                <h3>Inteligencia Artificial</h3>
                <p>Me fascina entender cómo funcionan los modelos de IA y experimentar con ellos.
                Es el área en la que quiero especializarme y dejar huella profesionalmente.</p>
            </div>

            <div class="card interest-card">
                <div class="interest-icon">🏓</div>
                <h3>Tenis de Mesa</h3>
                <p>Fuera de la pantalla, el tenis de mesa es mi forma favorita de despejar la mente,
                competir sanamente y mantenerme activo.</p>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} Lucas Fernando Ardila Pimiento &middot; Taller Básico de Laravel &middot; UNAB</p>
    </footer>

</body>
</html>