@extends('layouts.user')

@section('header')
<link href="{{asset('user/css/service.css')}}" rel="stylesheet" style="css">

@endsection


@section('content')

<section id="contact">
  <section class="font-similarCentury contact-banner">
        <div class="bg-image font-similarCentury" style="
              z-index: 0;
              background-image: url(../../user/images/image/background/about/bg-header-aboutus.png);
            "> 
    <div class="text-left mx-16 py-52">
      <h1 class="text-5xl font-bold">Our Story</h1>
      <p class="leading-9 mt-10 tracking-widest">
        Our team is built on solid foundation of both tech savvy
        and amazing people. <br />
        Doing IT right is not just our job, it’s who we are as
        nominatix.
      </p>
      <p class="leading-9 mt-7 tracking-widest">
        We began in 2018 when Nomina’s CEO left enterprise IT with
        a goal to find a way <br />
        to deliver the same level of expertise. Back then we serve
        Financial Service <br />
        Industry, Public Services, and Corporate Commercial In
        Indonesia.
      </p>
      <button class="mt-9 mx-1 px-8 py-3 rounded-lg border-2 border-white">
        Let's Talk !
      </button>
    </div>
    </div>
  </section>
  </div>
  </div>
  </header>
  <div class="bg-image font-similarCentury" style="
              z-index: 0;
              background-image: url(../../public/user/images/image/background/about/bg-header-aboutus.png);
            ">
    <section id="nominatix_difference">
      <div class="header text-center mt-24">
        <h1 class="font-bold text-3xl md:text-5xl">
          Nominatix’s
          <span class="font-normal leading-9 tracking-wide text-3xl md:text-5xl">Difference</span>
        </h1>
        <h1 class="font-normal text-2xl md:text-4xl mt-5">
          We Do <span class="text-red-600">IT</span> Differently
        </h1>
        <p class="font-normal text-xl mt-5">
          Our all-inclusive support will be your reliable investment
        </p>
        <div
          class="grid pr-10 sm:pr-5 sm:flex sm:flex-row sm:justify-center sm:gap-7 md:gap-5 lg:gap-3 items-center text-center mt-20">
          <div
            class="shadow-lg rounded-2xl w-full ml-4 mr-5 sm:-mr-5 sm:mt-10 md:mt-0 lg:mx-4 lg:w-1/3 overflow-hidden">
            <div class="header md:text-base lg:text-xl text-black bg-gray-nominatix text-center font-bold p-5">
              Old School Approach
            </div>
            <div class="p-5">
              <ul>
                <li class="flex mt-5 group">
                  <div class="flex items-center check p-2 bg-gray-nominatix rounded-full mr-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                      class="text-white h-5 w-5 group-hover:animate-wiggle">
                      <path
                        d="M18 9.5a1.5 1.5 0 11-3 0v-6a1.5 1.5 0 013 0v6zM14 9.667v-5.43a2 2 0 00-1.105-1.79l-.05-.025A4 4 0 0011.055 2H5.64a2 2 0 00-1.962 1.608l-1.2 6A2 2 0 004.44 12H8v4a2 2 0 002 2 1 1 0 001-1v-.667a4 4 0 01.8-2.4l1.4-1.866a4 4 0 00.8-2.4z">
                      </path>
                    </svg>
                  </div>
                  <p class="sm:text-xm md:text-sm lg:text-base ml-3 my-auto text-left">
                    Unpredictable Expenses
                  </p>
                </li>
                <li class="flex mt-5 group">
                  <div class="flex items-center check p-2 bg-gray-nominatix rounded-full mr-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                      class="text-white h-5 w-5 group-hover:animate-wiggle">
                      <path
                        d="M18 9.5a1.5 1.5 0 11-3 0v-6a1.5 1.5 0 013 0v6zM14 9.667v-5.43a2 2 0 00-1.105-1.79l-.05-.025A4 4 0 0011.055 2H5.64a2 2 0 00-1.962 1.608l-1.2 6A2 2 0 004.44 12H8v4a2 2 0 002 2 1 1 0 001-1v-.667a4 4 0 01.8-2.4l1.4-1.866a4 4 0 00.8-2.4z">
                      </path>
                    </svg>
                  </div>
                  <p class="sm:text-xm md:text-sm lg:text-base ml-3 my-auto text-left">
                    One-person IT Support
                  </p>
                </li>
                <li class="flex mt-5 group">
                  <div class="flex items-center check p-2 bg-gray-nominatix rounded-full mr-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                      class="text-white h-5 w-5 group-hover:animate-wiggle">
                      <path
                        d="M18 9.5a1.5 1.5 0 11-3 0v-6a1.5 1.5 0 013 0v6zM14 9.667v-5.43a2 2 0 00-1.105-1.79l-.05-.025A4 4 0 0011.055 2H5.64a2 2 0 00-1.962 1.608l-1.2 6A2 2 0 004.44 12H8v4a2 2 0 002 2 1 1 0 001-1v-.667a4 4 0 01.8-2.4l1.4-1.866a4 4 0 00.8-2.4z">
                      </path>
                    </svg>
                  </div>
                  <p class="sm:text-xm md:text-sm lg:text-base ml-3 my-auto text-left">
                    Strategic Business Partner
                  </p>
                </li>
                <li class="flex mt-5 group">
                  <div class="flex items-center check p-2 bg-gray-nominatix rounded-full mr-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                      class="text-white h-5 w-5 group-hover:animate-wiggle">
                      <path
                        d="M18 9.5a1.5 1.5 0 11-3 0v-6a1.5 1.5 0 013 0v6zM14 9.667v-5.43a2 2 0 00-1.105-1.79l-.05-.025A4 4 0 0011.055 2H5.64a2 2 0 00-1.962 1.608l-1.2 6A2 2 0 004.44 12H8v4a2 2 0 002 2 1 1 0 001-1v-.667a4 4 0 01.8-2.4l1.4-1.866a4 4 0 00.8-2.4z">
                      </path>
                    </svg>
                  </div>
                  <p class="sm:text-xm md:text-sm lg:text-base ml-3 my-auto text-left">
                    Reactive
                  </p>
                </li>
                <li class="flex mt-5 group">
                  <div class="flex items-center check p-2 bg-gray-nominatix rounded-full mr-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                      class="text-white h-5 w-5 group-hover:animate-wiggle">
                      <path
                        d="M18 9.5a1.5 1.5 0 11-3 0v-6a1.5 1.5 0 013 0v6zM14 9.667v-5.43a2 2 0 00-1.105-1.79l-.05-.025A4 4 0 0011.055 2H5.64a2 2 0 00-1.962 1.608l-1.2 6A2 2 0 004.44 12H8v4a2 2 0 002 2 1 1 0 001-1v-.667a4 4 0 01.8-2.4l1.4-1.866a4 4 0 00.8-2.4z">
                      </path>
                    </svg>
                  </div>
                  <p class="sm:text-xm md:text-sm lg:text-base ml-3 my-auto text-left">
                    Passive
                  </p>
                </li>
              </ul>
            </div>
          </div>
          <div class="shadow-md rounded-2xl w-full ml-4 lg:mx-4 mt-10 lg:mt-0 lg:w-1/3 overflow-hidden">
            <div class="header text-xl text-white bg-red-nominatix text-center font-bold p-5">
              Nominatix Style
            </div>
            <div class="p-5">
              <ul>
                <li class="flex mt-5 group">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                    class="w-6 h-6 group-hover:animate-wiggle sm:w-8 md:h-8 lg:w-10 lg:h-10 text-red-nominatix">
                    <path fill-rule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                      clip-rule="evenodd"></path>
                  </svg>
                  <p class="sm:text-xm md:text-sm lg:text-base my-auto ml-3 text-left">
                    Budgetable &amp; Reliable
                  </p>
                </li>
                <li class="flex mt-8 group">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                    class="w-6 h-6 group-hover:animate-wiggle sm:w-8 md:h-8 lg:w-10 lg:h-10 text-red-nominatix">
                    <path fill-rule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                      clip-rule="evenodd"></path>
                  </svg>
                  <p class="sm:text-xm md:text-sm lg:text-base my-auto ml-3 text-left">
                    Proactive
                  </p>
                </li>
                <li class="flex mt-8 group">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                    class="w-6 h-6 group-hover:animate-wiggle sm:w-8 md:h-8 lg:w-10 lg:h-10 text-red-nominatix">
                    <path fill-rule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                      clip-rule="evenodd"></path>
                  </svg>
                  <p class="sm:text-xm md:text-sm lg:text-base my-auto ml-3 text-left">
                    Strategic Business Partner
                  </p>
                </li>
                <li class="flex mt-8 group">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                    class="w-6 h-6 group-hover:animate-wiggle sm:w-8 md:h-8 lg:w-10 lg:h-10 text-red-nominatix">
                    <path fill-rule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                      clip-rule="evenodd"></path>
                  </svg>
                  <p class="sm:text-xm md:text-sm lg:text-base my-auto ml-3 text-left">
                    Dedicated team support
                  </p>
                </li>
                <li class="flex mt-8 group">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                    class="w-6 h-6 group-hover:animate-wiggle sm:w-8 md:h-8 lg:w-10 lg:h-10 text-red-nominatix">
                    <path fill-rule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                      clip-rule="evenodd"></path>
                  </svg>
                  <p class="sm:text-xm md:text-sm lg:text-base my-auto ml-3 text-left">
                    Experienced Tech Savvy
                  </p>
                </li>
                <li class="mt-8"></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section id="our_principle_values" class="bg-darkblue3-nominatix text-white">
      <div class="container mx-auto p-9 mt-32">
        <div class="header text-left mt-16">
          <h1 class="text-3xl md:text-6xl font-bold tracking-wide textx">
            Our Principle Values
          </h1>
          <p class="text-xl mt-7 font-light">
            Navigate behaviors of our business and our people
          </p>
        </div>
        <div class="mt-14"></div>
        <div class="grid lg:flex lg:flex-row lg:gap-5">
          <div
            class="shadow-lg rounded-lg w-full lg:w-1/4 bg-green-toblue-nominatix text-white pt-5 hover:bg-white hover:text-green-toblue-nominatix group">
            <img src="{{asset('user/images/gallery/ic-partnertship-aboutus.2b4ab79.png')}}"
              class="mx-auto lg:mx-10 group-hover:bg-green-toblue-nominatix group-hover:rounded-full group-hover:animate-wiggle" />
            <h1 class="px-10 mt-5 header font-bold text-2xl">
              Partnership Oriented
            </h1>
            <p class="px-10 mt-5 pb-16 text-base font-normal text-left">
              In order to deliver IT solutions and best possible
              services, we work closely with both long-standing and
              newer alliances so that we can write success stories
              together.
            </p>
          </div>
          <div
            class="shadow-lg rounded-lg w-full mt-10 lg:mt-0 lg:w-1/4 bg-green-toblue-nominatix text-white pt-5 hover:bg-white hover:text-green-toblue-nominatix group">
            <img src="{{asset('user/images/gallery/ic-recuring-aboutus.ff4b588.png')}}"
              class="mx-auto lg:mx-10 group-hover:bg-green-toblue-nominatix group-hover:rounded-full group-hover:animate-wiggle" />
            <h1 class="px-10 mt-5 header font-bold text-2xl">
              Recurring Innovation
            </h1>
            <p class="px-10 mt-5 pb-16 text-base font-normal text-left">
              We’re challenge ourselves to be open-minded, recognizing
              latest model of technological device. The most up to date
              version with minor updates.
            </p>
          </div>
          <div
            class="shadow-lg rounded-lg w-full mt-10 lg:mt-0 lg:w-1/4 bg-green-toblue-nominatix text-white pt-5 hover:bg-white hover:text-green-toblue-nominatix group">
            <img src="{{asset('user/images/gallery/ic-our-currency-aboutus.8278213.png')}}"
              class="mx-auto lg:mx-10 group-hover:bg-green-toblue-nominatix group-hover:rounded-full group-hover:animate-wiggle" />
            <h1 class="px-10 mt-5 header font-bold text-2xl">
              Commitment as Our Currency
            </h1>
            <p class="px-10 mt-5 pb-16 text-base font-normal text-left">
              We pride ourselves on the strength of our authentic
              relationships with our customer and alliances who are
              vital to our success and the sustainability together.
            </p>
          </div>
          <div
            class="shadow-lg rounded-lg w-full mt-10 lg:mt-0 lg:w-1/4 bg-green-toblue-nominatix text-white pt-5 hover:bg-white hover:text-green-toblue-nominatix group">
            <img src="{{asset('user/images/gallery/ic-quality-aboutus.768f6fb.png')}}"
              class="mx-auto lg:mx-10 group-hover:bg-green-toblue-nominatix group-hover:rounded-full group-hover:animate-wiggle" />
            <h1 class="px-10 mt-5 header font-bold text-2xl">
              Quality of Execution
            </h1>
            <p class="px-10 mt-5 pb-16 text-base font-normal text-left">
              We are responsible. Every solutions and services delivered
              with act of integrity, never compromising our standards
              and ethics.
            </p>
          </div>
        </div>
        <div class="mt-20"></div>
      </div>
    </section>
    <section id="partner-with-us" class="p-10 mt-20 text-center text-black">
      <h1 class="font-bold text-4xl md:text-5xl">Partner With Us</h1>
      <p class="mt-2 font-normal p-2">
        Join us for your business or industry solutions. And <br />
        Get other interesting offers.
      </p>
      <div class="w-full md:w-1/2 mx-auto mt-10">
        <div class="flex space-x-4 w-full">
          <input id="inline-full-name" placeholder="Your Name"
            class="w-full border border-gray-200 md:w-1/2 rounded py-3 px-4 mt-2 sm:mt-0 text-gray-700 leading-tight focus:outline-none focus:ring-2 text-sm" />
          <input id="inline-email" placeholder="Your Email"
            class="w-full border border-gray-200 md:w-1/2 rounded py-3 px-4 mt-2 sm:mt-0 text-gray-700 leading-tight focus:outline-none focus:ring-2 text-sm" />
        </div>
        <div class="flex mt-4 space-x-4 w-full">
          <input id="inline-address" placeholder="Address"
            class="w-full border border-gray-200 md:w-1/2 rounded py-3 px-4 mt-2 sm:mt-0 text-gray-700 leading-tight focus:outline-none focus:ring-2 text-sm" />
          <input id="inline-residental" placeholder="Residental / Business"
            class="w-full border border-gray-200 md:w-1/2 rounded py-3 px-4 mt-2 sm:mt-0 text-gray-700 leading-tight focus:outline-none focus:ring-2 text-sm" />
        </div>
        <div class="flex mt-4">
          <textarea placeholder="Technology Issues You’re Having?" rows="6"
            class="min-w-full border mt-2 sm:mt-0 max-w-full border-gray-200 rounded py-2 px-4 text-gray-700 leading-tight focus:outline-none focus:bg-white focus:ring-2 text-sm"></textarea>
        </div>
        <div class="flex mt-5">
          <a href="#"
            class="bg-green-light-nominatix transition ease-in-out duration-700 hover:bg-lightblue-nominatix py-3 px-8 text-sm rounded-lg text-black hover:text-white font-bold">
            Send Us</a>
        </div>
      </div>
    </section>
  </div>
  
  </div>
  </div>
  </div>
  <script defer="" src="./Nominatix about_files/state.js.download"></script>
  <script src="./Nominatix about_files/576c019.js.download" defer=""></script>
  <script src="./Nominatix about_files/e4d1f34.js.download" defer=""></script>
  <script src="./Nominatix about_files/4fa2abb.js.download" defer=""></script>
  <script src="./Nominatix about_files/e4a6e6c.js.download" defer=""></script>
  <script src="./Nominatix about_files/0894b14.js.download" defer=""></script>
  <script src="./Nominatix about_files/a10546d.js.download" defer=""></script>
</section><!-- #contact -->
@endsection