@extends('layouts.user')

@section('header')
<link href="{{asset('user/css/service.css')}}" rel="stylesheet" style="css">
@endsection

@section('hero')
<h1>SIMPLIFY TECHNOLOGY<br>AMPLIFY BUSINESS</h1>
<h2>Meet your new managed IT Department<br>
  Doing technology differently.<br>
  Simpler & All-inclusive support.</h2>
<a href="#about" class="btn-get-started pb-2">Let's Talk</a>
<div class="social-links">
  <a href="#" class="twitter w-9 animate:wiggle"><i class="fa fa-twitter"></i></a>
  <a href="https://www.facebook.com/nominatix" class="facebook w-9 animate:wiggle"><i class="fa fa-facebook"></i></a>
  <a href="https://www.instagram.com/nominatix/" class="instagram w-9 animate:wiggle"><i class="fa fa-instagram"></i></a>
  <a href="https://www.youtube.com/@nominatix7346" class="google-plus w-9 animate:wiggle"><i class="fa fa-google-plus"></i></a>
  <a href="https://id.linkedin.com/company/nominatix" class="linkedin w-9 animate:wiggle"><i class="fa fa-linkedin"></i></a>
</div>


@endsection


@section('content')

<!--========================== About Us Section ============================-->
<section id="we_are_your_platform">
  <div class="container mx-auto p-7 mt-16">
    <div class="header text-center">
      <h1 class="text-3xl md:text-5xl font-bold">
        We’re Your Platform for Success
      </h1>
      <p class="text-xl md:text-1xl mt-10 mx-10 font-normal">
        You have hundreds of technology needs. but how do you know
        which solutions to prioritize and when to deploy them?
        <br />
        <br />
        Nominatix got you covered, were ready to sort your IT
        decisions. Simplify your IT foundation, moving you toward
        operational maturity.
        <br />
        <br />
        Build success story together in 3 simple steps!
      </p>
    </div>
    <div class="mt-14"></div>
    <div class="component grid lg:grid-cols-3 gap-8">
      <div
        class=" w-full bg-white shadow-xl rounded-xl hover:bg-green-toblue-nominatix hover:text-white">
        <img src="{{asset('user/images/gallery/home-were-platform-feedback.d049f76.png')}}" width="120px" height="120px"
          class="mx-auto my-10" />
        <p class="mt-5 p-10 text-lg font-normal text-center">
          Request your free assessment, we’ll analyze your current
          technology, scurity, platform and systems.
        </p>
      </div>
      <div
        class=" w-full bg-white shadow-xl rounded-xl hover:bg-green-toblue-nominatix hover:text-white">
          
        <img src="{{asset('user/images/gallery/home-were-platform-affiliate.58b5d82.png')}}" width="120px" height="120px"
          class="mx-auto my-10" />
        <p class="mt-5 p-10 text-lg font-normal text-center">
          Developing tailore business technology solutions plan.
        </p>
      </div>
      <div
        class=" w-full bg-white shadow-xl rounded-xl hover:bg-green-toblue-nominatix hover:text-white">
        <img src="{{asset('user/images/gallery/home-were-platform-resplatform.09a4955.png')}}" width="120px" height="120px"
          class="mx-auto my-10" />
        <p class="mt-5 p-10 text-lg font-normal text-center">
          Implement top solutions, train your crew, and develop
          strategy to elevate your company.
        </p>
      </div>
    </div>
  </div>
</section>

<section id="core-services" class="mt-16 bg-darkblue-nominatix text-white font-light">
  <div class="container px-5 py-20 mx-auto">
    <div class="flex">
      <div class="hidden md:flex md:w-1/2 md:px-auto xl:pl-24">
        <div class="grid grid-cols-2 gap-x-20 gap-y-10">
          <div class="relative overflow-hidden h-40">
            <img src="{{asset('user/images/image/services/compute.png')}}" alt="compute_infrastructure" width="150" height="150" />
          </div>
          <div class="relative overflow-hidden h-40">
            <img src="{{asset('user/images/image/services/data.png')}}" width="150" height="150" />
          </div>
          <div class="relative overflow-hidden h-40">
            <img src="{{asset('user/images/image/services/security.png')}}" width="150" height="150" />
          </div>
          <div class="relative overflow-hidden h-40">
            <img src="{{asset('user/images/image/services/cloud.png')}}" width="150" height="150" />
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2">
        <h1 class="font-bold text-3xl md:text-5xl">
          Core Services
        </h1>
        <p class="mt-5">
          Information Technology Product, Solution &amp; Managed
          Service
        </p>
        <ul>
          <li class="flex mt-10">
            <div class="check p-2 bg-green-dark-nominatix rounded-full mr-4">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                class="h-5 w-5 text-white rounded-full hover:animate-wiggle">
                <path fill-rule="evenodd"
                  d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                  clip-rule="evenodd"></path>
              </svg>
            </div>
            <p class="mt-1.5">
              Information Technology Product, Solution &amp;
              Managed Service
            </p>
          </li>
          <li class="flex mt-10">
            <div class="check p-2 bg-green-dark-nominatix rounded-full mr-4">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                class="h-5 w-5 text-white rounded-full hover:animate-wiggle">
                <path fill-rule="evenodd"
                  d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                  clip-rule="evenodd"></path>
              </svg>
            </div>
            <p class="mt-1.5">All inclusive IT Support</p>
          </li>
          <li class="flex mt-10">
            <div class="check p-2 bg-green-dark-nominatix rounded-full mr-4">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                class="h-5 w-5 text-white rounded-full hover:animate-wiggle">
                <path fill-rule="evenodd"
                  d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                  clip-rule="evenodd"></path>
              </svg>
            </div>
            <p class="mt-1.5">Reliable Investment</p>
          </li>
        </ul>
        <div id="content-services"
          class="flex overflow-x-scroll scrolling-touch scrollbar-hide transition ease-in-out duration-1000"
          style="display: none">
          <div class="ml-1 mt-5 flex-none cursor-pointer">
            
            <span class="font-bold">Data Applications</span>
          </div>
          <a href="#" id="open-security" class="flex-none mt-5 ml-5">
            <span class="font-bold">Security Infrastructure</span></a>
          <a href="#" id="open-cloud-platform" class="flex-none mt-5 ml-5 mr-2">
            <span class="font-bold">Cloud Platform</span></a>
          <a href="#" id="open-compute-infra" class="flex-none mt-5 ml-5 mr-2">
            <span class="font-bold">Compute Infrastructure</span></a>
        </div>
        <div class="flex justify-between mt-5 items-center" style="display: none">
          <div>
            <a href="http://localhost:3000/services"
              class="bg-blue-nominatix rounded-md transition ease-in-out duration-700 hover:bg-lightblue-nominatix px-5 py-3 rounded-lg text-white font-semibold transition transform hover:-translate-y-2">View
              All</a>
          </div>
          <div class="flex justify-center items-center">
            <button id="left-button-services"
              class="bg-gold-nominatix bg-opacity-10 transition ease-in-out duration-700 hover:bg-gray-200 text-blue-nominatix px-5 py-3 rounded-lg text-white font-semibold">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                class="h-6 w-6">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12">
                </path>
              </svg>
            </button>
            <button id="right-button-services"
              class="bg-blue-nominatix transition ease-in-out duration-700 hover:bg-lightblue-nominatix px-5 py-3 ml-3 rounded-lg text-white font-semibold">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                class="h-6 w-6">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6">
                </path>
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>
    <div class="mx-auto container w-full md:1 grid grid-cols-4 gap-2" style="display: none">
      <div class="core-comp">
        
        <p>
          <center>Compute Infrastructure</center>
        </p>
      </div>
      <div class="core-comp">
        
        <p>
          <center>Security Infrastructure</center>
        </p>
      </div>
      <div class="core-comp">
        
        <p>
          <center>Data Application</center>
        </p>
      </div>
      <div class="core-comp">
        
        <p>
          <center>Cloud Platform</center>
        </p>
      </div>
    </div>
    <div class="items-center text-center my-10">
      <a href="https://nominatix.com/service"
        class="mt-5 px-auto py-3 border-2 border-green-light-nominatix rounded-lg text-green-light-nominatix text-sm font-normal transition ease-in-out duration-700 hover:bg-green-light-nominatix hover:text-black">
        Learn More About Our Solutions
      </a>
    </div>
  </div>
</section>

<!--========================== Services Section ============================-->
<section id="services">
  <!-- Slider main container -->
  <div class="container  wow fadeInUp">
    <div class="section-header">
      <h3 class="section-title">Technology Partner Ecosystem</h3>
      <p class="section-description">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium
        doloremque</p>
    </div>
    <div class="blur-div">
      <!-- Additional required wrapper -->
            <div class="wrapper">
        <div class="itemLeft item1"><img src="{{asset('user/images/image/partner/allot.png')}}"></div>
        <div class="itemLeft item2"><img src="{{asset('user/images/image/partner/cimcor.png')}}"></div>
        <div class="itemLeft item3"><img src="{{asset('user/images/image/partner/cohe.png')}}"></div>
        <div class="itemLeft item4"><img src="{{asset('user/images/image/partner/commvault.png')}}"></div>
        <div class="itemLeft item5"><img src="{{asset('user/images/image/partner/dellemc.png')}}"></div>
        <div class="itemLeft item6"><img src="{{asset('user/images/image/partner/forti.png')}}"></div>
        <div class="itemLeft item7"><img src="{{asset('user/images/image/partner/cohe.png')}}"></div>
        <div class="itemLeft item8"><img src="{{asset('user/images/image/partner/commvault.png')}}"></div>
      </div>
      <div class="wrapper">
        <div class="itemLeft item1"><img src="{{asset('user/images/image/partner/HPE.png')}}"></div>
        <div class="itemLeft item2"><img src="{{asset('user/images/image/partner/kaseya.png')}}"></div>
        <div class="itemLeft item3"><img src="{{asset('user/images/image/partner/kemp.png')}}"></div>
        <div class="itemLeft item4"><img src="{{asset('user/images/image/partner/Lenovo.png')}}"></div>
        <div class="itemLeft item5"><img src="{{asset('user/images/image/partner/mocrosoft.png')}}"></div>
        <div class="itemLeft item6"><img src="{{asset('user/images/image/partner/netapp.png')}}"></div>
        <div class="itemLeft item7"><img src="{{asset('user/images/image/partner/kemp.png')}}"></div>
        <div class="itemLeft item8"><img src="{{asset('user/images/image/partner/Lenovo.png')}}"></div>
      </div>
      
      
      <!--==========================bawah===================================-->
      <div class="wrapper">
        <div class="itemRight item1"><img src="{{asset('user/images/image/partner/pentaho.png')}}"></div>
        <div class="itemRight item2"><img src="{{asset('user/images/image/partner/postgre.png')}}"></div>
        <div class="itemRight item3"><img src="{{asset('user/images/image/partner/redhat.png')}}"></div>
        <div class="itemRight item4"><img src="{{asset('user/images/image/partner/secscore.png')}}"></div>
        <div class="itemRight item5"><img src="{{asset('user/images/image/partner/sendqu.png')}}"></div>
        <div class="itemRight item6"><img src="{{asset('user/images/image/partner/sophos.png')}}"></div>
        <div class="itemRight item7"><img src="{{asset('user/images/image/partner/redhat.png')}}"></div>
        <div class="itemRight item8"><img src="{{asset('user/images/image/partner/secscore.png')}}"></div>
      </div>
            <div class="wrapper">
        <div class="itemRight item1"><img src="{{asset('user/images/image/partner/veritas.png')}}"></div>
        <div class="itemRight item2"><img src="{{asset('user/images/image/partner/UI.png')}}"></div>
        <div class="itemRight item3"><img src="{{asset('user/images/image/partner/trelix.png')}}"></div>
        <div class="itemRight item4"><img src="{{asset('user/images/image/partner/ORACLE.png')}}"></div>
        <div class="itemRight item5"><img src="{{asset('user/images/image/partner/networkbox.png')}}"></div>
        <div class="itemRight item6"><img src="{{asset('user/images/image/partner/hitaci.png')}}"></div>
        <div class="itemRight item7"><img src="{{asset('user/images/image/partner/h3c.png')}}"></div>
        <div class="itemRight item8"><img src="{{asset('user/images/image/partner/ORACLE.png')}}"></div>
      </div>
      <div class="see-more-btn-container">
        <button class="see-more-btn cta-btn align-middle">See More</button>
      </div>



    </div>
    <button class="see-more-btn cta-btn align-middle">See more</button>
    </section>
<section id="why-nominatix" class="mt-16">
  <div class="container  wow fadeInUp">
    <div class="flex flex-col md:flex-row">
      <div class="w-full md:w-1/2 md:px-10 xl:pl-10">
        <img src="{{asset('user/images/image/why.png')}}" />
      </div>
      <div class="w-full mt-16 md:mt-0 md:w-1/2 md:place-items-center">
        <h1 class="font-bold text-5xl">Why Nominatix ?</h1>
        <div
          class="mt-10 cursor-pointer ring-2 ring-gray-100 bg-white yshadow-md yrounded-md ymr-32 pr-0 y hover:bg-light-calm-nominatix"style="text-align:justify;">
          <p class="p-5 text-sm font-normal leading-7">
            We’re in business to help your company thrive by
            keeping IT simple and working. We offer all of IT
            services you’d expect, from IT services, managed
            cybersecurity, infrastructure to cloud solutions, and
            strategic IT Consulting.
          </p>
          <p class="p-5 text-sm font-normal leading-7">
            Allow us to close the gaps that cost you time and
            productivity. We want to amplify your business to
            create success story together.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>


<!--========================== Customers Section ============================-->

<section class="customer">
  <div class="container  wow fadeInUp">
      
    <h1 class="text-3xl md:text-5xl font-bold text-center">Trusted By</h1>
    <p class="text-center font-normal mt-7">We invest in our customer, alliances, employees, and our business that leads
      to success story together.
      Our certified, trained, and experienced experts are here to simplify your business.</p>
    <div class="containersl">
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">
<!-- gov sector-->
          <div class="swiper-slide row">
    <h2 class="text-3xl font-bold text-center">Goverment</h2>
          </div>
          <div class="swiper-slide row ">
            <img class="col-4" src="{{asset('user/images/image/gov/ad.png')}}">
            <img class="col-4" src="{{asset('user/images/image/gov/aparatur negara.png')}}">
            <img class="col-4" src="{{asset('user/images/image/gov/DJP.png')}}">
            <img class="col-4" src="{{asset('user/images/image/gov/bpk.png')}}">
          </div>
          <div class="swiper-slide row ">
            <img class="col-4" src="{{asset('user/images/image/gov/DKI.png')}}">
            <img class="col-4" src="{{asset('user/images/image/gov/esdm.png')}}">
            <img class="col-4" src="{{asset('user/images/image/gov/JSC.png')}}">
            <img class="col-4" src="{{asset('user/images/image/gov/kemenkes.png')}}">
          </div>
          <div class="swiper-slide row">
            <img class="col-4" src="{{asset('user/images/image/gov/kpi.png')}}">
            <img class="col-4" src="{{asset('user/images/image/gov/KOMINFO.png')}}">
            <img class="col-4" src="{{asset('user/images/image/other/blank.png')}}">
            <img class="col-4" src="{{asset('user/images/image/other/blank.png')}}">
	  </div>
<!-- gov sector-->
<!-- finance sector-->    
          <div class="swiper-slide row">
    <h2 class="text-3xl font-bold text-center">Finance</h2>
        </div>
          <div class="swiper-slide row">
            <img class="col-4" src="{{asset('user/images/image/finance/danamon.png')}}">
            <img class="col-4" src="{{asset('user/images/image/finance/fif.png')}}">
            <img class="col-4" src="{{asset('user/images/image/finance/ina.png')}}">
            <img class="col-4" src="{{asset('user/images/image/finance/bmi.png')}}">
          </div>
          <div class="swiper-slide row">
            <img class="col-4" src="{{asset('user/images/image/finance/bni.png')}}">
            <img class="col-4" src="{{asset('user/images/image/finance/aeon.png')}}">
            <img class="col-4" src="{{asset('user/images/image/finance/bjbs.png')}}">
            <img class="col-4" src="{{asset('user/images/image/finance/mufg.png')}}">
          </div>
          <div class="swiper-slide row">
            <img class="col-4" src="{{asset('user/images/image/finance/otto grup.png')}}">
            <img class="col-4" src="{{asset('user/images/image/finance/otto.png')}}">
            <img class="col-4" src="{{asset('user/images/image/finance/ottomot.png')}}">
            <img class="col-4" src="{{asset('user/images/image/finance/permata.png')}}">
          </div>
<!-- finance sector-->    
<!-- public sector-->    
          <div class="swiper-slide row">
    <h2 class="text-3xl font-bold text-center">Public Transport</h2>
        </div>
          <div class="swiper-slide row">
            <img class="col-4" src="{{asset('user/images/image/public transport/airasia.png')}}">
            <img class="col-4" src="{{asset('user/images/image/public transport/tj.png')}}">
            <img class="col-4" src="{{asset('user/images/image/public transport/jaklinko.png')}}">
            <img class="col-4" src="{{asset('user/images/image/public transport/lrt.png')}}">
          </div>
<!-- public sector-->    
<!-- other sector-->    
          <div class="swiper-slide row">
    <h2 class="text-3xl font-bold text-center">Other Sector</h2>
        </div>
          <div class="swiper-slide row">
            <img class="col-4" src="{{asset('user/images/image/other/ecostar.png')}}">
            <img class="col-4" src="{{asset('user/images/image/other/enseval.png')}}">
            <img class="col-4" src="{{asset('user/images/image/other/indorama.png')}}">
            <img class="col-4" src="{{asset('user/images/image/other/indosiar.png')}}">
          </div>
          <div class="swiper-slide row">
            <img class="col-4" src="{{asset('user/images/image/other/botani.png')}}">
            <img class="col-4" src="{{asset('user/images/image/other/kalbe.png')}}">
            <img class="col-4" src="{{asset('user/images/image/other/sampoerna.png')}}">
            <img class="col-4" src="{{asset('user/images/image/other/sctv.png')}}">
          </div>
          <div class="swiper-slide row">
            <img class="col-4" src="{{asset('user/images/image/other/astari.png')}}">
            <img class="col-4" src="{{asset('user/images/image/other/bhineka.png')}}">
            <img class="col-4" src="{{asset('user/images/image/other/rs premiere.png')}}">
            <img class="col-4" src="{{asset('user/images/image/other/siloam.jpg')}}">
          </div>
          <div class="swiper-slide row ">
            <img class="col-4" src="{{asset('user/images/image/gov/UT.png')}}">
            <img class="col-4" src="{{asset('user/images/image/other/asyst.png')}}">
            <img class="col-4" src="{{asset('user/images/image/other/blank.png')}}">
            <img class="col-4" src="{{asset('user/images/image/other/blank.png')}}">
          </div>
<!-- other sector-->    



        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
</section>

<!--========================== category Section ============================-->
<section id="category">
  <div class="container wow fadeInUp">
    <div class="section-header">
      <h3 class="section-title">Our Certifications</h3>
      <p class="section-description">Join us for your business or industry solutions. And Get
        other interesting offers</p>
    </div>
      <div class="row" id="category-wrapper">
        @foreach ($categories as $category)
      <div class="col-md-4 col-sm-12 category-item filter-app">
        <a href="">
        <img src="{{asset('category_image/' . $category->image)}}" class="image-center">
        <div class="details">
          <h4>{{$category->name}}</h4>
          <span>{{$category->description}}</span>
        </div>
        </a>
      </div>
    @endforeach
      </div>
</section>
<section id="contact">
  <div class="container wow fadeInUp">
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
                <a href="http://localhost:3000/"
                    class="bg-green-light-nominatix transition ease-in-out duration-700 hover:bg-lightblue-nominatix py-3 px-8 text-sm rounded-lg text-black hover:text-white font-bold">
                    Send Us</a>
            </div>
        </div>
    </section>
    </div>

  </div>
</section><!-- #contact -->
@endsection