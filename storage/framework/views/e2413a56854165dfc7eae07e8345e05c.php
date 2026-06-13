<!DOCTYPE html>
<html class="dark" lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | WorldCup Admin</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Anton&amp;family=Noto+Sans:wght@400;500;700&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "background": "#131313",
                        "surface-container": "#1f1f1f",
                        "surface-container-high": "#2a2a2a",
                        "surface-container-highest": "#353535",
                        "outline-variant": "#4c4546",
                        "tertiary": "#63df6f",
                        "secondary": "#d6baff",
                        "on-background": "#e2e2e2",
                        "on-surface-variant": "#cfc4c5",
                        "error": "#ffb4ab",
                    },
                    fontFamily: {
                        "display-26": ["Anton"],
                        "headline-md": ["Anton"],
                        "label-bold": ["Noto Sans"],
                        "body-md": ["Noto Sans"],
                    },
                },
            },
        }
    </script>
    <style>
        body {
            background: radial-gradient(circle at 10% 20%, rgba(99, 223, 111, 0.08) 0%, #131313 80%);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

<body class="bg-background text-on-background font-body-md min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Logo / Brand -->
        <div class="text-center mb-8">
            <div class="inline-block bg-secondary/10 p-3 rounded-full mb-3">
                <span class="material-symbols-outlined text-secondary text-4xl"
                    style="font-variation-settings: 'FILL' 1;">sports_soccer</span>
            </div>
            <h1 class="font-display-26 text-headline-md text-primary uppercase tracking-tighter">WorldCup Admin</h1>
            <p class="text-on-surface-variant text-sm mt-1">Sign in to manage tournament data</p>
        </div>

        <!-- Form Card -->
        <div class="bg-surface-container border border-outline-variant rounded-2xl p-8 shadow-2xl">
            <?php if($errors->any()): ?>
                <div class="mb-4 p-3 bg-error/10 border border-error/30 rounded-lg text-error text-sm">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p><?php echo e($error); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <?php if(session('status')): ?>
                <div class="mb-4 p-3 bg-tertiary/10 border border-tertiary/30 rounded-lg text-tertiary text-sm">
                    <?php echo e(session('status')); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>

                <!-- Email -->
                <div class="mb-5">
                    <label for="email"
                        class="block font-label-bold uppercase text-xs tracking-wider text-on-surface-variant mb-2">Email</label>
                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">mail</span>
                        <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                            class="w-full bg-background border border-outline-variant rounded-lg py-3 pl-10 pr-4 focus:border-tertiary focus:ring-1 focus:ring-tertiary outline-none transition-all"
                            placeholder="admin@example.com">
                    </div>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-error text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Password -->
                <div class="mb-5">
                    <label for="password"
                        class="block font-label-bold uppercase text-xs tracking-wider text-on-surface-variant mb-2">Password</label>
                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock</span>
                        <input id="password" type="password" name="password" required
                            class="w-full bg-background border border-outline-variant rounded-lg py-3 pl-10 pr-4 focus:border-tertiary focus:ring-1 focus:ring-tertiary outline-none transition-all"
                            placeholder="••••••••">
                    </div>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-error text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="remember" id="remember_me"
                            class="rounded border-outline-variant bg-background text-tertiary focus:ring-tertiary">
                        <span class="text-sm text-on-surface-variant">Remember me</span>
                    </label>
                    <?php if(Route::has('password.request')): ?>
                        <a href="<?php echo e(route('password.request')); ?>" class="text-sm text-tertiary hover:underline">Forgot
                            password?</a>
                    <?php endif; ?>
                </div>

                <!-- Submit -->
                <button type="submit"
                    class="w-full bg-tertiary text-on-tertiary font-label-bold uppercase py-3 rounded-lg hover:bg-tertiary/90 transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-sm">login</span>
                    Log in
                </button>
            </form>

            <!-- Optional: Back to Home -->
            <div class="text-center mt-6">
                <a href="/" class="text-on-surface-variant text-sm hover:text-tertiary transition-colors">← Back to
                    Home</a>
            </div>
        </div>

        <!-- Footer note -->
        <p class="text-center text-on-surface-variant text-xs mt-8">
            © 2026 FIFA World Cup.
        </p>
    </div>

</body>

</html><?php /**PATH C:\laragon\www\worldcup_news\resources\views/auth/login.blade.php ENDPATH**/ ?>