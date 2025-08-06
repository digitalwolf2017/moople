<?php include('header.php') ?>


<main>
    <section class="bg-[url('assets/img/banner/banner-landing.jpg')] bg-cover bg-center h-[700px] py-[50px]">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap">
                <div class="w-[100%] lg:w-[60%] px-2 flex justify-end flex-col">
                    <div class="pt-[120px] pb-6 lg:pb-[50px]">
                        <h1
                            class="text-[25px] lg:text-[50px] text-[#FFF] font-semibold leading-[30px] lg:leading-[50px]">
                            Best institute for <br />
                            <span class="text-[#F08A31]">Digital Arts</span> & <span
                                class="text-[#F08A31]">Animation</span>
                        </h1>
                    </div>
                </div>
                <div class="w-[100%] lg:w-[40%] px-2 flex justify-end flex-col lg:pt-[180px]">
                    <?php include('components/centres-form') ?>
                </div>
            </div>
        </div>
    </section>
    <section class="pt-[210px] lg:pt-6 lg:py-6">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap gap-y-5">
                <div class="w-full lg:w-[45%] px-3 ">
                    <div class="p-4 relative">
                        <img class="rounded-lg" src="./assets/img/centres/centres-about-course.jpg" alt="" width="100%"
                            height="100%">
                        <div class="absolute z-2 -bottom-0 right-0">
                            <button
                                class="bg-gradient-to-b from-[#F08A31] to-[#B5341D] text-center px-10 py-6 rounded-lg font-semibold text-white leading-[17px]">
                                <img class="block mx-auto" src="./assets/icons/prospectus.png" alt="" width="50"
                                    height="100%">
                                Download <br />Prospectus
                            </button>
                        </div>
                    </div>
                </div>
                <div class="w-full lg:w-[55%] px-3 ">
                    <div class="py-6">
                        <div class="">
                            <h2 class="text-white text-[20px] lg:text-[35px] font-semibold ">Welcome to Moople Baguiati
                            </h2>
                            <p class="text-[#fff] text-[18px]">Discover a world of visual communication with our
                                extensive course offerings</p>
                        </div>
                        <div class="text-white mt-5">
                            <div>
                                <p class="text-white text-[16px] mb-3">
                                    Moople is the pioneer in redefining the concept of multimedia education through its
                                    21+ centres across India and growing. We provide courses in 2D and 3D Animation,
                                    Graphics, Motion Graphics, Video Editing, UI/UX & Web Design, Visual Effects (VFX),
                                    and Game Art Design.
                                </p>

                                <p class="text-white text-[16px]">
                                    Our advanced infrastructure fosters creativity and innovation. Our production studio
                                    Hi-Tech Animation, helps create industry-relevant curriculum which ensures that
                                    students secure placements in top companies nationwide.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-y-3 mt-5">
                                <div class="w-full lg:w-[50%] flex items-center gap-x-2">
                                    <img src="./assets/icons/check-circle.png" alt="" width="20" height="20">
                                    <p>Industry-Seasoned Faculty</p>
                                </div>
                                <div class="w-full lg:w-[50%] flex items-center gap-x-2">
                                    <img src="./assets/icons/check-circle.png" alt="" width="20" height="20">
                                    <p>AI Integrated Educational Framework</p>
                                </div>
                                <div class="w-full lg:w-[50%] flex items-center gap-x-2">
                                    <img src="./assets/icons/check-circle.png" alt="" width="20" height="20">
                                    <p>Production Studio-Developed Curriculum</p>
                                </div>
                                <div class="w-full lg:w-[50%] flex items-center gap-x-2">
                                    <img src="./assets/icons/check-circle.png" alt="" width="20" height="20">
                                    <p>Cutting-Edge Infrastructure</p>
                                </div>
                                <div class="w-full lg:w-[50%] flex items-center gap-x-2">
                                    <img src="./assets/icons/check-circle.png" alt="" width="20" height="20">
                                    <p>Dedicated Student Workstation</p>
                                </div>
                                <div class="w-full lg:w-[50%] flex items-center gap-x-2">
                                    <img src="./assets/icons/check-circle.png" alt="" width="20" height="20">
                                    <p>Strong Alumni Network</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-8">
                            <button data-modal-target="modal1"
                                class="bg-gradient-to-l from-[#F08A31] to-[#B5341D] text-[#FFF] py-2 px-6 rounded">Apply
                                Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-[#000] py-5">
        <div class="container mx-auto px-4">
            <div>
                <span class="bg-gradient-to-r from-[#F08A31] to-[#B5341D] text-[#FFF] px-4 py-1.5 rounded">Our
                    Courses</span>
                <h1 class="text-[#FFF] text-[35px] font-semibold mt-3">Course Offerings</h1>
                <p class="text-[#FFF]">Explore our industry relevant certificate and degree courses and start shaping
                    your future today! Dive into our comprehensive programs in Animation,<br /> VFX, Web Design, Digital
                    Marketing, Graphic Design to gain the skills you need to succeed! </p>
            </div>
            <div class="flex flex-wrap lg:pt-12 pt-6">
                <div class="w-[100%] md:w-[50%] lg:w-[33.33%] lg:p-8 p-6">
                    <div class="relative">
                        <div class="overflow-hidden">
                            <a href="animation-course">
                                <img class="rounded-lg transition duration-500 hover:scale-125"
                                    src="./assets/img/course/animation-3d-academy.jpg" alt="" width="100%"
                                    height="100%">
                            </a>
                        </div>
                        <div class="absolute top-4 right-4">
                            <span
                                class="bg-gradient-to-r from-[#F08A31] to-[#B5341D] text-[#FFF] px-4 py-1.5 rounded">Certificate
                                Course</span>
                        </div>
                        <div
                            class="absolute w-full bottom-0 left-0 px-3 py-3 bg-gradient-to-b from-[transparent] to-[#000]">
                            <a href="animation-course">
                                <p class="text-[#F08A31] text-[26px] font-semibold leading-[25px] lg:leading-[40px]">
                                    Advanced 3D Animation & AI</p>
                            </a>
                            <p class="text-[#FFF] mb-3">Learn to create dynamic 3D animations, using industry-standard
                                software.</p>
                            <a class="text-[#fff] border-2 border-[transparent] hover:border-2 hover:border-[#fff] px-4 py-1 float-right transition duration-500"
                                href="animation-course">Know More</a>
                        </div>
                    </div>
                </div>
                <div class="w-[100%] md:w-[50%] lg:w-[33.33%] lg:p-8 p-6">
                    <div class="relative">
                        <div class="overflow-hidden">
                            <a href="2d-animation-course">
                                <img class="rounded-lg transition duration-500 hover:scale-125"
                                    src="./assets/img/course/animation-2d-academy.jpg" alt="" width="100%"
                                    height="100%">
                            </a>
                        </div>
                        <div class="absolute top-4 right-4">
                            <span
                                class="bg-gradient-to-r from-[#F08A31] to-[#B5341D] text-[#FFF] px-4 py-1.5 rounded">Certificate
                                Course</span>
                        </div>
                        <div
                            class="absolute w-full bottom-0 left-0 px-3 py-3 bg-gradient-to-b from-[transparent] to-[#000]">
                            <a href="2d-animation-course">
                                <p class="text-[#F08A31] text-[26px] font-semibold leading-[25px] lg:leading-[40px]">2D
                                    Animation & AI</p>
                            </a>
                            <p class="text-[#FFF] mb-3">Master the art of 2D animation, using traditional techniques and
                                digital tools to bring drawings to life</p>
                            <a class="text-[#fff] border-2 border-[transparent] hover:border-2 hover:border-[#fff] px-4 py-1 float-right transition duration-500"
                                href="2d-animation-course">Know More</a>
                        </div>
                    </div>
                </div>
                <div class="w-[100%] md:w-[50%] lg:w-[33.33%] lg:p-8 p-6">
                    <div class="relative">
                        <div class="overflow-hidden">
                            <a href="vfx-course">
                                <img class="rounded-lg transition duration-500 hover:scale-125"
                                    src="./assets/img/course/vxf-certificate-academy.jpg" alt="" width="100%"
                                    height="100%">
                            </a>
                        </div>
                        <div class="absolute top-4 right-4">
                            <span
                                class="bg-gradient-to-r from-[#F08A31] to-[#B5341D] text-[#FFF] px-4 py-1.5 rounded">Certificate
                                Course</span>
                        </div>
                        <div
                            class="absolute w-full bottom-0 left-0 px-3 py-3 bg-gradient-to-b from-[transparent] to-[#000]">
                            <a href="vfx-course">
                                <p class="text-[#F08A31] text-[26px] font-semibold leading-[25px] lg:leading-[40px]">
                                    Visual Effects & AI</p>
                            </a>
                            <p class="text-[#FFF] mb-3">Explore the fundamentals of VFX, including roto, paint,
                                compositing and special effects to enhance visual storytelling</p>
                            <a class="text-[#fff] border-2 border-[transparent] hover:border-2 hover:border-[#fff] px-4 py-1 float-right transition duration-500"
                                href="vfx-course">Know More</a>
                        </div>
                    </div>
                </div>
                <div class="w-[100%] md:w-[50%] lg:w-[33.33%] lg:p-8 p-6">
                    <div class="relative">
                        <div class="overflow-hidden">
                            <a href="graphic-design-course">
                                <img class="rounded-lg transition duration-500 hover:scale-125"
                                    src="./assets/img/course/graphics-academy.jpg" alt="" width="100%" height="100%">
                            </a>
                        </div>
                        <div class="absolute top-4 right-4">
                            <span
                                class="bg-gradient-to-r from-[#F08A31] to-[#B5341D] text-[#FFF] px-4 py-1.5 rounded">Certificate
                                Course</span>
                        </div>
                        <div
                            class="absolute w-full bottom-0 left-0 px-3 py-3 bg-gradient-to-b from-[transparent] to-[#000]">
                            <a href="graphic-design-course">
                                <p class="text-[#F08A31] text-[26px] font-semibold leading-[25px] lg:leading-[40px]">
                                    Advanced Graphic Design & AI</p>
                            </a>
                            <p class="text-[#FFF] mb-3">Learn graphic design principles and softwares to create visually
                                compelling designs for print and digital media</p>
                            <a class="text-[#fff] border-2 border-[transparent] hover:border-2 hover:border-[#fff] px-4 py-1 float-right transition duration-500"
                                href="graphic-design-course">Know More</a>
                        </div>
                    </div>
                </div>
                <div class="w-[100%] md:w-[50%] lg:w-[33.33%] lg:p-8 p-6">
                    <div class="relative">
                        <div class="overflow-hidden">
                            <a href="web-design-course">
                                <img class="rounded-lg transition duration-500 hover:scale-125"
                                    src="./assets/img/course/web-designing-pro.jpg" alt="" width="100%" height="100%">
                            </a>
                        </div>
                        <div class="absolute top-4 right-4">
                            <span
                                class="bg-gradient-to-r from-[#F08A31] to-[#B5341D] text-[#FFF] px-4 py-1.5 rounded">Certificate
                                Course</span>
                        </div>
                        <div
                            class="absolute w-full bottom-0 left-0 px-3 py-3 bg-gradient-to-b from-[transparent] to-[#000]">
                            <a href="web-design-course">
                                <p class="text-[#F08A31] text-[26px] font-semibold leading-[25px] lg:leading-[40px]">Web
                                    Design & AI</p>
                            </a>
                            <p class="text-[#FFF] mb-3">Develop skills to create visually appealing websites using
                                modern design tools & techniques</p>
                            <a class="text-[#fff] border-2 border-[transparent] hover:border-2 hover:border-[#fff] px-4 py-1 float-right transition duration-500"
                                href="web-design-course">Know More</a>
                        </div>
                    </div>
                </div>
                <div class="w-[100%] md:w-[50%] lg:w-[33.33%] lg:p-8 p-6">
                    <div class="relative">
                        <div class="overflow-hidden">
                            <a href="digital-marketing-course">
                                <img class="rounded-lg transition duration-500 hover:scale-125"
                                    src="./assets/img/course/digital-marketing-certificate.jpg" alt="" width="100%"
                                    height="100%">
                            </a>
                        </div>
                        <div class="absolute top-4 right-4">
                            <span
                                class="bg-gradient-to-r from-[#F08A31] to-[#B5341D] text-[#FFF] px-4 py-1.5 rounded">Certificate
                                Course</span>
                        </div>
                        <div
                            class="absolute w-full bottom-0 left-0 px-3 py-3 bg-gradient-to-b from-[transparent] to-[#000]">
                            <a href="digital-marketing-course">
                                <p class="text-[#F08A31] text-[26px] font-semibold leading-[25px] lg:leading-[40px]">
                                    Digital Marketing & AI</p>
                            </a>
                            <p class="text-[#FFF] mb-3">Discover digital marketing strategies and tools to effectively
                                promote products and services online</p>
                            <a class="text-[#fff] border-2 border-[transparent] hover:border-2 hover:border-[#fff] px-4 py-1 float-right transition duration-500"
                                href="digital-marketing-course">Know More</a>
                        </div>
                    </div>
                </div>

            </div>
            <div>
                <div>
                    <img class="block mx-auto max-w-full w-[400px]" src="./assets/img/course/all-courses-text.png"
                        alt="" width="100%" height="100%">
                </div>
                <div class="flex justify-center">
                    <a class="border-[1px] border-[#FFF] text-[#FFF] px-5 py-2 rounded-lg hover:bg-[#FFFFFF] hover:text-[#000000] transition-all duration-500 ease"
                        href="courses">Veiw all courses</a>
                </div>
            </div>
        </div>
    </section>

    <?php include('components/why-moople') ?>

    <section class="bg-[#000] pt-10 pb-20">
        <div class="container mx-auto px-4 pb-6">
            <span class="bg-gradient-to-r from-[#F08A31] to-[#B5341D] text-[#FFF] px-4 py-1.5 rounded">Moople
                Framework</span>
            <h2 class="text-[#FFF] text-[26px] lg:text-[35px] font-semibold mt-3">Our Infrastructure</h2>
            <p class="text-[#FFF]">Baguiati offers a state-of-the-art lab equipped with advanced high-performance
                workstations, specialised classrooms, green screen facilities,<br /> and high-speed internet, fostering
                an immersive learning environment for students.</p>
        </div>
        <div id="infrastructure" class="splide">
            <div class="splide__track">
                <ul class="splide__list">
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra1.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra2.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra3.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra4.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra5.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra6.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra7.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra8.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra9.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra10.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra11.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra12.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra13.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra14.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra15.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra16.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra17.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra18.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra19.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra20.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra21.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra22.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra23.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra24.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra25.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra26.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra27.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra28.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra29.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra30.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra31.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra32.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/infrastructure/infra33.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <section class="bg-[#262626] pt-10 pb-20">
        <div class="container mx-auto px-4 pb-8">
            <p class="text-white text-[20px] lg:text-[35px]"><span class="text-[#F08A31]"></span>Fun @ <span
                    class="text-[#F08A31]">Moople</span></p>
            <p class="text-white pb-3">At Moople we believe that a happy workplace fuels creativity and
                productivity.<br />
                From team-building activities to celebrating festivals, we make sure work feels fun and rewarding!</p>
        </div>
        <div id="career" class="splide">
            <div class="splide__track">
                <ul class="splide__list">
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/career/fun/fun.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/career/fun/fun2.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/career/fun/fun3.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/career/fun/fun4.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/career/fun/fun5.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/career/fun/fun6.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/career/fun/fun7.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/career/fun/fun8.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/career/fun/fun9.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/career/fun/fun10.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                    <li class="splide__slide relative">
                        <div>
                            <img src="./assets/img/career/fun/fun11.jpg" alt="" width="100%" height="100%">
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <section class="bg-[#000] py-5 mb-[7rem] lg:mb-0">
        <div class="container mx-auto px-4">
            <div>
                <img class="max-w-full w-[700px] block m-auto" src="./assets/img/home/Awards.png" alt="" width="100%"
                    height="100%">
            </div>
            <div class="-mt-4 lg:-mt-12">
                <div>
                    <p class="text-[14px] lg:text-[30px] font-[500] text-center text-white">Excellent <span
                            class="text-[#F08A31]">Institute in Animation & Design</span> - ADORCOMM 2022</p>
                    <p class="text-[12px] lg:text-[28px] font-[500] text-center text-white">Best <span
                            class="text-[#F08A31]">Institute of Animation & Design</span> - ASSOCHAM 2021</p>
                    <p class="text-[10px] lg:text-[26px] font-[500] text-center text-white"><span
                            class="text-[#F08A31]">Best Animation Company</span> - ASSOCHAM 2021</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include('footer.php'); ?>