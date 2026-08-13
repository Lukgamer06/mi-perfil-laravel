<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Habilidades - Lucas Ardila</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/habilidades.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="navbar-brand">Lucas Ardila</div>
        <nav class="navbar-links">
            <a href="/perfil">Perfil</a>
            <a href="/perfil/intereses">Intereses</a>
            <a href="/perfil/habilidades" class="active">Habilidades</a>
            <a href="/perfil/metas">Metas</a>
        </nav>
    </header>

    <main class="container">
        <section class="card">
            <h1>Skills Técnicas</h1>
            <p class="subtitle">Herramientas y lenguajes con los que trabajo</p>
        </section>

        <section class="card">
            <div class="skill-item">
                <div class="skill-header">
                    <span>PostgreSQL</span>
                    <span>85%</span>
                </div>
                <div class="skill-bar">
                    <div class="skill-fill" style="width: 85%;"></div>
                </div>
            </div>

            <div class="skill-item">
                <div class="skill-header">
                    <span>Python</span>
                    <span>80%</span>
                </div>
                <div class="skill-bar">
                    <div class="skill-fill" style="width: 80%;"></div>
                </div>
            </div>

            <div class="skill-item">
                <div class="skill-header">
                    <span>Java</span>
                    <span>75%</span>
                </div>
                <div class="skill-bar">
                    <div class="skill-fill" style="width: 75%;"></div>
                </div>
            </div>

            <div class="skill-item">
                <div class="skill-header">
                    <span>Laravel <em>(aprendiendo)</em></span>
                    <span>40%</span>
                </div>
                <div class="skill-bar">
                    <div class="skill-fill skill-fill-learning" style="width: 40%;"></div>
                </div>
            </div>
        </section>

        <section class="cards-row">
            <div class="card tag-card">
                <span class="tag">PostgreSQL</span>
                <span class="tag">Python</span>
                <span class="tag">Java</span>
                <span class="tag tag-learning">Laravel</span>
            </div>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} Lucas Fernando Ardila Pimiento &middot; Taller Básico de Laravel &middot; UNAB</p>
    </footer>

</body>
</html>