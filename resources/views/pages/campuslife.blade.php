@extends('layouts.app')

@section('title', 'Campus Life | St. Bernadette Montessori Academy')

@section('content')

  <!-- ============ PAGE HEADER ============ -->
  <section class="bg-slate-900 py-14 px-6 text-center">
    <p class="text-amber-400 font-medium mb-2 tracking-widest">SNAPSHOTS</p>
    <h1 class="text-white text-3xl md:text-4xl font-bold">Campus Life</h1>
    <a href="{{ route('admission') }}" class="inline-block mt-6 bg-amber-500 hover:bg-amber-600 text-white px-6 py-2.5 rounded-full font-medium transition">Enroll Now!</a>
  </section>

  <!-- ============ PHOTO GALLERY ============ -->
  <section class="max-w-6xl mx-auto px-6 py-12">
    <div id="gallery" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2">
      <!-- Images are inserted by JS below from the photos array -->
    </div>
  </section>
<!-- ============ FACEBOOK FEED ============ -->
<section class="max-w-2xl mx-auto px-6 py-12">
  <h2 class="text-2xl font-bold text-slate-800 mb-6 text-center">Latest from our Facebook Page</h2>

  <div id="fb-root"></div>
  <script async defer crossorigin="anonymous"
    src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v19.0">
  </script>

  <div class="fb-page flex justify-center"
       data-href="https://www.facebook.com/1sbma"
       data-tabs="timeline"
       data-width="500"
       data-height="600"
       data-small-header="false"
       data-adapt-container-width="true"
       data-hide-cover="false"
       data-show-facepile="true">
    <blockquote cite="https://www.facebook.com/1sbma" class="fb-xfbml-parse-ignore">
      <a href="https://www.facebook.com/1sbma">St. Bernadette Montessori Academy</a>
    </blockquote>
  </div>
</section>
  <!-- ============ LIGHTBOX ============ -->

  <div id="lightbox" class="hidden fixed inset-0 bg-black/90 z-[100] flex items-center justify-center px-4">
    <button id="lbClose" class="absolute top-5 right-6 text-white/80 hover:text-red-500">
      <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <button id="lbPrev" class="absolute left-3 md:left-6 top-1/2 -translate-y-1/2 bg-white/10 hover:bg-white/20 text-white rounded-full w-11 h-11 flex items-center justify-center">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </button>
    <img id="lbImage" src="" class="max-h-[85vh] max-w-[85vw] rounded-lg object-contain">
    <button id="lbNext" class="absolute right-3 md:right-6 top-1/2 -translate-y-1/2 bg-white/10 hover:bg-white/20 text-white rounded-full w-11 h-11 flex items-center justify-center">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    </button>
  </div>

@endsection

@push('scripts')
<script>
  const photos = [
    "https://sbma.edu.ph/assets/images/dsc0571-2-2000x1333-800x533.jpg",
    "https://sbma.edu.ph/assets/images/dsc0584-1-2000x1333-800x533.jpg",
    "https://sbma.edu.ph/assets/images/dsc0662-2000x1333-800x533.jpg",
    "https://sbma.edu.ph/assets/images/dsc0780-2-1024x683-800x534.jpg",
    "https://sbma.edu.ph/assets/images/dsc0923-2-2000x1333-800x533.jpg",
    "https://sbma.edu.ph/assets/images/dsc0941-2000x1333-800x533.jpg",
    "https://sbma.edu.ph/assets/images/38200122-2124117451140028-6299043287361650688-n-1-960x720-800x600.jpg",
    "https://sbma.edu.ph/assets/images/dsc0051-1-2000x1333-800x533.jpg",
    "https://sbma.edu.ph/assets/images/dsc0102-2-2000x1333-800x533.jpg",
    "https://sbma.edu.ph/assets/images/dsc0185-2-2000x1333-800x533.jpg",
    "https://sbma.edu.ph/assets/images/dsc0358-2-2000x1333-800x533.jpg",
    "https://sbma.edu.ph/assets/images/dsc0463-2000x1333-800x533.jpg",
  ];

  const gallery = document.getElementById('gallery');
  photos.forEach((src, i) => {
    const img = document.createElement('img');
    img.src = src;
    img.loading = 'lazy';// lazy loading for performance
    img.className = 'w-full h-40 sm:h-44 object-cover rounded-lg cursor-pointer hover:opacity-80 transition';
    img.addEventListener('click', () => openLightbox(i));
    gallery.appendChild(img);
  });

  const lightbox = document.getElementById('lightbox');
  const lbImage = document.getElementById('lbImage');
  let currentIndex = 0;

  function openLightbox(index) {
    currentIndex = index;
    lbImage.src = photos[currentIndex];
    lightbox.classList.remove('hidden');
  }

  function closeLightbox() {
    lightbox.classList.add('hidden');
  }

  function showNext() {
    currentIndex = (currentIndex + 1) % photos.length;
    lbImage.src = photos[currentIndex];
  }

  function showPrev() {
    currentIndex = (currentIndex - 1 + photos.length) % photos.length;
    lbImage.src = photos[currentIndex];
  }

  document.getElementById('lbClose').addEventListener('click', closeLightbox);
  document.getElementById('lbNext').addEventListener('click', showNext);
  document.getElementById('lbPrev').addEventListener('click', showPrev);

  lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) closeLightbox();
    if(e.target === lbImage) showNext();
    });

  //pag and na-click is 
  document.addEventListener('keydown', (e) => {
    if (lightbox.classList.contains('hidden')) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowRight') showNext();
    if (e.key === 'ArrowLeft') showPrev();
  });
</script>
@endpush
