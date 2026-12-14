<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Team invitation - Konnect Partner</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f7fb; color: #182237; margin: 0; }
        main { max-width: 480px; margin: 10vh auto; background: white; padding: 30px; border-radius: 16px; box-shadow: 0 8px 30px #dbe1eb; }
        h1 { font-size: 26px; margin-top: 0; }
        p { line-height: 1.5; }
        a.button { display: inline-block; background: #073b72; color: white; text-decoration: none; padding: 12px 18px; border-radius: 8px; margin-top: 12px; }
    </style>
</head>
<body>
<main>
    <h1>Join <?= esc($team_name) ?></h1>
    <?php if ($status === 'pending'): ?>
        <p>This invitation is for <strong><?= esc($email) ?></strong>. Continue in the Konnect Partner app. Sign in with this email. If you are new, sign up and wait for an administrator to approve your account.</p>
        <a class="button" href="<?= esc($app_url, 'attr') ?>">Continue in app</a>
        <p>Expires <?= esc($expires_at) ?> (server time). If another account is open, switch to the invited email.</p>
    <?php else: ?>
        <p>This invitation is <?= esc($status) ?>. Ask the team to send a new invitation if needed.</p>
    <?php endif; ?>
</main>
</body>
</html>
