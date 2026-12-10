<?php
declare(strict_types=1);

$programs = [
    'web-development' => 'Web Development',
    'data-analytics' => 'Data Analytics',
    'product-design' => 'Product Design',
    'business' => 'Business Administration',
];

$values = [
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'date_of_birth' => '',
    'program' => '',
    'address' => '',
    'notes' => '',
];
$errors = [];
$submitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($submitted) {
    foreach ($values as $field => $value) {
        $postedValue = $_POST[$field] ?? '';
        $values[$field] = is_string($postedValue) ? trim($postedValue) : '';
    }

    if ($values['full_name'] === '' || strlen($values['full_name']) > 100) {
        $errors['full_name'] = 'Enter your name (up to 100 characters).';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || strlen($values['email']) > 254) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if (!preg_match('/^[0-9+().\-\s]{7,20}$/D', $values['phone'])) {
        $errors['phone'] = 'Enter a phone number using 7 to 20 digits or phone symbols.';
    }

    $birthDate = DateTimeImmutable::createFromFormat('!Y-m-d', $values['date_of_birth']);
    if (!$birthDate || $birthDate->format('Y-m-d') !== $values['date_of_birth']) {
        $errors['date_of_birth'] = 'Enter a valid date of birth.';
    }
    if (!array_key_exists($values['program'], $programs)) {
        $errors['program'] = 'Choose a program from the list.';
    }
    if ($values['address'] === '' || strlen($values['address']) > 300) {
        $errors['address'] = 'Enter your address (up to 300 characters).';
    }
    if (strlen($values['notes']) > 500) {
        $errors['notes'] = 'Keep additional notes to 500 characters or fewer.';
    }
    if (($_POST['terms'] ?? '') !== '1') {
        $errors['terms'] = 'Please confirm that the information is accurate.';
    }
}

$hasErrors = count($errors) > 0;
$showReceipt = $submitted && !$hasErrors;
$selectedProgram = $programs[$values['program']] ?? '';
$formattedBirthDate = '';
if ($showReceipt) {
    $birthDate = DateTimeImmutable::createFromFormat('!Y-m-d', $values['date_of_birth']);
    $formattedBirthDate = $birthDate->format('F j, Y');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7fb">
    <title><?= $showReceipt ? 'Application received' : 'Registration application' ?> | Northstar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/styles.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script src="assets/app.js" defer></script>
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php" aria-label="Northstar home">
            <span class="brand-mark" aria-hidden="true">N</span>
            <span>northstar<span class="brand-period">.</span></span>
        </a>
        <span class="header-note">Admissions · 2026 intake</span>
    </header>

    <main class="page-shell">
        <?php if ($showReceipt): ?>
            <section class="receipt-card" aria-labelledby="receipt-title">
                <div class="success-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="m6 12.5 4 4L18.5 8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <p class="eyebrow">Registration complete</p>
                <h1 id="receipt-title">You’re on your way, <?= escape($values['full_name']) ?>.</h1>
                <p class="intro">Your application details are shown below. Print this page for your records.</p>

                <div class="receipt-meta">
                    <span>APPLICATION SUMMARY</span>
                    <span><?= date('F j, Y') ?></span>
                </div>
                <dl class="receipt-details">
                    <div class="detail-row">
                        <dt>Full name</dt>
                        <dd><?= escape($values['full_name']) ?></dd>
                    </div>
                    <div class="detail-row">
                        <dt>Email address</dt>
                        <dd><?= escape($values['email']) ?></dd>
                    </div>
                    <div class="detail-row">
                        <dt>Phone number</dt>
                        <dd><?= escape($values['phone']) ?></dd>
                    </div>
                    <div class="detail-row">
                        <dt>Date of birth</dt>
                        <dd><?= escape($formattedBirthDate) ?></dd>
                    </div>
                    <div class="detail-row">
                        <dt>Program</dt>
                        <dd><?= escape($selectedProgram) ?></dd>
                    </div>
                    <div class="detail-row">
                        <dt>Mailing address</dt>
                        <dd class="preserve-lines"><?= escape($values['address']) ?></dd>
                    </div>
                    <?php if ($values['notes'] !== ''): ?>
                        <div class="detail-row">
                            <dt>Additional notes</dt>
                            <dd class="preserve-lines"><?= escape($values['notes']) ?></dd>
                        </div>
                    <?php endif; ?>
                </dl>
                <p class="privacy-note">This demo displays your application but does not save or transmit it to an admissions database.</p>
                <div class="receipt-actions">
                    <button class="button button-primary" type="button" id="print-button">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 8V4h10v4M7 17H5a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-2M7 14h10v6H7z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Print application
                    </button>
                    <a class="button button-secondary" href="index.php">Start a new application</a>
                </div>
            </section>
        <?php else: ?>
            <div class="intro-grid">
                <section class="welcome-copy">
                    <p class="eyebrow"><span class="eyebrow-line"></span> Your next chapter starts here</p>
                    <h1>Make room for<br><span>what’s next.</span></h1>
                    <p class="intro">Tell us a little about yourself and the program you’re interested in. It takes about 3 minutes.</p>
                    <div class="trust-note">
                        <span class="trust-icon" aria-hidden="true">✦</span>
                        <span>Thoughtful learning. Real-world momentum.</span>
                    </div>
                </section>
                <aside class="step-card" aria-label="Application progress">
                    <span class="step-number">01 <span>/ 01</span></span>
                    <span class="step-label">Your application</span>
                    <span class="step-line"><span></span></span>
                    <span class="step-caption">A few details, then you’re done.</span>
                </aside>
            </div>

            <section class="form-card" aria-labelledby="form-title">
                <div class="form-heading">
                    <div>
                        <p class="eyebrow">Registration form</p>
                        <h2 id="form-title">Let’s get to know you</h2>
                    </div>
                    <span class="required-note"><span aria-hidden="true">*</span> Required fields</span>
                </div>

                <?php if ($hasErrors): ?>
                    <div class="error-summary" role="alert" tabindex="-1">
                        <strong>Almost there — check the following:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= escape($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form id="application-form" method="post" action="index.php">
                    <div class="form-grid">
                        <div class="field">
                            <label for="full_name">Full name <span aria-hidden="true">*</span></label>
                            <input id="full_name" name="full_name" type="text" autocomplete="name" maxlength="100" placeholder="e.g. Alex Morgan" value="<?= escape($values['full_name']) ?>" required aria-invalid="<?= isset($errors['full_name']) ? 'true' : 'false' ?>">
                            <?php if (isset($errors['full_name'])): ?><small class="field-error"><?= escape($errors['full_name']) ?></small><?php endif; ?>
                        </div>
                        <div class="field">
                            <label for="email">Email address <span aria-hidden="true">*</span></label>
                            <input id="email" name="email" type="email" autocomplete="email" maxlength="254" placeholder="you@example.com" value="<?= escape($values['email']) ?>" required aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>">
                            <?php if (isset($errors['email'])): ?><small class="field-error"><?= escape($errors['email']) ?></small><?php endif; ?>
                        </div>
                        <div class="field">
                            <label for="phone">Phone number <span aria-hidden="true">*</span></label>
                            <input id="phone" name="phone" type="tel" autocomplete="tel" maxlength="20" placeholder="+1 (555) 000-0000" value="<?= escape($values['phone']) ?>" required aria-invalid="<?= isset($errors['phone']) ? 'true' : 'false' ?>">
                            <?php if (isset($errors['phone'])): ?><small class="field-error"><?= escape($errors['phone']) ?></small><?php endif; ?>
                        </div>
                        <div class="field">
                            <label for="date_of_birth">Date of birth <span aria-hidden="true">*</span></label>
                            <input id="date_of_birth" name="date_of_birth" type="date" autocomplete="bday" value="<?= escape($values['date_of_birth']) ?>" required aria-invalid="<?= isset($errors['date_of_birth']) ? 'true' : 'false' ?>">
                            <?php if (isset($errors['date_of_birth'])): ?><small class="field-error"><?= escape($errors['date_of_birth']) ?></small><?php endif; ?>
                        </div>
                        <div class="field field-wide">
                            <label for="program">Program of interest <span aria-hidden="true">*</span></label>
                            <select id="program" name="program" required aria-invalid="<?= isset($errors['program']) ? 'true' : 'false' ?>">
                                <option value="" disabled <?= $values['program'] === '' ? 'selected' : '' ?>>Select a program</option>
                                <?php foreach ($programs as $value => $label): ?>
                                    <option value="<?= escape($value) ?>" <?= $values['program'] === $value ? 'selected' : '' ?>><?= escape($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['program'])): ?><small class="field-error"><?= escape($errors['program']) ?></small><?php endif; ?>
                        </div>
                        <div class="field field-wide">
                            <label for="address">Mailing address <span aria-hidden="true">*</span></label>
                            <textarea id="address" name="address" autocomplete="street-address" maxlength="300" rows="3" placeholder="Street, city, region, postal code" required aria-invalid="<?= isset($errors['address']) ? 'true' : 'false' ?>"><?= escape($values['address']) ?></textarea>
                            <?php if (isset($errors['address'])): ?><small class="field-error"><?= escape($errors['address']) ?></small><?php endif; ?>
                        </div>
                        <div class="field field-wide">
                            <label for="notes">Anything else you’d like us to know? <span class="optional-label">Optional</span></label>
                            <textarea id="notes" name="notes" maxlength="500" rows="2" placeholder="Share a goal, question, or a little about your background."><?= escape($values['notes']) ?></textarea>
                            <?php if (isset($errors['notes'])): ?><small class="field-error"><?= escape($errors['notes']) ?></small><?php endif; ?>
                        </div>
                    </div>

                    <div class="form-bottom">
                        <div>
                            <label class="checkbox-label" for="terms">
                                <input id="terms" name="terms" type="checkbox" value="1" <?= isset($_POST['terms']) && $_POST['terms'] === '1' ? 'checked' : '' ?> required>
                                <span>I confirm that the information above is accurate.</span>
                            </label>
                            <?php if (isset($errors['terms'])): ?><small class="field-error terms-error"><?= escape($errors['terms']) ?></small><?php endif; ?>
                        </div>
                        <button class="button button-primary submit-button" type="submit">
                            Submit application
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                </form>
            </section>
            <p class="page-footnote">Your details are used only to prepare this on-screen application summary.</p>
        <?php endif; ?>
    </main>
    <footer class="site-footer">
        <span>© <?= date('Y') ?> Northstar Learning</span>
        <span>Built for your next step <span class="footer-star" aria-hidden="true">✦</span></span>
    </footer>
</body>
</html>
