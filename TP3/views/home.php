<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tout vos contacts</title>
</head>
<body>
    <h1>Liste des contacts</h1>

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
            <?php 
            if (!empty($contacts)) {
                foreach($contacts as $contact) {
            ?>
                    <tr>
                        <td><?= htmlspecialchars($contact->getNom()); ?></td>
                        <td><?= htmlspecialchars($contact->getPrenom()); ?></td>
                        <td><?= htmlspecialchars($contact->getEmail()); ?></td>
                        <td><?= htmlspecialchars($contact->getTelephone()); ?></td>
                        <td>
                            <a href="index.php?action=view&id=<?= $contact->getId() ?>">Voir</a> |
                            <a href="index.php?action=edit&id=<?= $contact->getId() ?>">Modifier</a> |
                            <a href="index.php?action=delete&id=<?= $contact->getId() ?>">Supprimer</a>
                        </td>
                    </tr>
            <?php 
                }
            } else { 
            ?>
                <tr>
                    <td colspan="5">Aucun contact trouvé.</td>
                </tr>
            <?php 
            } 
            ?>
        </tbody>
    </table>

    <p><a href="index.php?action=add">Ajouter un contact</a></p>
</body>
</html>
