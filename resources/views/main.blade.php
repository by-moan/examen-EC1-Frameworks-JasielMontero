@extends("layout.mainLayout")

@section("title", "Examen EC1")

@section("navbar")
<nav aria-label="Breadcrumb">
    <ol class="unstyled hstack" style="font-size: var(--text-7)">
        <li><a href="#breadcrumbs" class="unstyled">Sobre nosotros</a></li>
        <li aria-hidden="true">/</li>
        <li><a href="#breadcrumbs" class="unstyled">contactanos</a></li>
        <li aria-hidden="true">/</li>
        <li><a href="#breadcrumbs" class="unstyled">más información</a></li>
    </ol>
</nav>
@endsection

@section("headerContent")
<img src="./logo.png"> <div class="boldFont">Lugar sin nombre</div>
@endsection

@section("mainContent")
<div>
    Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem, inventore nisi odio recusandae veritatis perspiciatis similique dolore commodi sunt unde harum rem quos itaque. Ut tempora ipsam asperiores illum velit?
</div>

<br>
<details>
    <summary>Detalle 1</summary>
    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolor eligendi, molestiae consectetur, veniam vero similique delectus quos, autem officia soluta aut! Commodi et quis tenetur! Blanditiis modi unde amet rerum!</p>
</details>
<details>
    <summary>Detalle 2</summary>
    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolor eligendi, molestiae consectetur, veniam vero similique delectus quos, autem officia soluta aut! Commodi et quis tenetur! Blanditiis modi unde amet rerum!</p>
</details>
<details>
    <summary>Detalle 3</summary>
    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolor eligendi, molestiae consectetur, veniam vero similique delectus quos, autem officia soluta aut! Commodi et quis tenetur! Blanditiis modi unde amet rerum!</p>
</details>
<details>
    <summary>Detalle 4</summary>
    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolor eligendi, molestiae consectetur, veniam vero similique delectus quos, autem officia soluta aut! Commodi et quis tenetur! Blanditiis modi unde amet rerum!</p>
</details>

<br>

<section class="cards">
    <infocard>
        <img src="./placehld.png" alt="">
        <info>
            <h3>Lorem ipsum dolor</h3>
            <h4>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolor eligendi</h4>
        </info>
    </infocard>
    <infocard>
        <img src="./placehld.png" alt="">
        <info>
            <h3>Lorem ipsum dolor</h3>
            <h4>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolor eligendi</h4>
        </info>
    </infocard>
    <infocard>
        <img src="./placehld.png" alt="">
        <info>
            <h3>Lorem ipsum dolor</h3>
            <h4>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolor eligendi</h4>
        </info>
    </infocard>
    <infocard>
        <img src="./placehld.png" alt="">
        <info>
            <h3>Lorem ipsum dolor</h3>
            <h4>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolor eligendi</h4>
        </info>
    </infocard>
</section>
@endsection


@section("footerContent")
<section class="socialmedia">
    <h4>Redes sociales:</h4>
    <ul>
        <li>Youtube</li>
        <li>Twitter (Formalmente X)</li>
        <li>Facebook</li>
    </ul>
</section>
<section class="section2">
    <h4>Dirección:</h4>
    <ul>
        <li>Example Road 123</li>
        <li>Mexico, Estado #12345</li>
        <li>Email: jasielmontero2004@gmail.com</li>
    </ul>
</section>
<section class="section3"></section>
@endsection