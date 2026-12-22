<?php foreach ($errors as $error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>
<form method="POST">
    <label for="titre">Titre</label>
    <input type="text" id="titre" name="titre" required maxlength="150"
           value="<?= htmlspecialchars($old['titre']) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description"><?= htmlspecialchars($old['description']) ?></textarea>

    <label for="date_seance">Date et heure</label>
    <input type="datetime-local" id="date_seance" name="date_seance" required
           value="<?= htmlspecialchars($old['date_seance']) ?>">

    <label for="capacite">Capacité</label>
    <input type="number" id="capacite" name="capacite" min="1" required
           value="<?= htmlspecialchars($old['capacite']) ?>">

    <label for="prix">Prix (DH)</label>
    <input type="number" id="prix" name="prix" min="0" step="0.01" required
           value="<?= htmlspecialchars($old['prix']) ?>">

    <label for="niveau">Niveau</label>
    <select id="niveau" name="niveau">
        <?php foreach (['debutant', 'intermediaire', 'avance'] as $n): ?>
            <option value="<?= $n ?>" <?= $old['niveau'] === $n ? 'selected' : '' ?>><?= $n ?></option>
        <?php endforeach; ?>
    </select>

    <label for="age_minimum">Âge minimum</label>
    <input type="number" id="age_minimum" name="age_minimum" min="0"
           value="<?= htmlspecialchars($old['age_minimum']) ?>">

    <button type="submit"><?= htmlspecialchars($libelleBouton) ?></button>
    <a href="index.php">Annuler</a>
</form>
