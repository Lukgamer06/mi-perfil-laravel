<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Metas - Lucas Ardila</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/metas.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="navbar-brand">Lucas Ardila</div>
        <nav class="navbar-links">
            <a href="/perfil">Perfil</a>
            <a href="/perfil/intereses">Intereses</a>
            <a href="/perfil/habilidades">Habilidades</a>
            <a href="/perfil/metas" class="active">Metas</a>
        </nav>
    </header>

    <main class="container">
        <section class="card">
            <h1>Objetivos Profesionales</h1>
            <p class="subtitle">Hacia dónde quiero llegar</p>
        </section>

        <section class="card goal-card">
            <div class="goal-icon">🚀</div>
            <div>
                <h2>Ser reconocido por la creación de un modelo de inteligencia artificial</h2>
                <p>
                    Mi meta principal es dejar una huella en el campo de la inteligencia artificial,
                    desarrollando un modelo propio que aporte valor real y sea reconocido dentro de la
                    comunidad tecnológica. Para lograrlo, estoy fortaleciendo mis bases en programación,
                    bases de datos y desarrollo de software mientras avanzo en mi carrera.
                </p>
            </div>
        </section>

        <section class="cards-row">
            <div class="card timeline-card">
                <div class="timeline-dot"></div>
                <h3>Corto plazo</h3>
                <p>Consolidar mis conocimientos en Python, Java y desarrollo backend con Laravel.</p>
            </div>
            <div class="card timeline-card">
                <div class="timeline-dot"></div>
                <h3>Mediano plazo</h3>
                <p>Profundizar en machine learning y participar en proyectos reales de IA.</p>
            </div>
            <div class="card timeline-card">
                <div class="timeline-dot"></div>
                <h3>Largo plazo</h3>
                <p>Crear y publicar un modelo de inteligencia artificial propio y reconocido.</p>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} Lucas Fernando Ardila Pimiento &middot; Taller Básico de Laravel &middot; UNAB</p>
    </footer>

</body>
</html>