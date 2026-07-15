@extends('layouts.app')

@section('title', 'St. Bernadette Montessori Academy | Learning Through Real-World Experience')

@section('content')

  <!-- ============ HERO ============ -->
  <section class="relative">
    <div id="track" class="flex h-[640px] transition-transform duration-700 ease-in-out">

      <div class="relative min-w-full h-full">
        <img src="{{ asset('images/hero/hero-1.jpg') }}" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-[#0F1B33]/60"></div>
      </div>

      <div class="relative min-w-full h-full">
        <img src="{{ asset('images/hero/hero-2.jpg') }}" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-[#0F1B33]/60"></div>
      </div>

      <div class="relative min-w-full h-full">
        <img src="{{ asset('images/hero/hero-3.jpg') }}" class="w-full h-full object-cover object-top">
        <div class="absolute inset-0 bg-[#0F1B33]/60"></div>
      </div>

      <div class="relative min-w-full h-full">
        <img src="{{ asset('images/hero/hero-4.jpg') }}" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-[#0F1B33]/60"></div>
      </div>
    </div>

    <!-- Overlaid text content (stays fixed while slides change behind it) -->
    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-6">
      <span class="inline-block border border-amber-400 text-amber-400 text-xs font-semibold tracking-widest uppercase px-4 py-1.5 rounded-full mb-6">
        Montessori &middot; Faith &middot; Excellence
      </span>

      <h1 class="font-serif text-white text-4xl md:text-6xl font-bold leading-tight max-w-4xl mb-6">
        Learning Through Real-World Experience
      </h1>

      <p class="text-slate-200 text-base md:text-lg max-w-2xl mb-8">
        At SBMA, education extends beyond the classroom — community partnerships, safety programs,
        and hands-on learning shape every child.
      </p>

      <div class="flex flex-col sm:flex-row gap-3">
        <a href="#" class="bg-amber-500 hover:bg-amber-400 text-[#0F1B33] font-semibold px-6 py-3 rounded-md transition">
          Our Philosophy
        </a>
        <a href="{{ route('admission') }}" class="border border-white/70 hover:border-white text-white font-semibold px-6 py-3 rounded-md transition">
          Schedule a Visit
        </a>
      </div>
    </div>

    <!-- Carousel arrows -->
    <button id="prevBtn" class="absolute left-4 top-1/2 -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white rounded-full w-10 h-10 flex items-center justify-center transition">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </button>
    <button id="nextBtn" class="absolute right-4 top-1/2 -translate-y-1/2 bg-black/30 hover:bg-black/50 text-white rounded-full w-10 h-10 flex items-center justify-center transition">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    </button>
  </section>

  <!-- ============ STATS BAR ============ -->
  <section class="bg-[#0F1B33] border-t border-slate-800">
    <div class="max-w-5xl mx-auto px-6 py-8 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
      <div>
        <p class="font-serif text-amber-400 text-3xl font-bold">2011</p>
        <p class="text-slate-300 text-sm mt-1">Year Established</p>
      </div>
      <div>
        <p class="font-serif text-amber-400 text-3xl font-bold">750+</p>
        <p class="text-slate-300 text-sm mt-1">Students Enrolled</p>
      </div>
      <div>
        <p class="font-serif text-amber-400 text-3xl font-bold">51+</p>
        <p class="text-slate-300 text-sm mt-1">Certified Educators</p>
      </div>
      <div>
        <p class="font-serif text-amber-400 text-3xl font-bold">2020</p>
        <p class="text-slate-300 text-sm mt-1">Asia Award Winner</p>
      </div>
    </div>
  </section>

@endsection

@push('scripts')
<script>
  const track = document.getElementById('track');
  const realSlideCount = track.children.length;
  const firstClone = track.children[0].cloneNode(true);
  track.appendChild(firstClone);

  let current = 0;
  let autoplayTimer;
  let isAnimating = false;

  function goTo(index) {
    if (isAnimating) return;
    isAnimating = true;
    current = index;
    track.style.transition = 'transform 0.7s ease-in-out';
    track.style.transform = `translateX(-${current * 100}%)`;
    resetAutoplay();
  }

  function next() { goTo(current + 1); }

  function prev() {
    if (isAnimating) return;
    if (current === 0) {
      track.style.transition = 'none';
      current = realSlideCount;
      track.style.transform = `translateX(-${current * 100}%)`;
      track.offsetHeight;
      goTo(realSlideCount - 1);
    } else {
      goTo(current - 1);
    }
  }

  track.addEventListener('transitionend', () => {
    isAnimating = false;
    if (current === realSlideCount) {
      track.style.transition = 'none';
      current = 0;
      track.style.transform = `translateX(0%)`;
      track.offsetHeight;
    }
  });

  function resetAutoplay() {
    clearInterval(autoplayTimer);
    autoplayTimer = setInterval(next, 6000);
  }

  document.getElementById('nextBtn').addEventListener('click', next);
  document.getElementById('prevBtn').addEventListener('click', prev);
  resetAutoplay();
</script>
@endpush