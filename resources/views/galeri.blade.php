@extends('layouts.app')

@section('content')
    <!--Font Awesome CDN-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/galeri.css') }}">

    <h1 class="text-center"><b>Galeri Random</b></h1>
    <div class="container">
        <div class="slide">

            <div class="item" style="background-image: url(https://i.ibb.co/qCkd9jS/img1.jpg);">
                <div class="content"></div>
            </div>
            <div class="item" style="background-image: url(https://i.ibb.co/jrRb11q/img2.jpg);">
                <div class="content"></div>
            </div>
            <div class="item" style="background-image: url(https://i.ibb.co/NSwVv8D/img3.jpg);">
                <div class="content"></div>
            </div>
            <div class="item" style="background-image: url(https://i.ibb.co/Bq4Q0M8/img4.jpg);">
                <div class="content"></div>
            </div>
            <div class="item" style="background-image: url(https://i.ibb.co/jTQfmTq/img5.jpg);">
                <div class="content"></div>
            </div>
            <div class="item" style="background-image: url(https://i.ibb.co/RNkk6L0/img6.jpg);">
                <div class="content"></div>
            </div>

        </div>

        <div class="button">
            <button class="prev" aria-label="Previous Slide"><i class="fa-solid fa-arrow-left"></i></button>
            <button class="next" aria-label="Next Slide"><i class="fa-solid fa-arrow-right"></i></button>
        </div>

    </div>

    <script>
        const slideContainer = document.querySelector('.slide');
        const nextButton = document.querySelector('.next');
        const prevButton = document.querySelector('.prev');

        nextButton.addEventListener('click', () => {
            const items = slideContainer.querySelectorAll('.item');
            if (items.length > 0) {
                slideContainer.appendChild(items[0]); // Move first item to the end
            }
        });

        prevButton.addEventListener('click', () => {
            const items = slideContainer.querySelectorAll('.item');
            if (items.length > 0) {
                slideContainer.prepend(items[items.length - 1]); // Move last item to front
            }
        });
    </script>
@endsection

