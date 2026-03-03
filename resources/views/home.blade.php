<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="A new web page">
    <meta name="robots" content="index, follow">
    <link rel="icon" href="favicon.ico">
    <title>Rodro | Full stack developer</title>
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
      .font-poppins {
        font-family: "Poppins", sans-serif;
      }
    </style>
</head>
<body class="font-poppins bg-white">
  <div class="p-2 bg-white flex justify-between items-center">
    <h1 class="text-[20px] font-bold text-left text-gray-800">Rodro <span class="text-[#6E06F2]">Dev</span></h1>
  </div>
  <div class="border-t border-gray-300"></div>
  <div class="flex flex-col p-5">
    <h1 class="text-[24px] text-left text-gray-700 mt-20 font-medium">Hey, i'm Rodro</h1>
    <h1 class="text-[45px] font-bold text-left text-[#6E06F2]">Full <span class="text-gray-800">Stack</span></h1>
    <h1 class="text-[45px] font-bold text-left text-gray-800 -mt-5">Developer</h1>
    <h1 class="mt-5 text-[17px] font-normal text-left text-gray-600">I'm a full stack developer based in bangladesh, I'll help you build beautiful websites your users will love.</h1>
    <div class="flex gap-4 mt-5">
      <a href="">
        <h1 class="px-3 py-2 text-white font-medium bg-[#6E06F2] rounded-md">Get in touch</h1>
      </a>
      <a href="">
        <h1 class="px-5 py-2 text-gray-700 font-medium bg-white border border-gray-600 rounded-md transition-all duration-300">Browse Projects</h1>
      </a>
    </div>
    <div class="flex justify-center items-center mt-15">
    <img src="{{ asset('storage/0x51HAEDvfyvtBcuM28afgPiKcU.webp') }}" alt="Portfoilo" class="rounded-full border border-[#6E06F2]/60 p-4" width="400" height="400">
    </div>
    {{-- project --}}
    <div class="flex flex-col mt-20">
      <h1 class="text-gray-700 text-4xl font-bold">Projects<span class="text-[#6E06F2]">.</span></h1>
      {{-- TaskFlow --}}
      <div class="flex flex-col mt-10">
        <img src="{{ asset('storage/cRf6OhI78D9fHIZyhDlqODIP0.webp') }}" width="500" class="rounded-2xl">
        <a href="">
          <h1 class="text-2xl text-gray-800 font-bold mt-4">TaskFlow</h1>
        </a>
        <h1 class="text-[17px] text-gray-700 font-normal text-left mt-1">Task management system with drag-and-drop, real-time collaboration, and responsive layout.</h1>
      </div>
      <div class="flex flex-col mt-10">
        <img src="{{ asset('storage/qO1zYSdp36H8P8ueXy1s7somMo.webp') }}" width="500" class="rounded-2xl">
        <a href="">
          <h1 class="text-2xl text-gray-800 font-bold mt-4">EcoCart</h1>
        </a>
        <h1 class="text-[17px] text-gray-700 font-normal text-left mt-1">E-commerce platform promoting eco-friendly products with payment integration.</h1>
      </div>
      <div class="flex flex-col mt-10">
        <img src="{{ asset('storage/citbKyOjpLk3wbILpmphOhJ0QDM.webp') }}" width="500" class="rounded-2xl">
        <a href="">
          <h1 class="text-2xl text-gray-800 font-bold mt-4">EventBanner</h1>
        </a>
        <h1 class="text-[17px] text-gray-700 font-normal text-left mt-1">Event planning web application, enabling users to organise and manage events effortlessly.</h1>
      </div>
      <div class="flex flex-col mt-10">
        <img src="{{ asset('storage/70LfSwFBkXSEkRPwrZ5LQ0MU7Us.webp') }}" width="500" class="rounded-2xl">
        <a href="">
          <h1 class="text-2xl text-gray-800 font-bold mt-4">FoodieFinder</h1>
        </a>
        <h1 class="text-[17px] text-gray-700 font-normal text-left mt-1">Modern-looking restaurant discovery platform featuring real-time search, reviews, and ratings.</h1>
      </div>
    </div>
    {{-- Experiance --}}
    <div class="flex flex-col mt-25">
      <h1 class="text-3xl text-gray-800 font-bold text-left">Experience<span class="text-[#6E06F2]">.</span></h1>
      <h1 class="text-[20px] text-gray-800 font-normal text-left mt-5">Engineer <span class="text-[#6E06F2]">@ apple</span></h1>
      <h1 class="text-[14px] font-medium text-gray-700">May 2026 - present</h1>
      <div class="flex flex-col mt-10">
        <div class="flex items-center gap-5">
          <i class="fa-solid fa-check text-[#6E06F2] text-[20px]"></i>
          <h1 class="text-[16px] font-normal text-gray-600">Developed and shipped highly interactive web applications for Apple Music using Ember.js</h1>
        </div>
        <div class="flex items-center gap-5 mt-5">
          <i class="fa-solid fa-check text-[#6E06F2] text-[20px]"></i>
          <h1 class="text-[16px] font-normal text-gray-600">Built and shipped the Apple Music Extension within Facebook Messenger leveraging third-party and internal APIs</h1>
        </div>
        <div class="flex items-center gap-5 mt-5">
          <i class="fa-solid fa-check text-[#6E06F2] text-[20px]"></i>
          <h1 class="text-[16px] font-normal text-gray-600">Contributed extensively to MusicKit.js, a JavaScript framework that allows developers to add an Apple Music player to their web apps</h1>
        </div>
      </div>
    </div>
    <div class="flex flex-col mt-30">
      <h1 class="text-gray-800 font-bold text-3xl">Skills<span class="text-[#6E06F2]">.</span></h1>
      <h1 class="text-[20px] font-bold text-left text-gray-800 mt-5">Web Design</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-2">UI/UX Design</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-1">Responsive Design</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-1">Wireframing</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-1">User Research</h1>
      <h1 class="text-[20px] font-bold text-left text-gray-800 mt-5">Frontend</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-2">JavaScript</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-1">React.js</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-1">NextJS</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-1">CSS3</h1>
      <h1 class="text-[20px] font-bold text-left text-gray-800 mt-5">Backend</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-2">NodeJS</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-1">MongoDB</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-1">ExpressJS</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-1">Vercel</h1>
      <h1 class="text-[20px] font-bold text-left text-gray-800 mt-5">Soft Skills</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-2">Effective communication</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-1">Collaboration</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-1">Commitment</h1>
      <h1 class="text-[16px] font-normal text-left text-gray-700 mt-1">Leadership</h1>
    </div>
    {{-- Mystory --}}
    <div class="flex flex-col mt-40">
      <h1 class="text-gray-800 font-bold text-left text-3xl">My Story</h1>
      <h1 class="text-[18px] font-normal text-gray-800 text-left">My journey as a front-end developer started back in 2010, working as a <span class="text-[#6E06F2]">Freelancer</span> <span class="text-gray-800">for clients all over the world for several years.</span></h1>
      <h1 class="text-[18px] font-normal text-gray-800 text-left mt-5">After being on my own for a while, I decided to enter the corporate world, and I started working as a software developer at <span class="text-[#6E06F2]">Webflow</span><span class="text-gray-800">, the same platform I was using with my freelance clients.</span></h1>
      <h1 class="text-[18px] font-normal text-gray-800 text-left mt-5">After some exciting months of work at Webflow, I decided to transition to <span class="text-[#6E06F2]">Stripe</span><span class="text-gray-800">, where I returned what I love: front-end development. </span></h1>
      <h1 class="text-[18px] font-normal text-gray-800 text-left mt-5">My <span class="text-[#6E06F2]">success</span> <span class="text-gray-800">quickly compounded I started receiving job offers from the biggest names in the industry.</span></h1>
      <h1 class="text-[18px] font-normal text-gray-800 text-left mt-5">All these opportunities led me to travel the world. Eventually, however, I decided to settle down for a more calm and simple routine, and I'm now working at Apple. And you know what? I love what I do! 💜</h1>
    </div>
  </div>
  {{-- Footer --}}
  <div class="flex flex-col mt-30">
    <div class="flex justify-center items-center gap-5">
      <h1 class="text-[#6E06F2] font-bold text-[18px]">Home</h1>
      <a href="">
        <h1 class="text-gray-600 font-bold text-[18px]">Projects</h1>
      </a>
      <a href="">
        <h1 class="text-gray-600 font-bold text-[18px]">About</h1>
      </a>
      <a href="">
        <h1 class="text-gray-600 font-bold text-[18px]">Contact</h1>
      </a>
    </div>
  </div>
</body>
</html>