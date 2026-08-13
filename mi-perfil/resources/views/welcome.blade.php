<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil - Lucas Ardila</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/perfil.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="navbar-brand">Lucas Ardila</div>
        <nav class="navbar-links">
            <a href="/perfil" class="active">Perfil</a>
            <a href="/perfil/intereses">Intereses</a>
            <a href="/perfil/habilidades">Habilidades</a>
            <a href="/perfil/metas">Metas</a>
        </nav>
    </header>

    <main class="container">
        <section class="card hero">
            <div class="avatar">LA</div>
            <div>
                <h1>Lucas Fernando Ardila Pimiento</h1>
                <p class="subtitle">Estudiante de Ingeniería &middot; 6to Semestre</p>
                <p class="subtitle">Universidad Autónoma de Bucaramanga</p>
            </div>
        </section>

        <section class="card">
            <h2>Sobre mí</h2>
            <p>
                Soy estudiante de sexto semestre, actualmente en formación como desarrollador backend.
                Me apasiona la programación y la inteligencia artificial, y estoy construyendo mi camino
                hacia convertirme en un desarrollador reconocido en el mundo de la IA.
            </p>
        </section>

        <section class="card info-grid">
            <div class="info-item">
                <span class="info-label">Nombre completo</span>
                <span class="info-value">Lucas Fernando Ardila Pimiento</span>
            </div>
            <div class="info-item">
                <span class="info-label">Semestre</span>
                <span class="info-value">6to Semestre</span>
            </div>
            <div class="info-item">
                <span class="info-label">Universidad</span>
                <span class="info-value">UNAB</span>
            </div>
            <div class="info-item">
                <span class="info-label">Área de interés</span>
                <span class="info-value">Inteligencia Artificial</span>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} Lucas Fernando Ardila Pimiento &middot; Taller Básico de Laravel &middot; UNAB</p>
    </footer>

</body>
</html>