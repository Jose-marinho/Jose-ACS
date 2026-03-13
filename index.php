<?php
$errors = [];
$success = false;
$nom = $prenom = $email = $message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom     = trim($_POST['nom'] ?? '');
    $prenom  = trim($_POST['prenom'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($nom))     $errors[] = "Le nom est requis.";
    if (empty($prenom))  $errors[] = "Le prénom est requis.";
    if (empty($email))   $errors[] = "L'email est requis.";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "L'email n'est pas valide.";
    if (empty($message)) $errors[] = "Le message est requis.";

    if (empty($errors)) {
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de contact</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; display: flex; justify-content: center; padding: 40px 16px; }
        .container { background: #fff; padding: 32px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); width: 100%; max-width: 520px; }
        h1 { margin-bottom: 24px; font-size: 1.5rem; color: #333; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; color: #555; font-size: 0.9rem; }
        input[type="text"],
        input[type="email"],
        textarea { width: 100%; padding: 10px 12px; border: 1px solid #ccc; border-radius: 4px; font-size: 1rem; }
        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus { outline: none; border-color: #4a90e2; box-shadow: 0 0 0 2px rgba(74,144,226,0.2); }
        textarea { resize: vertical; min-height: 120px; }
        button[type="submit"] { width: 100%; padding: 12px; background: #4a90e2; color: #fff; border: none; border-radius: 4px; font-size: 1rem; cursor: pointer; }
        button[type="submit"]:hover { background: #357abd; }
        .errors { background: #fdecea; border: 1px solid #f5c6cb; border-radius: 4px; padding: 12px 16px; margin-bottom: 20px; color: #721c24; }
        .errors ul { padding-left: 18px; }
        .errors li { margin-bottom: 4px; font-size: 0.9rem; }
        .success { background: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px; padding: 16px; color: #155724; }
        .success h2 { margin-bottom: 8px; }
        .success p { font-size: 0.95rem; }
        .recap { margin-top: 12px; font-size: 0.9rem; }
        .recap span { font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h1>Formulaire de contact</h1>

    <?php if ($success): ?>
        <div class="success">
            <h2>Message envoyé !</h2>
            <p>Merci pour votre message. Voici un récapitulatif :</p>
            <div class="recap">
                <p><span>Nom :</span> <?= htmlspecialchars($nom) ?></p>
                <p><span>Prénom :</span> <?= htmlspecialchars($prenom) ?></p>
                <p><span>Email :</span> <?= htmlspecialchars($email) ?></p>
                <p><span>Message :</span> <?= nl2br(htmlspecialchars($message)) ?></p>
            </div>
        </div>
    <?php else: ?>
        <?php if (!empty($errors)): ?>
            <div class="errors">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" placeholder="Votre nom">
            </div>
            <div class="form-group">
                <label for="prenom">Prénom *</label>
                <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>" placeholder="Votre prénom">
            </div>
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="votre@email.com">
            </div>
            <div class="form-group">
                <label for="message">Message *</label>
                <textarea id="message" name="message" placeholder="Votre message..."><?= htmlspecialchars($message) ?></textarea>
            </div>
            <button type="submit">Envoyer</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
