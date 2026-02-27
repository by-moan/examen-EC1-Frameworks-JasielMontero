<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/@knadh/oat/oat.min.css">
    <link rel="stylesheet" href="./styles.css">
    <link rel="stylesheet" href="./CustomStyles.css">
    <script src="https://unpkg.com/@knadh/oat/oat.min.js" defer></script>
    <title>@yield("title")</title>
</head>
<body>
    @csrf
    <section class="head">
            @yield("headerContent")
        </section>
    <section class="container">
        <section class="navbar">
            @yield("navbar")
        </section>
        <section class="content">
            @yield("mainContent")
        </section>
        <section class="footer">
            @yield("footerContent")
        </section>
        <div class="copyright">Jasiel Montero - Todos los derechos reservados</div>
    </section>
</body>
</html>