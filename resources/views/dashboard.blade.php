@include('_components._header', ['title' => 'Dashboard'])

<div class="dashboard-content">
    <section class="main-dashboard reveal" id="homepage">
        <div class="left-db">
            <h1>Hello, welcome to ZEGEN</h1>
            <p>At Zegen, we bring integrity <br> to every project.</p>
            <a href="#" class="learn-more">Learn More</a>
        </div>
        <div class="right-db">
            <div class="linkedin">
                <img src="{{ asset("icons/LinkedIn.svg") }}" alt="">
            </div>
            <div class="instagram">
                <img src="{{ asset("icons/Instagram.svg") }}" alt="">
            </div>
        </div>
    </section>

    <section class="know-more reveal" id="about">
        <div class="left-1">
            <h3>Get to know more <br>about us</h3>
        </div>
        <div class="right-1">
            <p>PT Zegen Solusi Mandiri, or just Zegen, has totally rocked it as a top-notch software developer in Indonesia. We’re all about hooking you up with the latest and greatest tech that’s tailor-made to fit your needs, all without breaking the bank. Zegen’s crew of tech wizards is always pumped to cater to your needs in this ever-changing industry. We’ve got the perfect fixes to match whatever you’re asking for, and they do it like pros.</p>
        </div>
    </section>

    <section class="products reveal" id="products">
        <h3>Our Products</h3>
        <p>Our product as software developer offerings include a wide range of solutions to meet diverse needs and requirements.</p>

        <div class="product-list">
            <div class="product-1">
                <img src="{{ asset('images/img-1.png') }}" alt="Product 1">
                <img src="{{ asset('images/img-2.png') }}" alt="Product 2">
                <img src="{{ asset('images/img-3.png') }}" alt="Product 3">
            </div>
            <div class="product-2">
                <img src="{{ asset('images/img-4.png') }}" alt="Product 4">
                <img src="{{ asset('images/img-5.png') }}" alt="Product 5">
                <img src="{{ asset('images/img-6.png') }}" alt="Product 6">
            </div>
        </div>
    </section>

    <section class="service reveal" id="services">
        <div class="left1">
            <h2>50+</h2>
            <label>Successful Projects</label>
            <p>Our clients describe us as a product team
that creates amazing mobile apps and websites with fast time to market.</p>
        </div>
        <div class="mid1">
            <h2>30</h2>
            <label>Satisfied Clients</label>
            <p>Ensuring client satisfaction is at the core of our business ethos. We believe that a delighted client not only validates our
               efforts but also propels our growth.
            </p>
        </div>
        <div class="right1">
            <h2>50+</h2>
            <label>Employee</label>
            <p>Together, we create a dynamic work environment where every individual’s contributions are celebrated and
               recognized. Our team is the key to our continued growth and achievement.
            </p>
        </div>
    </section>

    <section class="contact reveal" id="contact">
    <div class="contact1">
        <div class="left-c">
            <h2>Get in touch with us!</h2>
            <label>Drop your question here, if you want to know more about us</label>
        </div>
        <div class="right-c">
            <p>Name</p>
            <input type="text" placeholder="Enter your name"></input>
            <p>Email</p>
            <input type="mail" placeholder="Enter your Email"></input>
            <p>Message</p>
            <textarea type="text" placeholder="Your Message"></textarea>

            <button type="">Submit</button>
        </div>
    </div>
    </section>
</div>

@include('_components._footer')
