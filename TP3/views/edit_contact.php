<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un contact</title>
</head>
<body>
    <h1>Modifier le contact</h1>

    <form action="" method="POST">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($contact->getNom()) ?>" required>

        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($contact->getPrenom()) ?>" required>

        <label for="email">Email :</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($contact->getEmail()) ?>" required>

        <label for="telephone">Téléphone :</label>
        <input type="tel" id="telephone" name="telephone" value="<?= htmlspecialchars($contact->getTelephone()) ?>" required>

        <button type="submit">Modifier</button>
    </form>
</body>
</html>
