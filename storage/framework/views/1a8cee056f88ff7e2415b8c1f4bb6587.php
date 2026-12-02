<!DOCTYPE html>
<html lang="tr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>EFOR MAKİNA | GİRİŞ</title>

  
  <?php echo $__env->make('backend.layouts.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      important: true,
      theme: {
        extend: {
          colors: {
            efor: { red: '#e63a19', orange: '#f39a14', dark: '#1f2029' },
          },
          fontFamily: {
            sans: ['Nunito', 'ui-sans-serif', 'system-ui', 'sans-serif'],
          },
          keyframes: { spinSlow: { to: { transform: 'rotate(360deg)' } } },
          animation: { 'spin-slow': 'spinSlow 50s linear infinite' },
        },
      },
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen font-sans antialiased bg-slate-100 relative overflow-x-hidden">

  
  <svg width="0" height="0" class="absolute" aria-hidden="true">
    <symbol id="gear" viewBox="0 0 24 24">
      <path fill="currentColor" d="M12 8.5A3.5 3.5 0 1 0 12 15.5 3.5 3.5 0 0 0 12 8.5Zm9.4 4.1-1.9-.3a7.7 7.7 0 0 0-.7-1.7l1.1-1.5a.8.8 0 0 0-.1-1l-1.4-1.4a.8.8 0 0 0-1-.1l-1.5 1.1a7.7 7.7 0 0 0-1.7-.7l-.3-1.9a.8.8 0 0 0-.8-.6h-2a.8.8 0 0 0-.8.6l-.3 1.9c-.6.2-1.2.4-1.7.7L6.8 6.7a.8.8 0 0 0-1 .1L4.4 8.2a.8.8 0 0 0-.1 1l1.1 1.5c-.3.5-.5 1.1-.7 1.7l-1.9.3a.8.8 0 0 0-.6.8v2c0 .4.3.7.6.8l1.9.3c.2.6.4 1.2.7 1.7l-1.1 1.5a.8.8 0 0 0 .1 1l1.4 1.4c.3.3.7.3 1 .1l1.5-1.1c.5.3 1.1.5 1.7.7l.3 1.9c.1.4.4.6.8.6h2c.4 0 .7-.3.8-.6l.3-1.9c.6-.2 1.2-.4 1.7-.7l1.5 1.1c.3.2.7.2 1-.1l1.4-1.4c.3-.3.3-.7.1-1l-1.1-1.5c.3-.5.5-1.1.7-1.7l1.9-.3c.4-.1.6-.4.6-.8v-2a.8.8 0 0 0-.6-.8Z"/>
    </symbol>
  </svg>

  
  <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    <svg class="absolute -top-40 -right-40 h-[32rem] w-[32rem] text-slate-900/[0.03]"><use href="#gear"/></svg>
    <svg class="absolute -bottom-48 -left-40 h-[36rem] w-[36rem] text-slate-900/[0.03]"><use href="#gear"/></svg>
  </div>

  <main class="relative z-10 flex min-h-screen items-center justify-center px-4 py-10">
    <div class="w-full max-w-4xl overflow-hidden rounded-2xl border border-solid border-slate-200/70 bg-white shadow-xl shadow-slate-900/10 grid md:grid-cols-2">

      
      <section class="relative hidden md:flex flex-col items-center justify-center overflow-hidden bg-gradient-to-br from-efor-red via-orange-500 to-efor-orange p-10 text-center">
        <svg class="absolute -bottom-24 -left-24 h-80 w-80 text-white/10 animate-spin-slow"><use href="#gear"/></svg>
        <svg class="absolute -top-16 -right-16 h-52 w-52 text-white/10 animate-spin-slow" style="animation-direction:reverse"><use href="#gear"/></svg>

        <div class="relative">
          <div class="mx-auto mb-8 flex h-44 w-44 items-center justify-center rounded-full bg-white p-5 shadow-xl shadow-black/20 ring-8 ring-white/20">
            
            <img src="<?php echo e(asset('frontend/images/logo/logo.png')); ?>" alt="Efor Makina" class="block max-h-full max-w-full object-contain">
          </div>
          <h2 class="m-0 text-2xl font-extrabold text-white tracking-tight">Efor Makina</h2>
          <p class="mt-2 mb-0 text-sm leading-relaxed text-white/80">
            Yönetim paneline giriş yaparak içeriklerinizi ve ürünlerinizi yönetebilirsiniz.
          </p>
        </div>
      </section>

      
      <section class="flex flex-col justify-center p-8 sm:p-12">

        
        <div class="md:hidden mb-6 flex justify-center">
          <img src="<?php echo e(asset('frontend/images/logo/')); ?>" alt="Efor Makina" class="block h-20 object-contain">
        </div>

        <header class="mb-8">
          <h1 class="m-0 text-3xl font-extrabold text-efor-dark tracking-tight">HOŞGELDİNİZ</h1>
          <p class="mt-1.5 mb-0 text-sm text-slate-500">Devam etmek için hesabınıza giriş yapın.</p>
        </header>

        <?php if(session('status')): ?>
          <div class="mb-5 rounded-xl border border-solid border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            <?php echo e(session('status')); ?>

          </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-5" id="loginForm">
          <?php echo csrf_field(); ?>

          
          <div>
            <label for="exampleInputEmail" class="mb-1.5 block text-sm font-semibold text-slate-700">E-posta</label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                <svg class="block h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.24a2.25 2.25 0 0 1-1.07 1.92l-7.5 4.62a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.92V6.75"/></svg>
              </span>
              <input type="email" id="exampleInputEmail" name="email" value="<?php echo e(old('email')); ?>"
                     required autocomplete="email" autofocus
                     placeholder="E-Posta Adresinizi Giriniz..."
                     class="w-full rounded-xl border border-solid bg-slate-50/60 py-3 pl-12 pr-4 text-sm text-slate-800 placeholder-slate-400 outline-none transition
                            focus:bg-white focus:border-efor-red focus:ring-4 focus:ring-efor-red/15
                            <?php echo e($errors->has('email') ? 'border-red-400' : 'border-slate-200'); ?>">
            </div>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <p class="mt-1.5 mb-0 text-xs font-semibold text-red-600" role="alert"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          
          <div>
            <label for="exampleInputPassword" class="mb-1.5 block text-sm font-semibold text-slate-700">Şifre</label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                <svg class="block h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
              </span>
              <input type="password" id="exampleInputPassword" name="password"
                     required autocomplete="current-password"
                     placeholder="Şifrenizi Giriniz..."
                     class="w-full rounded-xl border border-solid bg-slate-50/60 py-3 pl-12 pr-12 text-sm text-slate-800 placeholder-slate-400 outline-none transition
                            focus:bg-white focus:border-efor-red focus:ring-4 focus:ring-efor-red/15
                            <?php echo e($errors->has('password') ? 'border-red-400' : 'border-slate-200'); ?>">
              <button type="button" id="togglePassword" aria-label="Şifreyi göster/gizle"
                      class="absolute inset-y-0 right-0 flex items-center border-0 bg-transparent pr-4 text-slate-400 hover:text-efor-red transition cursor-pointer">
                <svg id="eyeOpen" class="block h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.04 12.32a1 1 0 0 1 0-.64C3.42 8.2 7.36 5.25 12 5.25s8.58 2.95 9.96 6.43a1 1 0 0 1 0 .64C20.58 15.8 16.64 18.75 12 18.75s-8.58-2.95-9.96-6.43Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                <svg id="eyeClosed" class="hidden h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.22A10.48 10.48 0 0 0 1.93 12c1.29 3.6 5.07 6.75 10.07 6.75 1.99 0 3.8-.5 5.34-1.35M6.23 6.23A10.45 10.45 0 0 1 12 5.25c5 0 8.78 3.15 10.07 6.75a10.5 10.5 0 0 1-4.3 5.28M6.23 6.23 3 3m3.23 3.23 3.65 3.65m7.89 7.89L21 21m-3.23-3.23-3.65-3.65m0 0a3 3 0 1 0-4.24-4.24m4.24 4.24L9.88 9.88"/></svg>
              </button>
            </div>
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
              <p class="mt-1.5 mb-0 text-xs font-semibold text-red-600" role="alert"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          
          <div class="flex items-center justify-between">
            <label for="remember" class="m-0 inline-flex cursor-pointer items-center gap-2 text-sm text-slate-600 select-none">
              <input type="checkbox" name="remember" id="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>

                     class="m-0 h-4 w-4 rounded accent-efor-red">
              <?php echo e(__('Beni Hatırla')); ?>

            </label>

            <?php if(Route::has('password.request')): ?>
              <a href="<?php echo e(route('password.request')); ?>"
                 class="text-sm font-semibold text-efor-red no-underline hover:text-orange-600 transition">
                <?php echo e(__('Şifreni Mi Unuttun?')); ?>

              </a>
            <?php endif; ?>
          </div>

          
          <button type="submit" id="submitBtn"
                  class="group flex w-full items-center justify-center gap-2 rounded-xl border-0 bg-gradient-to-r from-efor-red to-efor-orange px-4 py-3.5 text-sm font-bold text-white shadow-md shadow-orange-500/25 cursor-pointer
                         transition hover:shadow-lg hover:shadow-orange-500/35 hover:brightness-105 active:scale-[.98] focus:outline-none focus:ring-4 focus:ring-efor-red/30 disabled:opacity-70 disabled:cursor-not-allowed">
            <svg id="spinner" class="hidden h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"/></svg>
            <span id="btnText">Giriş Yap</span>
            <svg class="block h-4 w-4 transition group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
          </button>
        </form>

        <p class="mt-8 mb-0 text-center text-xs text-slate-400">
          &copy; <?php echo e(date('Y')); ?> Efor Makina. Tüm hakları saklıdır.
        </p>
      </section>
    </div>
  </main>

  <script>
    // Şifre göster / gizle
    (function () {
      var pwd = document.getElementById('exampleInputPassword');
      var eyeOpen = document.getElementById('eyeOpen');
      var eyeClosed = document.getElementById('eyeClosed');

      document.getElementById('togglePassword').addEventListener('click', function () {
        var show = pwd.type === 'password';
        pwd.type = show ? 'text' : 'password';
        eyeOpen.classList.toggle('hidden', show);
        eyeClosed.classList.toggle('hidden', !show);
      });

      // Çift tıklamayı engelle + yükleniyor durumu
      // (disabled butonun değeri gönderilmediği için submit'ten SONRA devre dışı bırakıyoruz)
      document.getElementById('loginForm').addEventListener('submit', function () {
        setTimeout(function () {
          document.getElementById('submitBtn').disabled = true;
        }, 0);
        document.getElementById('spinner').classList.remove('hidden');
        document.getElementById('btnText').textContent = 'Giriş yapılıyor...';
      });
    })();
  </script>
</body>

</html>
<?php /**PATH /home/dhf_it/eformaksan/resources/views/auth/login.blade.php ENDPATH**/ ?>