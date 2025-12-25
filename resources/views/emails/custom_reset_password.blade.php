<!DOCTYPE html>
<html>
<head>
    <title>Réinitialisation du mot de passe</title>
</head>
<body>
    <p>Bonjour {{ $user->nom }},</p>
    <p>Vous recevez cet email car nous avons reçu une demande de réinitialisation de mot de passe pour votre compte.</p>
    <a href="{{ $url }}" style="background-color: #006466; color: #fff; padding: 10px 15px; text-decoration: none;">Réinitialiser le mot de passe</a>
    <p>Ce lien expirera dans 60 minutes.</p>
    <p>Si vous n’avez pas demandé cette réinitialisation, aucune action n’est requise.</p>
    <p>Cordialement,<br>L’équipe Draexlmaier</p>
</body>
</html>
