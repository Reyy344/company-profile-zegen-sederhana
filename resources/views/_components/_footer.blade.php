<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/scss/app.scss', 'resources/css/app.css', 'resources/js/app.js'])
</head>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-left">
            <img src="{{ asset('images/zegen-logo.png') }}" alt="ZSM Logo" class="logo">
            <p class="company-name">PT Zegen Solusi Mandiri</p>

            <div class="socials">
                <a href="#"><img src="{{ asset("icons/LinkedIn.svg") }}" alt="LinkedIn"></a>
                <a href="#"><img src="{{ asset("icons/Instagram.svg") }}" alt="LinkedIn"></a>
            </div>
        </div>

        <div class="footer-middle">
            <h4>Our Office</h4>
            <p>
                Komplek Alam Sutera, Cluster<br>
                Alam Sutera Woodlake 05, No. 10<br>
                Pinang Tangerang, 15143.
            </p>

            <h4>Contact Us</h4>
            <p>Email: info@zegen.id</p>
        </div>

        <div class="footer-right">
            <h4>Site Map</h4>
            <ul>
                <li><a href="#homepage">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#products">Products</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </div>

    <div class="footer-bottom">
        © 2026 PT Zegen Solusi Mandiri. All rights reserved.
    </div>
</footer>
<button id="scrollTopBtn" class="scroll-top">
    <img src="{{ asset("icons/Arrow-up.svg") }}" alt="Arrow Up">
</button>

<script>
    const scrollTopBtn = document.getElementById("scrollTopBtn");

    window.addEventListener("scroll", () => {
        if (window.scrollY > 300) {
            scrollTopBtn.classList.add("show");
        } else {
            scrollTopBtn.classList.remove("show");
        }
    });

    scrollTopBtn.addEventListener("click", () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });
</script>
