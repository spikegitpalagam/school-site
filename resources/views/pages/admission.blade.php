@extends('layouts.app')

@section('title', 'Admission | St. Bernadette Montessori Academy')

@section('content')

  <!-- ============ PAGE HEADER ============ -->
  <section class="bg-slate-900 py-14 px-6 text-center">
    <p class="text-amber-400 font-medium mb-2">Admission</p>
    <h1 class="text-white text-3xl md:text-4xl font-bold max-w-2xl mx-auto leading-snug">
      "Where Children's Intellectual Growth Accelerates and Practical Life Flourishes"
    </h1>
  </section>

  <!-- ============ ACTION CARDS: FORM + GUIDELINES ============ -->
  <section class="max-w-4xl mx-auto px-6 -mt-8">
    <div class="grid sm:grid-cols-2 gap-6">

      <a href="https://forms.gle/eRmqmSohHzWHErkt6" target="_blank"
         class="group bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center text-center hover:shadow-xl hover:-translate-y-1 transition">
        <div class="w-14 h-14 rounded-full bg-amber-100 flex items-center justify-center mb-4 group-hover:bg-amber-200 transition">
          <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
        </div>
        <h2 class="font-semibold text-slate-800 text-lg mb-2">Online Registration Form</h2>
        <p class="text-slate-500 text-sm mb-4">Fill out the official admission form to begin enrollment.</p>
        <span class="inline-flex items-center gap-1 text-amber-600 font-medium text-sm">
          Open form
          <svg class="w-4 h-4 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
          </svg>
        </span>
      </a>

      <a href="https://drive.google.com/file/d/1hfLqg7hb1FuDPj1BAXsb-Ec0a7s4kbal/view" target="_blank"
         class="group bg-white rounded-2xl shadow-lg p-8 flex flex-col items-center text-center hover:shadow-xl hover:-translate-y-1 transition">
        <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mb-4 group-hover:bg-slate-200 transition">
          <svg class="w-7 h-7 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
        </div>
        <h2 class="font-semibold text-slate-800 text-lg mb-2">SBMA FLEx Guidelines</h2>
        <p class="text-slate-500 text-sm mb-4">Read the school's guidelines document before enrolling.</p>
        <span class="inline-flex items-center gap-1 text-slate-700 font-medium text-sm">
          View PDF
          <svg class="w-4 h-4 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
          </svg>
        </span>
      </a>

    </div>
  </section>

  <!-- ============ REQUIREMENTS ============ -->
  <section class="max-w-4xl mx-auto px-6 py-14">
    <h2 class="text-2xl font-bold text-slate-800 mb-8 text-center">Requirements for New Students / Transferees</h2>

    <div class="grid sm:grid-cols-2 gap-5">

      <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5">
        <h3 class="font-semibold text-amber-700 mb-3">Preschool</h3>
        <ul class="text-slate-600 text-sm space-y-1.5">
          <li>» PSA Birth Certificate</li>
          <li>» Form 138 (Report Card), if any</li>
        </ul>
      </div>

      <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5">
        <h3 class="font-semibold text-amber-700 mb-3">Grade 1</h3>
        <ul class="text-slate-600 text-sm space-y-1.5">
          <li>» PSA Birth Certificate</li>
          <li>» ECCD Checklist</li>
          <li>» Form 138 (Report Card)</li>
        </ul>
      </div>

      <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5">
        <h3 class="font-semibold text-amber-700 mb-3">Grades 2–6</h3>
        <ul class="text-slate-600 text-sm space-y-1.5">
          <li>» PSA Birth Certificate</li>
          <li>» Form 138 (Report Card)</li>
          <li>» Form 137</li>
          <li>» Good Moral Certificate</li>
        </ul>
      </div>

      <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-5">
        <h3 class="font-semibold text-amber-700 mb-3">Junior High School</h3>
        <ul class="text-slate-600 text-sm space-y-1.5">
          <li>» PSA Birth Certificate</li>
          <li>» Form 138 (Report Card)</li>
          <li>» Form 137</li>
          <li>» Good Moral Certificate</li>
        </ul>
      </div>

    </div>

    <p class="text-center text-slate-500 text-sm mt-10">
      For further questions or inquiries, please visit the Admin office located at SBMA Main building or
      <a href="#" class="text-amber-700 underline">Contact Us</a>.
    </p>
  </section>

  <!-- ============ ENHANCED K-12 CURRICULUM ============ -->
  <section class="bg-white border-t border-slate-100">
    <div class="max-w-4xl mx-auto px-6 py-14">
      <h2 class="text-2xl font-bold text-slate-800 mb-3 text-center">Enhanced K-12 Curriculum</h2>
      <p class="text-slate-600 text-sm text-center max-w-2xl mx-auto mb-10">
        SBMA follows the Department of Education's K-12 Curriculum (DepEd Order No. 31, s. 2012) for
        Grade School through Junior High School, enriched with the Montessori teaching approach at the
        preschool level, and uses English as the medium of instruction inside and outside the classroom.
      </p>

      <!-- Preschool learning domains (accordion) -->
      <h3 class="font-semibold text-amber-700 mb-4">Preschool Learning Domains</h3>
      <p class="text-slate-500 text-xs mb-4">For Pre-Junior, Junior, Senior, and Advanced CASA learners (ages 2.5–6)</p>
      <div class="space-y-2 mb-12" x-data="{}">

        @php
          $domains = [
            'Character and Practical Life Development' => 'Invites learners to work on real-life situations that build independence, coordination, order, and concentration, alongside social skills and motor coordination through age-appropriate activities.',
            'Sensorial Life, Physical Well-Being and Motor Development' => 'Develops gross and fine motor skills and sharpens sensory-perceptual awareness through the five senses, refined through games, play, and manipulative activities.',
            'Social and Emotional Development' => 'Builds the ability to relate with peers and adults through play dates, stage programs, and group activities that foster empathy, self-awareness, and belonging.',
            'Language Arts and Literacy Development' => 'Covers reading, phonetic awareness, and oral/written language through songs, plays, storytelling, and games, supported by textbooks and workbooks.',
            'Mathematics (Numeracy Skills)' => 'Develops classifying, seriating, and basic addition/subtraction skills using concrete objects, building readiness to transition from concrete to abstract concepts.',
            'Science' => 'Builds observing, describing, comparing, and classifying skills, nurturing curiosity about the learner\'s surrounding environment.',
            'Arts' => 'Develops aesthetic sense and creative expression through drawing, painting, music, and movement.',
            'Geography' => 'Introduces the world\'s continents and countries, encouraging global awareness alongside entrepreneurship concepts for future readiness.',
          ];
        @endphp

        @foreach ($domains as $title => $description)
          <details class="group border border-slate-100 rounded-lg overflow-hidden">
            <summary class="cursor-pointer list-none flex items-center justify-between px-4 py-3 bg-slate-50 hover:bg-slate-100 transition font-medium text-slate-700 text-sm">
              {{ $title }}
              <svg class="w-4 h-4 text-slate-400 group-open:rotate-180 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </summary>
            <p class="px-4 py-3 text-slate-600 text-sm border-t border-slate-100">{{ $description }}</p>
          </details>
        @endforeach
      </div>

      <!-- Grade School / JHS subjects (accordion) -->
      <h3 class="font-semibold text-amber-700 mb-4">Grade School &amp; Junior High School Subjects</h3>
      <div class="space-y-2">

        @php
          $subjects = [
            'English Communication Arts' => 'Focuses on listening, speaking, reading, and writing, with an emphasis on communicative ability and literacy skills carried through to Junior High School.',
            'Filipino' => 'Naglalayong palawakin ang kakayahang komunikatibo at pahalagahan ang panitikang Filipino sa pamamagitan ng pakikinig, pagsasalita, pagbasa, at pagsulat.',
            'Mother Tongue (Grades 1–3)' => 'Builds communication skills in the learner\'s first language, covering vocabulary, language structure, and basic literary and informational texts.',
            'GMRC / ESP (Good Manners and Right Conduct / Edukasyon sa Pagpapakatao)' => 'Focuses on holistic character development — understanding, self-reflection, collaboration, and responsible decision-making.',
            'Mathematics' => 'Builds number sense, reasoning, and problem-solving skills, extending in Junior High School to algebra, geometry, probability, and statistics.',
            'Science' => 'Engages learners in participative, real-world learning to build scientific literacy, extending to Biology, Chemistry, Physics, and Earth/Space Science in Junior High.',
            'MAPEH (Music, Arts, Physical Education, Health)' => 'A performance- and activity-based program building artistic expression, physical fitness, sportsmanship, and health awareness.',
            'Araling Panlipunan' => 'Tumatalakay sa kasaysayan, kultura, at heograpiya ng Pilipinas, gayundin sa mga usaping panlipunan at pananagutang pansibiko.',
            'Computer Education (Grades 3–6)' => 'Develops technological literacy and responsible use of software and hardware through practical exercises.',
            'T.L.E. / E.P.P. (Grades 4–6, Junior High)' => 'Builds knowledge and skills in Agriculture, Entrepreneurship, ICT, Home Economics, and Industrial Arts for self, family, and community life.',
            'Research and Statistics (Grade 10)' => 'Develops critical thinking and problem-solving through quantitative and qualitative research methods.',
          ];
        @endphp

        @foreach ($subjects as $title => $description)
          <details class="group border border-slate-100 rounded-lg overflow-hidden">
            <summary class="cursor-pointer list-none flex items-center justify-between px-4 py-3 bg-slate-50 hover:bg-slate-100 transition font-medium text-slate-700 text-sm">
              {{ $title }}
              <svg class="w-4 h-4 text-slate-400 group-open:rotate-180 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </summary>
            <p class="px-4 py-3 text-slate-600 text-sm border-t border-slate-100">{{ $description }}</p>
          </details>
        @endforeach
      </div>

    </div>
  </section>

@endsection