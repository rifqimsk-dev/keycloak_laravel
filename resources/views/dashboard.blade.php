<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Welcome · SSO Keycloak</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
  <style>
    :root{--glass-bg: rgba(255,255,255,0.06);}
    body{font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial}
    /* subtle animated gradient */
    .bg-animated{
      background: linear-gradient(120deg,#0ea5a4 0%, #7c3aed 30%, #06b6d4 60%, #ef4444 100%);
      background-size: 300% 300%;
      animation: gradientAnim 12s ease infinite;
    }
    @keyframes gradientAnim{
      0%{background-position:0% 50%}
      50%{background-position:100% 50%}
      100%{background-position:0% 50%}
    }
    /* floating shapes */
    .float-1{filter: blur(28px); opacity: .18}
    .float-2{filter: blur(36px); opacity: .12}
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 flex items-center justify-center">
  <div class="absolute inset-0 bg-animated mix-blend-screen" aria-hidden></div>

  <!-- decorative blobs -->
  <svg class="absolute left-10 top-10 w-80 h-80 float-1" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden>
    <circle cx="200" cy="200" r="200" fill="white" />
  </svg>
  <svg class="absolute right-10 bottom-10 w-72 h-72 float-2" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden>
    <rect x="0" y="0" width="400" height="400" rx="80" fill="white" />
  </svg>

  <main class="relative z-10 w-full max-w-3xl px-6">
    <div class="backdrop-blur-md rounded-2xl border border-white/10 shadow-2xl p-10 md:p-16 bg-[color:var(--glass-bg)]">
      <header class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-white/30 to-white/10 flex items-center justify-center shadow-inner">
          <svg width="30" height="30" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden>
            <path d="M12 2L20 6v6c0 5-3.5 9.5-8 10-4.5-.5-8-5-8-10V6l8-4z" fill="white" opacity="0.95"/>
          </svg>
        </div>
        <div>
          <h1 class="text-3xl md:text-4xl font-extrabold text-white leading-tight">Welcome</h1>
          <p class="mt-1 text-sm text-white/70">SSO Implementation for Laravel using Keycloak</p>
        </div>
      </header>

      <section class="mt-8 md:mt-12 grid md:grid-cols-2 gap-6 items-center">
        <div>
          <p class="text-sm text-white/70">A simple, modern welcome screen designed with Tailwind CSS — clean, responsive, and easy to integrate into your Laravel app. Use this as a landing page for your SSO flow.</p>

          <div class="mt-6 flex flex-wrap gap-3">
            <a href="https://github.com/surisalbi" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 border border-white/10 hover:bg-white/5 transition">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden>
                <path d="M12 .5C5.65.5.5 5.65.5 12c0 5.08 3.29 9.38 7.86 10.91.58.11.79-.25.79-.56 0-.28-.01-1.02-.02-2-3.2.7-3.88-1.54-3.88-1.54-.53-1.34-1.3-1.7-1.3-1.7-1.06-.73.08-.71.08-.71 1.17.08 1.79 1.2 1.79 1.2 1.04 1.78 2.72 1.27 3.38.97.11-.76.41-1.27.75-1.56-2.56-.29-5.26-1.28-5.26-5.68 0-1.26.45-2.29 1.2-3.1-.12-.29-.52-1.46.11-3.05 0 0 .98-.31 3.2 1.19.93-.26 1.93-.4 2.92-.4s1.99.14 2.92.4c2.22-1.5 3.2-1.19 3.2-1.19.63 1.59.23 2.76.11 3.05.75.81 1.2 1.84 1.2 3.1 0 4.41-2.71 5.39-5.29 5.67.42.36.79 1.07.79 2.16 0 1.56-.01 2.81-.01 3.19 0 .31.21.68.8.56C20.71 21.38 24 17.08 24 12 24 5.65 18.35.5 12 .5z"/>
              </svg>
              <span class="text-sm font-medium text-white">github: surisalbi</span>
            </a>

            <a href="#" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/6 border border-white/6 hover:bg-white/8 transition">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden>
                <path d="M3 7v10a4 4 0 0 0 4 4h10" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M7 3h10v4H7z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <span class="text-sm font-medium text-white/90">Get started</span>
            </a>

            <a href="{{ url('/logout') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-red-500/80 hover:bg-red-500 text-white transition shadow-lg shadow-red-900/30">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H3m12 0l-4-4m4 4l-4 4m6-10h2a2 2 0 012 2v8a2 2 0 01-2 2h-2" />
              </svg>
              <span class="text-sm font-medium">Logout</span>
            </a>
          </div>

          <footer class="mt-6 text-xs text-white/60">by <span class="font-semibold">Rifqi Rifaldi</span></footer>
        </div>

        <div class="p-6 rounded-xl bg-gradient-to-br from-white/3 to-white/2 border border-white/6">
          <div class="text-white">
            <h3 class="text-lg font-semibold">SSO Quick Info</h3>
            <ul class="mt-3 space-y-2 text-sm text-white/70">
              <li>• Integrate Keycloak as your identity provider</li>
              <li>• Laravel-friendly routes for login / callback</li>
              <li>• Stateless APIs & session-based apps supported</li>
            </ul>

            <div class="mt-4 text-xs text-white/60">Use this view as a landing screen while users authenticate via Keycloak.</div>
          </div>
        </div>
      </section>
    </div>
  </main>

  <script>
    // small accessibility: focus outline for keyboard users
    document.documentElement.classList.add('focus:outline-none');
  </script>
</body>
</html>
