@extends('layouts.user')

<link href="{{asset('user/css/service.css')}}" rel="stylesheet">
@section('content')  
<!--========================== Article Section ============================-->
<div class="main">
    <section class="font-similarCentury banner-service">
        <div class="bg-image text-center mx-auto py-52" style="
              background-image: url(../../user/images/image/background/services/service-banner.png);
            ">
            <h1 class="text-5xl font-bold">Need Some IT</h1>
            <h1 class="text-5xl font-bold mt-5">
                Support &amp; Services?
            </h1>
            <p class="mt-7 tracking-wide">
                Let Us Take You To A New Level
            </p>
            <button
                class="mt-7 border-2 border-white px-5 py-3 rounded-md text-base font-normal hover:bg-gradient-to-b from-darkblue-nominatix to-green-toblue-nominatix hover:border-darkblue-nominatix">
                Get Free 30-Minutes Consultation
            </button>
        </div>
    </section>
    
    
    <section id="compute_infrastructure" class="bg-darkblue-nominatix">
        <div class="container p-5 mx-auto sm:flex justify-center">
            <div class="my-24">
                <h1 class="text-5xl text-white  font-bold text-center ">
                    Compute Infrastructure
                </h1>
                <div class="mt-16 flex">
                    <div class="hidden md:flex md:w-1/2 md:ml-16 pb-5">
                        <img src="{{asset('user/images/image/services/compute-infrastructure-new.png')}}" alt="" />
                    </div>
                    <div class="w-full text-white text-base font-normal md:flex md:flex-col md:mx-16">
                        <p class="leading-9 tracking-wide">
                            We optimize your IT Infrastructure to ensure maximum
                            <br />
                            productivity and operational efficiency. We tailored
                            multiple <br />
                            device, network, and system seamlessly so it’ll be
                            simplified, <br />
                            improving workflow, minimizing downtime, build your
                            <br />
                            environment.
                        </p>
                        <button
                            class="border-2 border-green-light-nominatix rounded-md text-green-light-nominatix px-auto py-3 w-1/3 mt-5 text-sm transition ease-in-out duration-700 hover:bg-green-light-nominatix hover:text-black hover:font-bold">
                            Increase Efficiency
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section id="security_infrastructure" class="text-black">
        <div class="container p-5 mx-auto sm:flex justify-center">
            <div class="my-24">
                <h1 class="text-5xl font-bold text-center">
                    Security Infrastructure
                </h1>

                <div class="mt-16 flex">
                    <div class="w-full text-base font-normal md:flex md:flex-col md:w-3/4">
                        <h1 class="font-bold text-2xl">
                            Hello<span class="font-normal leading-9 tracking-wide text-base">, Peace of Mind</span>
                        </h1>
                        <h1 class="font-bold text-2xl mt-6">
                            Goodbye<span class="font-normal tracking-wide text-base">
                                data loss, missing recovery, <br />
                                ransomware, malware, viruses.</span>
                        </h1>
                        <button
                            class="px-auto py-3 w-1/3 mt-5 text-sm rounded-md bg-green-light-nominatix text-black font-semibold">
                            Get Protected
                        </button>
                    </div>
                    <div class="hidden md:flex md:w-1/3 md:ml-20 md:mt-0">
                        <img src="{{asset('user/images/image/services/security-infrastructure-new.png')}}" alt="" />
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section id="data_application" class="bg-darkblue-nominatix">
        <div class="container p-5 mx-auto sm:flex justify-center">
            <div class="my-24">
                <h1 class="text-5xl text-white font-bold text-center">
                    Data Application
                </h1>
                <div class="mt-16 flex">
                    <div class="hidden md:flex md:w-1/2 md:ml-16">
                        <img src="{{asset('user/images/image/services/data-application-new.png')}}" alt="" />
                    </div>
                    <div class="w-full text-white text-base font-normal md:flex md:flex-col md:mx-16">
                        <p class="leading-9 tracking-wide">
                            Data is the new oil, it’s time to optimize your raw
                            <br />
                            data into business insights. From data profiling, <br />
                            cleansing, orchestration, to implementation. <br />
                            Nominatix got you covered.
                        </p>
                        <button
                            class="border-2 border-white rounded-md text-white px-auto py-3 w-1/2 mt-5 text-sm transition ease-in-out duration-700 hover:border-green-light-nominatix hover:bg-green-light-nominatix hover:text-black hover:font-bold">
                            Monetize Your Data
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section id="cloud_platform" class="text-black">
        <div class="container p-5 mx-auto sm:flex justify-center">
            <div class="my-24">
                <h1 class="text-5xl font-bold text-center">Cloud Platform</h1>
                <div class="mt-16 flex">
                    <div class="w-full text-base font-normal md:w-3/4 md:pl-10">
                        <p class="font-normal leading-7">
                            Instead of being tied down to your computer, we <br />
                            enable your team t securely collaborate in real <br />
                            time, anytime, anywhere.
                        </p>
                        <p class="mt-5 font-normal leading-7">
                            We boost your productivity with uninterrupted <br />
                            access to your files and applications
                        </p>
                        <button
                            class="mt-8 px-auto py-3 w-1/2 text-sm rounded-md bg-green-light-nominatix text-black font-semibold">
                            Elevate Your Cloud
                        </button>
                    </div>
                    <div class="hidden md:flex md:w-1/2">
                        <img src="{{asset('user/images/image/services/cloud-platform-new.png')}}" alt="" />
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section id="everything_u_need" class="bg-gradient-to-r from-yellow-to-orange to-green-toblue-nominatix text-black">
        <div class="container mx-auto p-7 mt-16">
            <div class="header text-center mt-20 mx-auto">
                <h1 class="text-3xl md:text-5xl font-bold lg:px-20 md:leading-relaxed">
                    Everything you need. To Create Your Success Story
                </h1>
                <p class="text-xl md:text-1xl mt-10 mx-10 font-normal leading-10">
                    All the above services are delivered under Nominatix’s IT
                    Experts, you get the benefits of <br />
                    an entire team dedicated to your business goals. Our
                    costumizable managed IT solution <br />
                    and services are tailored for your unique business needs.
                    <br />
                    <br />
                    Why hire a full-time IT guy or an external one-man IT person
                    when you can hire an entire <br />
                    team?
                </p>
                <h1 class="text-2xl font-bold my-16">
                    Fixed cost. 24/7 Support. Expert Insights
                </h1>
            </div>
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
                <a href="http://localhost:3000/"
                    class="bg-green-light-nominatix transition ease-in-out duration-700 hover:bg-lightblue-nominatix py-3 px-8 text-sm rounded-lg text-black hover:text-white font-bold">
                    Send Us</a>
            </div>
        </div>
    </section>
    
    <div class="container p-5 mx-auto sm:flex sm:flex-wrap mt-16 justify-center" style="display: none">
        <div class="sm:w-1/2">
            <div class="grid place-content-center">
                <img src="./Nominatix service_files/data-applications.8a41736.png" alt=""
                    class="cursor-pointer hover:ring-2 ring-offset-0 ring-gray-200 rounded-md transform hover:shadow-md" />
                <h3 class="font-bold text-xl">
                    Data Applications
                    <hr class="inline-block align-middle border-gray-800 border-2 w-36" />
                </h3>
                <div class="mt-4">
                    <h4 class="font-light text-xl">Data Quality</h4>
                    <p>data profiling, data cleansing</p>
                </div>
                <div class="mt-4">
                    <h4 class="font-light text-xl">Audit Analytics</h4>
                    <p>business audit, cost recovery, fraud detection</p>
                </div>
                <div class="mt-4">
                    <h4 class="font-light text-xl">Consulting</h4>
                    <p>data integration, data migration, implementation</p>
                </div>
            </div>
        </div>
        <div class="mt-5 sm:mt-0 sm:w-1/2">
            <div class="grid place-content-center">
                <img src="./Nominatix service_files/security-infrastructure.894ad48.png" alt=""
                    class="cursor-pointer hover:ring-2 ring-offset-0 ring-gray-200 rounded-md transform hover:shadow-md" />
                <h3 class="font-bold text-xl">
                    Security Infrastructure
                    <hr class="inline-block align-middle border-gray-800 border-2 w-36" />
                </h3>
                <div class="mt-4">
                    <h4 class="font-light text-xl">Platform &amp; Appliance</h4>
                    <p>
                        next gen firewall, endpoint protection, web application
                        firewall
                    </p>
                </div>
                <div class="mt-4">
                    <h4 class="font-light text-xl">Cloud Based</h4>
                    <p>application whitelisting, anti ransomware</p>
                </div>
                <div class="mt-4">
                    <h4 class="font-light text-xl">Consulting</h4>
                    <p>deployment, support maintenance</p>
                </div>
            </div>
        </div>
        <div class="mt-5 sm:w-1/2">
            <div class="grid place-content-center">
                <img src="./Nominatix service_files/cloud-platform.5db0858.png" alt=""
                    class="cursor-pointer hover:ring-2 ring-offset-0 ring-gray-200 rounded-md transform hover:shadow-md" />
                <h3 class="font-bold text-xl">
                    Cloud Platform
                    <hr class="inline-block align-middle border-gray-800 border-2 w-36" />
                </h3>
                <div class="mt-4">
                    <h4 class="font-light text-xl">
                        Deployment &amp; Managed Services
                    </h4>
                    <p>azure Infrastructure, office 365</p>
                </div>
                <div class="mt-4">
                    <h4 class="font-light text-xl">
                        Migration &amp; Integration
                    </h4>
                    <p>identity, office productivity</p>
                </div>
                <div class="mt-4">
                    <h4 class="font-light text-xl">Single Billing</h4>
                    <p>billing aggregation service</p>
                </div>
            </div>
        </div>
        <div class="mt-5 sm:w-1/2">
            <div class="grid place-content-center">
                <img src="./Nominatix service_files/compute-infrastructure.3953edf.png" alt=""
                    class="cursor-pointer hover:ring-2 ring-offset-0 ring-gray-200 rounded-md transform hover:shadow-md" />
                <h3 class="font-bold text-xl mt-3">
                    Compute Infrastructure
                    <hr class="inline-block align-middle border-gray-800 border-2 w-36" />
                </h3>
                <div class="mt-4">
                    <h4 class="font-light text-xl">Seat Management Services</h4>
                    <p>end user computation, data center equipment</p>
                </div>
                <div class="mt-4">
                    <h4 class="font-light text-xl">
                        Flexible Capacity Services
                    </h4>
                    <p>core network, enterprise storage</p>
                </div>
                <div class="mt-4">
                    <h4 class="font-light text-xl">Consulting</h4>
                    <p>deployment, support maintenance</p>
                </div>
            </div>
        </div>
    </div>
</div>

<section
    class="bg-black transition ease-in-out delay-1000 bg-opacity-70 inset-0 modal justify-center items-center bg-no-repeat bg-center bg-cover z-50 fixed"
    style="display: none">
    <div class="container py-16 px-24 mx-auto flex items-center justify-center font-similarCentury">
        <div class="bg-white rounded-2xl h-popup-services">
            <div class="h-full w-full my-auto">
                <div class="flex flex-row justify-between px-5 py-2 my-2">
                    <h1 class="text-xl font-bold">Compute Infrastructure</h1>
                    <div id="close-data-apps" class="text-black cursor-pointer rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            class="h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                </div>
                <hr class="w-full h-0.5 bg-gray-200" />
                <div class="rounded-lg text-black p-5 m-6 flex flex-row">
                    <div class="w-1/2">
                        <img src="./Nominatix service_files/compute-infra-popup.d251a9c.png" alt="" />
                    </div>
                    <div class="w-3/4 leading-9 px-28">
                        <h1 class="text-lg font-bold">
                            We provide your Infrastructure technological needs and
                            expectation upfront
                        </h1>
                        <h1 class="text-lg font-bold mt-5">
                            Seat Management Services
                        </h1>
                        <p class="text-base">
                            end user computation, data center equipment
                        </p>
                        <h1 class="text-lg font-bold mt-5">
                            Flexible Capacity Services
                        </h1>
                        <p class="text-base">core network, enterprise storage</p>
                        <h1 class="text-lg font-bold mt-5">Consulting</h1>
                        <p class="text-base">deployment, support, maintenance</p>
                        <button
                            class="w-full bg-darkblue-nominatix text-center text-white font-semibold text-base p-3 mt-8 rounded-md">
                            Start your assesment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section
    class="bg-black transition ease-in-out delay-1000 bg-opacity-70 inset-0 modal justify-center items-center bg-no-repeat bg-center bg-cover z-50 fixed"
    style="display: none">
    <div class="container py-16 px-24 mx-auto flex items-center justify-center font-similarCentury">
        <div class="bg-white rounded-2xl h-popup-services">
            <div class="h-full w-full my-auto">
                <div class="flex flex-row justify-between px-5 py-2 my-2">
                    <h1 class="text-xl font-bold">Security Infrastructure</h1>
                    <div id="close-data-apps" class="text-black cursor-pointer rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            class="h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                </div>
                <hr class="w-full h-0.5 bg-gray-200" />
                <div class="rounded-lg text-black p-5 m-6 flex flex-row">
                    <div class="w-1/2">
                        <img src="./Nominatix service_files/security-infra-popup.fa84efe.png" alt="" />
                    </div>
                    <div class="w-3/4 leading-9 px-28">
                        <h1 class="text-lg font-bold">
                            Nominatix Cybersecurity Experts Ensure Your Safety With
                        </h1>
                        <h1 class="text-lg font-bold mt-5">
                            Platform &amp; Appliance
                        </h1>
                        <p class="text-base">
                            next gen firewall, endpoint protection, web application
                            firewall
                        </p>
                        <h1 class="text-lg font-bold mt-5">Cloud Based</h1>
                        <p class="text-base">
                            application whitelisting, anti ransomware
                        </p>
                        <h1 class="text-lg font-bold mt-5">Consulting</h1>
                        <p class="text-base">deployment, support, maintenance</p>
                        <button
                            class="w-full bg-darkblue-nominatix text-center text-white font-semibold text-base p-3 mt-8 rounded-md">
                            Start your assesment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section
    class="bg-black transition ease-in-out delay-1000 bg-opacity-70 inset-0 modal justify-center items-center bg-no-repeat bg-center bg-cover z-50 fixed"
    style="display: none">
    <div class="container py-16 px-24 mx-auto flex items-center justify-center font-similarCentury">
        <div class="bg-white rounded-2xl h-popup-services">
            <div class="h-full w-full my-auto">
                <div class="flex flex-row justify-between px-5 py-2 my-2">
                    <h1 class="text-xl font-bold">Data Application</h1>
                    <div id="close-data-apps" class="text-black cursor-pointer rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            class="h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                </div>
                <hr class="w-full h-0.5 bg-gray-200" />
                <div class="rounded-lg text-black p-5 m-6 flex flex-row">
                    <div class="w-1/2">
                        <img src="./Nominatix service_files/data-application-popup.ae23750.png" alt="" />
                    </div>
                    <div class="w-3/4 leading-9 px-28">
                        <h1 class="text-lg font-bold">
                            Step Up Data Agility to Maximize Your Return
                        </h1>
                        <h1 class="text-lg font-bold mt-5">Data Graph</h1>
                        <p class="text-base">#1 platform for connection data</p>
                        <h1 class="text-lg font-bold mt-5">Data Quality</h1>
                        <p class="text-base">data profiling, data cleansing</p>
                        <h1 class="text-lg font-bold mt-5">Consulting</h1>
                        <p class="text-base">
                            data integration, data migration, implementation
                        </p>
                        <button
                            class="w-full bg-darkblue-nominatix text-center text-white font-semibold text-base p-3 mt-8 rounded-md">
                            Start your assesment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section
    class="bg-black transition ease-in-out delay-1000 bg-opacity-70 inset-0 modal justify-center items-center bg-no-repeat bg-center bg-cover z-50 fixed"
    style="display: none">
    <div class="container pt-16 px-24 mx-auto flex items-center justify-center font-similarCentury">
        <div class="bg-white rounded-2xl h-popup-services">
            <div class="h-full w-full my-auto">
                <div class="flex flex-row justify-between px-5 py-2 my-2">
                    <h1 class="text-xl font-bold">Cloud Platform</h1>
                    <div id="close-data-apps" class="text-black cursor-pointer rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            class="h-6 w-6">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                </div>
                <hr class="w-full h-0.5 bg-gray-200" />
                <div class="rounded-lg text-black p-5 m-6 flex flex-row">
                    <div class="w-1/2">
                        <img src="./Nominatix service_files/cloud-platform-popup.1b4786a.png" alt="" />
                    </div>
                    <div class="w-3/4 leading-9 px-28">
                        <h1 class="text-lg font-bold">
                            Transitioning to Nominatix’s Cloud ServicesGives You
                        </h1>
                        <h1 class="text-lg font-bold mt-5">
                            Deployment &amp; Managed Services
                        </h1>
                        <p class="text-base">azure infra, office365</p>
                        <h1 class="text-lg font-bold mt-5">
                            Migration &amp; Integration
                        </h1>
                        <p class="text-base">identity, office productivity</p>
                        <h1 class="text-lg font-bold mt-5">Single Billing</h1>
                        <p class="text-base">billing aggregation service</p>
                        <button
                            class="w-full bg-darkblue-nominatix text-center text-white font-semibold text-base p-3 mt-8 rounded-md">
                            Start your assesment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</div>


@endsection