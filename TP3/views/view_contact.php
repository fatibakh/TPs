<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contact</title>
</head>
<body>
    <h1><?php echo $contact->getPrenom()." ".$contact->getNom();?></h1>

    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
                <tr>
                    <td><?= htmlspecialchars($contact->getNom()); ?></td>
                    <td><?= htmlspecialchars($contact->getPrenom()); ?></td>
                    <td><?= htmlspecialchars($contact->getEmail()); ?></td>
                    <td><?= htmlspecialchars($contact->getTelephone()); ?></td>
                    <td>|
                        <a href="index.php?action=edit&id=<?= $contact->getId() ?>">Modifier</a> |
                        <a href="index.php?action=delete&id=<?= $contact->getId() ?>">Supprimer</a>
                    </td>
                </tr>
        </tbody>
    </table>
</body>
</html>
