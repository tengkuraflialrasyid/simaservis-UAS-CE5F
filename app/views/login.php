
<div class="login">

    <section class="login-merek">
        
    <img
    src="/simaservis-UAS-CE5F/public/css/image/TeknoFix-Logo-Dark.png"
    alt="TeknoFix Medan"
    style="width: 260px; max-width: 100%; height: auto;"
>
        <p>
            Servis laptop, PC, printer, dan jaringan,
            tercatat dari unit diterima sampai siap diambil.
        </p>
    </section>

    <section class="login-form">
        <form method="post">
            <?= csrf() ?>

            <h1 class="h3 mb-4 text-center">Masuk ke SIMASERVIS</h1>

            <?php if ($err): ?>
                <div class="alert alert-danger py-2">
                    <?= e($err) ?>
                </div>
            <?php endif ?>

            <label class="form-label" for="username">Username</label>
            <input
                class="form-control mb-3"
                id="username"
                name="username"
                required
                autofocus
            >

            <label class="form-label" for="password">Password</label>
            <input
                class="form-control mb-4"
                id="password"
                type="password"
                name="password"
                required
            >

            <button type="submit" class="btn btn-primary w-100 mb-3">
                Masuk
            </button>

            <a class="d-block text-center" href="cek.php">
                Cek status servis tanpa login
            </a>
        </form>
    </section>

</div>
