<!DOCTYPE html>
<html lang="hi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Himshikhar Vidyalaya | CBSE Affiliated School</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-800">

  <!-- Top Announcement Bar -->
  <div class="bg-blue-900 text-white text-xs md:text-sm py-2 px-4">
    <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-2">
      <div class="flex items-center space-x-4">
        <span><i class="fa-solid fa-phone mr-1.5 text-amber-400"></i> +91 98765 43210</span>
        <span><i class="fa-solid fa-envelope mr-1.5 text-amber-400"></i> info@himshikharvidyalaya.edu.in</span>
      </div>
      <div class="flex items-center space-x-3">
        <span class="bg-amber-500 text-blue-950 font-bold px-2.5 py-0.5 rounded text-xs animate-pulse">Admissions Open 2026-27</span>
        <a href="#fee-payment" class="hover:text-amber-300 transition">Fee Payment</a>
        <span>|</span>
        <a href="#gallery" class="hover:text-amber-300 transition">Gallery</a>
      </div>
    </div>
  </div>

  <!-- Main Navbar -->
  <header class="sticky top-0 z-50 bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-20">
        <!-- School Logo & Branding -->
        <a href="#" class="flex items-center space-x-3">
          <div class="w-12 h-12 bg-blue-900 text-white rounded-full flex items-center justify-center font-bold text-2xl shadow">
            <i class="fa-solid fa-graduation-cap"></i>
          </div>
          <div>
            <span class="text-xl md:text-2xl font-bold tracking-tight text-blue-900 block leading-tight">HIMSHIKHAR VIDYALAYA</span>
            <span class="text-xs text-slate-500 uppercase tracking-widest font-medium">CBSE Affiliated Senior Secondary School</span>
          </div>
        </a>

        <!-- Desktop Menu -->
        <nav class="hidden lg:flex items-center space-x-6 text-sm font-semibold text-slate-700">
          <a href="#" class="text-blue-700 hover:text-blue-900 transition">Home</a>
          <a href="#about" class="hover:text-blue-700 transition">About Us</a>
          <a href="#admissions" class="hover:text-blue-700 transition">Admissions</a>
          <a href="#academics" class="hover:text-blue-700 transition">Academics</a>
          <a href="#disclosure" class="hover:text-blue-700 transition">CBSE Disclosure</a>
          <a href="#downloads" class="hover:text-blue-700 transition">Downloads</a>
          <a href="#contact" class="hover:text-blue-700 transition">Contact</a>
          <a href="#admissions" class="bg-amber-500 hover:bg-amber-600 text-blue-950 px-4 py-2.5 rounded-lg font-bold shadow-sm transition">Apply Online</a>
        </nav>

        <!-- Mobile Menu Toggle Button -->
        <button id="mobile-menu-btn" class="lg:hidden text-2xl text-slate-700 focus:outline-none">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-slate-200 px-4 pt-2 pb-4 space-y-2 text-sm font-medium">
      <a href="#" class="block py-2 text-blue-700 font-bold">Home</a>
      <a href="#about" class="block py-2 text-slate-700 hover:text-blue-700">About Us</a>
      <a href="#admissions" class="block py-2 text-slate-700 hover:text-blue-700">Admissions</a>
      <a href="#academics" class="block py-2 text-slate-700 hover:text-blue-700">Academics</a>
      <a href="#disclosure" class="block py-2 text-slate-700 hover:text-blue-700">CBSE Mandatory</a>
      <a href="#downloads" class="block py-2 text-slate-700 hover:text-blue-700">Downloads</a>
      <a href="#contact" class="block py-2 text-slate-700 hover:text-blue-700">Contact</a>
      <a href="#admissions" class="block text-center bg-amber-500 text-blue-950 py-2.5 rounded-lg font-bold">Apply Online</a>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="relative bg-gradient-to-r from-blue-950 via-blue-900 to-indigo-950 text-white py-20 lg:py-28 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Hero Text -->
        <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
          <div class="inline-block bg-blue-800/80 border border-blue-600 px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider text-amber-300">
            Welcome to Himshikhar Vidyalaya
          </div>
          <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
            Open your child's mind to a <span class="text-amber-400">new school of thought</span>
          </h1>
          <p class="text-slate-300 text-base sm:text-lg max-w-2xl leading-relaxed">
            Nurturing young minds through innovative education that bridges traditional values with modern learning practices. Preparing tomorrow's leaders in a safe, creative, and inspiring environment.
          </p>
          <div class="flex flex-wrap justify-center lg:justify-start gap-4 pt-2">
            <a href="#admissions" class="bg-amber-500 hover:bg-amber-600 text-blue-950 font-bold px-7 py-3 rounded-lg shadow-lg transition">
              Register Now <i class="fa-solid fa-arrow-right ml-2"></i>
            </a>
            <a href="#about" class="bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold px-7 py-3 rounded-lg backdrop-blur-sm transition">
              Explore Campus
            </a>
          </div>
        </div>

        <!-- Hero Form Card (Admission Lead) -->
        <div class="lg:col-span-5 bg-white text-slate-800 p-6 sm:p-8 rounded-2xl shadow-2xl border border-slate-100" id="admissions">
          <div class="mb-5 text-center">
            <span class="text-xs font-bold uppercase text-amber-600 tracking-wider">Session 2026 - 2027</span>
            <h3 class="text-xl font-bold text-blue-950">Quick Admission Enquiry</h3>
          </div>
          <form onsubmit="event.preventDefault(); alert('Enquiry Submitted Successfully!');" class="space-y-4 text-sm">
           <div class="lg:col-span-5 bg-white text-slate-800 p-6 sm:p-8 rounded-2xl shadow-2xl border border-slate-100" id="admissions">
  <div class="mb-5 text-center">
    <span class="text-xs font-bold uppercase text-amber-600 tracking-wider">Session 2026 - 2027</span>
    <h3 class="text-xl font-bold text-blue-950">Quick Admission Enquiry</h3>
  </div>

  <form action="process-form.php" method="POST" class="space-y-4 text-sm">
    <div>
      <label class="block font-medium mb-1 text-slate-700">Student's Name *</label>
      <input type="text" name="student_name" required placeholder="Enter student's full name" class="w-full px-3.5 py-2.5 border rounded-lg" />
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      <div>
        <label class="block font-medium mb-1 text-slate-700">Admission For *</label>
        <select name="admission_class" required class="w-full px-3.5 py-2.5 border rounded-lg bg-white">
          <option value="">Select Class...</option>
          <option value="Nursery">Nursery</option>
          <option value="KG 1">KG 1</option>
          <option value="KG 2">KG 2</option>
          <option value="Class 1-5">Class 1 - 5</option>
          <option value="Class 6-8">Class 6 - 8</option>
          <option value="Class 9-10">Class 9 - 10</option>
          <option value="Class 11-12">Class 11 - 12</option>
        </select>
      </div>
      <div>
        <label class="block font-medium mb-1 text-slate-700">Mobile No *</label>
        <input type="tel" name="mobile" required placeholder="10-digit number" class="w-full px-3.5 py-2.5 border rounded-lg" />
      </div>
    </div>

    <div>
      <label class="block font-medium mb-1 text-slate-700">Parent's Email</label>
      <input type="email" name="email" placeholder="example@domain.com" class="w-full px-3.5 py-2.5 border rounded-lg" />
    </div>

    <div>
      <label class="block font-medium mb-1 text-slate-700">Address / City</label>
      <input type="text" name="address" placeholder="Locality, City" class="w-full px-3.5 py-2.5 border rounded-lg" />
    </div>

    <button type="submit" class="w-full bg-blue-900 hover:bg-blue-950 text-white font-bold py-3 rounded-lg shadow-md">
      Submit Enquiry
    </button>
  </form>
  </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Key Statistics Banner -->
  <section class="bg-white border-b border-slate-200 py-8 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        <div class="p-3">
          <div class="text-3xl font-extrabold text-blue-900">CBSE</div>
          <div class="text-xs uppercase font-medium text-slate-500 mt-1">Affiliation Curriculum</div>
        </div>
        <div class="p-3 border-l border-slate-200">
          <div class="text-3xl font-extrabold text-amber-500">Nur - 12th</div>
          <div class="text-xs uppercase font-medium text-slate-500 mt-1">Classes Available</div>
        </div>
        <div class="p-3 border-l border-slate-200">
          <div class="text-3xl font-extrabold text-blue-900">100%</div>
          <div class="text-xs uppercase font-medium text-slate-500 mt-1">Board Results</div>
        </div>
        <div class="p-3 border-l border-slate-200">
          <div class="text-3xl font-extrabold text-amber-500">15+</div>
          <div class="text-xs uppercase font-medium text-slate-500 mt-1">Years of Excellence</div>
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section class="py-16 bg-slate-50" id="about">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="space-y-5">
          <span class="text-amber-600 font-bold uppercase tracking-wider text-xs">About Himshikhar Vidyalaya</span>
          <h2 class="text-3xl font-bold text-blue-950">Empowering Students to Reach New Heights</h2>
          <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
            It is the prime task of a school to bring out the best in every child. The first step in this process is to restore a child's childhood and help them become self-possessed, disciplined individuals as well as valuable members of society.
          </p>
          <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
            Under our committed academic leadership, <strong>Himshikhar Vidyalaya</strong> stands as a premier CBSE-affiliated English medium institution. We provide a safe, supportive, and enriching environment that encourages every learner to achieve their academic potential and grow in confidence.
          </p>
          <div class="grid grid-cols-2 gap-4 pt-2">
            <div class="flex items-center space-x-3 text-slate-700">
              <i class="fa-solid fa-circle-check text-green-600"></i>
              <span class="font-medium text-sm">Experienced Faculty</span>
            </div>
            <div class="flex items-center space-x-3 text-slate-700">
              <i class="fa-solid fa-circle-check text-green-600"></i>
              <span class="font-medium text-sm">Smart Classrooms</span>
            </div>
            <div class="flex items-center space-x-3 text-slate-700">
              <i class="fa-solid fa-circle-check text-green-600"></i>
              <span class="font-medium text-sm">Science & Computer Labs</span>
            </div>
            <div class="flex items-center space-x-3 text-slate-700">
              <i class="fa-solid fa-circle-check text-green-600"></i>
              <span class="font-medium text-sm">Holistic Development</span>
            </div>
          </div>
        </div>
        <div class="relative">
          <div class="w-full h-80 sm:h-96 bg-gradient-to-tr from-blue-900 to-indigo-700 rounded-2xl shadow-xl flex items-center justify-center text-white p-8 text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
            <div>
              <i class="fa-solid fa-school text-6xl text-amber-400 mb-4"></i>
              <h4 class="text-2xl font-bold">Himshikhar Vidyalaya</h4>
              <p class="text-sm text-blue-200 mt-2">Where Knowledge Meets Excellence</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Key Pillars / Features Section -->
  <section class="py-16 bg-white" id="academics">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="text-amber-600 font-bold uppercase tracking-wider text-xs">Our Core Strengths</span>
        <h2 class="text-3xl font-bold text-blue-950 mt-1">Why Choose Himshikhar Vidyalaya</h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Feature 1 -->
        <div class="p-6 rounded-xl border border-slate-200 hover:shadow-xl transition-all duration-300 group bg-slate-50">
          <div class="w-14 h-14 bg-blue-100 text-blue-900 rounded-xl flex items-center justify-center text-2xl mb-5 group-hover:bg-blue-900 group-hover:text-white transition">
            <i class="fa-solid fa-brain"></i>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2">360º Learning Method</h3>
          <p class="text-slate-600 text-sm leading-relaxed">
            Scientifically designed curriculum focused on conceptual clarity, creative thinking, and practical application.
          </p>
        </div>

        <!-- Feature 2 -->
        <div class="p-6 rounded-xl border border-slate-200 hover:shadow-xl transition-all duration-300 group bg-slate-50">
          <div class="w-14 h-14 bg-amber-100 text-amber-700 rounded-xl flex items-center justify-center text-2xl mb-5 group-hover:bg-amber-600 group-hover:text-white transition">
            <i class="fa-solid fa-shield-halved"></i>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2">24/7 Security & Surveillance</h3>
          <p class="text-slate-600 text-sm leading-relaxed">
            Full CCTV-monitored campus, safe GPS-enabled transport facility, and dedicated student safety protocols.
          </p>
        </div>

        <!-- Feature 3 -->
        <div class="p-6 rounded-xl border border-slate-200 hover:shadow-xl transition-all duration-300 group bg-slate-50">
          <div class="w-14 h-14 bg-green-100 text-green-700 rounded-xl flex items-center justify-center text-2xl mb-5 group-hover:bg-green-700 group-hover:text-white transition">
            <i class="fa-solid fa-chalkboard-user"></i>
          </div>
          <h3 class="text-lg font-bold text-slate-900 mb-2">Expert & Caring Faculty</h3>
          <p class="text-slate-600 text-sm leading-relaxed">
            Highly qualified educators giving individual attention to cultivate each student's personal potential.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-blue-950 text-slate-300 pt-16 pb-8 border-t-4 border-amber-500" id="contact">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
        <!-- Col 1: About -->
        <div class="space-y-4">
          <div class="flex items-center space-x-2">
            <i class="fa-solid fa-graduation-cap text-2xl text-amber-400"></i>
            <h3 class="text-lg font-bold text-white tracking-wide">HIMSHIKHAR VIDYALAYA</h3>
          </div>
          <p class="text-xs text-slate-400 leading-relaxed">
            Committed to providing holistic education, fostering academic excellence, and nurturing future global leaders.
          </p>
        </div>

        <!-- Col 2: Quick Links -->
        <div>
          <h4 class="text-sm font-semibold uppercase tracking-wider text-white mb-4 border-b border-blue-800 pb-2">Quick Links</h4>
          <ul class="space-y-2 text-xs">
            <li><a href="#" class="hover:text-amber-400 transition">Home</a></li>
            <li><a href="#about" class="hover:text-amber-400 transition">About Us</a></li>
            <li><a href="#admissions" class="hover:text-amber-400 transition">Admission Process</a></li>
            <li><a href="#academics" class="hover:text-amber-400 transition">Curriculum & Rules</a></li>
            <li><a href="#disclosure" class="hover:text-amber-400 transition">Mandatory Public Disclosure</a></li>
          </ul>
        </div>

        <!-- Col 3: Student Resources -->
        <div>
          <h4 class="text-sm font-semibold uppercase tracking-wider text-white mb-4 border-b border-blue-800 pb-2">Student Corner</h4>
          <ul class="space-y-2 text-xs">
            <li><a href="#" class="hover:text-amber-400 transition">Academic Calendar</a></li>
            <li><a href="#" class="hover:text-amber-400 transition">Time-Table & Syllabus</a></li>
            <li><a href="#" class="hover:text-amber-400 transition">Book List</a></li>
            <li><a href="#" class="hover:text-amber-400 transition">Fee Structure</a></li>
            <li><a href="#" class="hover:text-amber-400 transition">Online Fee Payment</a></li>
          </ul>
        </div>

        <!-- Col 4: Contact Info -->
        <div>
          <h4 class="text-sm font-semibold uppercase tracking-wider text-white mb-4 border-b border-blue-800 pb-2">Contact Us</h4>
          <ul class="space-y-3 text-xs text-slate-400">
            <li class="flex items-start space-x-2">
              <i class="fa-solid fa-location-dot text-amber-400 mt-1"></i>
              <span>Himshikhar Vidyalaya Campus, Main Road, City – 490001</span>
            </li>
            <li class="flex items-center space-x-2">
              <i class="fa-solid fa-phone text-amber-400"></i>
              <span>+91 000000 / 0000000</span>
            </li>
            <li class="flex items-center space-x-2">
              <i class="fa-solid fa-envelope text-amber-400"></i>
              <span>admission@himshikharvidyalaya.edu.in</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="border-t border-blue-900 pt-6 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-3">
        <p>© 2026 Himshikhar Vidyalaya. All Rights Reserved.</p>
        <div class="flex space-x-4">
          <a href="#" class="hover:text-slate-300">Privacy Policy</a>
          <span>•</span>
          <a href="#" class="hover:text-slate-300">Terms of Use</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Script for Mobile Menu Toggle -->
  <script>
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    menuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });
  </script>
</body>
</html>