<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? "Zegen Solusi Mandiri" }}</title>
    @vite(['resources/scss/app.scss', 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navigation-user">
        <div class="left">
            <img src="{{ asset('images/zegen-logo.png') }}" alt="Logo Zegen Solusi Mandiri">
        </div>

        <div class="right">
            <a href="#homepage">Home</a>
            <a href="#about">About</a>
            <a href="#products">Products</a>
            <a href="#services">Services</a>
            <a href="#contact">Contact</a>
        </div>
    </nav>
</body>
