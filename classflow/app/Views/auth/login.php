<section class="login-aside" aria-label="Welcome to ClassFlow">
    <div class="login-aside-inner">
        <a class="brand brand-light" href="/login">
            <span class="brand-mark">✦</span>
            <span class="brand-copy">
                <strong>ClassFlow</strong>
                <small>Learning Management</small>
            </span>
        </a>

        <div class="login-promo">
            <span class="promo-pill">✧ A smarter way to learn</span>

            <h1>
                Make every<br>
                learning moment<br>
                <em>count.</em>
            </h1>

            <p>
                A thoughtfully designed space for teaching, learning, submitting work,
                and celebrating progress.
            </p>

            <div class="promo-illustration">
                <div class="float-stat float-stat-one">
                    <span>▤</span>
                    <div>
                        <small>Your coursework</small>
                        <strong>All in one place</strong>
                    </div>
                </div>

                <div class="promo-main-card">
                    <div class="promo-line"></div>
                    <div class="promo-line short"></div>

                    <div class="promo-bars">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                    <div class="promo-badge">✓ Stay on track</div>
                </div>

                <div class="float-stat float-stat-two">
                    <span>✦</span>
                    <div>
                        <small>Keep moving</small>
                        <strong>Forward, together</strong>
                    </div>
                </div>
            </div>
        </div>

        <p class="promo-footer">Made for your academic journey.</p>
    </div>
</section>

<section class="login-form-area">
    <div class="login-mobile-brand">
        <span class="brand-mark">✦</span>
        <strong>ClassFlow</strong>
    </div>

    <div class="login-panel">
        <?php if ($flash = ($_SESSION['flash'] ?? null)): ?>
            <?php unset($_SESSION['flash']); ?>

            <div class="alert alert-info" role="status">
                <?= e($flash) ?>
            </div>
        <?php endif; ?>

        <div class="login-overline">WELCOME BACK</div>
        <h2>Sign in to your account</h2>

        <p class="login-intro">
            Enter your school-issued credentials to access your learning workspace.
        </p>

        <form method="post" action="/login" class="login-form">
            <input type="hidden" name="_csrf" value="<?= csrf() ?>">

            <div class="mb-3">
                <label class="form-label" for="email">Email address</label>
                <input
                    required
                    id="email"
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="name@school.edu"
                    autocomplete="username"
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Password</label>

                <div class="password-input">
                    <input
                        required
                        id="password"
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        id="togglePassword"
                        class="password-toggle"
                        aria-label="Show password"
                        aria-pressed="false"
                    >
                        Show
                    </button>
                </div>
            </div>

            <button class="btn btn-primary btn-lg w-100 login-submit">
                Sign in
                <span aria-hidden="true">→</span>
            </button>
        </form>

        <p class="login-help">
            Need an account?
            <strong>Contact your school administrator.</strong>
        </p>
    </div>

    <div class="login-bottom">
        © <?= date('Y') ?> ClassFlow LMS. Built for learning.
    </div>
</section>
