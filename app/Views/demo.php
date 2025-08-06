<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>Swiper demo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />

  <style>
    html,
    body {
      position: relative;
      height: 100%;
    }

    body {
      background: #eee;
      font-family: Helvetica Neue, Helvetica, Arial, sans-serif;
      font-size: 14px;
      color: #000;
      margin: 0;
      padding: 0;
    }

    swiper-container {
      width: 100%;
      height: 100%;
    }

    swiper-slide {
      text-align: center;
      font-size: 18px;
      background: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    swiper-slide img {
      display: block;
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
  </style>
</head>

<body>

  <swiper-container class="mySwiper " pagination="true">
    <swiper-slide>
        <img class="lg:block hidden" src="./assets/img/banner/moople-banner-view-1.jpg" alt="" width="100%" height="100%">
    </swiper-slide>
    <swiper-slide>
        <img class="lg:block hidden" src="./assets/img/banner/moople-banner-view-1.jpg" alt="" width="100%" height="100%">
    </swiper-slide>
    <swiper-slide>
        <img class="lg:block hidden" src="./assets/img/banner/moople-banner-view-1.jpg" alt="" width="100%" height="100%">
    </swiper-slide>
    <swiper-slide>
        <img class="lg:block hidden" src="./assets/img/banner/moople-banner-view-1.jpg" alt="" width="100%" height="100%">
    </swiper-slide>
  </swiper-container>

  <swiper-container class="mySwiper " pagination="true" slides-per-view="4" slides-per-view="auto" centered-slides="true">
    <swiper-slide>
        <img class="lg:block hidden" src="./assets/img/banner/moople-banner-view-1.jpg" alt="" width="100%" height="100%">
    </swiper-slide>
    <swiper-slide>
        <img class="lg:block hidden" src="./assets/img/banner/moople-banner-view-1.jpg" alt="" width="100%" height="100%">
    </swiper-slide>
    <swiper-slide>
        <img class="lg:block hidden" src="./assets/img/banner/moople-banner-view-1.jpg" alt="" width="100%" height="100%">
    </swiper-slide>
    <swiper-slide>
        <img class="lg:block hidden" src="./assets/img/banner/moople-banner-view-1.jpg" alt="" width="100%" height="100%">
    </swiper-slide>
  </swiper-container>

  <div>
    hello
  </div>

  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-element-bundle.min.js"></script>
</body>

</html>
