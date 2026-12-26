<?php if (!empty($errors)): ?>
    <div class="mb-6 bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm px-4 py-3.5 rounded-xl space-y-1">
        <?php foreach ($errors as $error): ?>
            <p class="flex items-start gap-2">
                <span class="font-bold mt-0.5">&bull;</span>
                <span><?= htmlspecialchars($error) ?></span>
            </p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" class="space-y-5">
    <!-- Titre -->
    <div>
        <label for="titre" class="block text-xs font-medium text-slate-400 mb-1.5">
            Titre <span class="text-rose-400">*</span>
        </label>
        <input
            type="text"
            id="titre"
            name="titre"
            required
            maxlength="150"
            placeholder="Ex : Découverte de la Lune"
            value="<?= htmlspecialchars($old['titre']) ?>"
            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400"
        >
    </div>

    <!-- Description -->
    <div>
        <label for="description" class="block text-xs font-medium text-slate-400 mb-1.5">
            Description
        </label>
        <textarea
            id="description"
            name="description"
            rows="4"
            placeholder="Décrivez le déroulement de la soirée d'observation..."
            class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400 resize-y"
        ><?= htmlspecialchars($old['description']) ?></textarea>
    </div>

    <!-- Grid: Date / Capacité / Prix -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label for="date_seance" class="block text-xs font-medium text-slate-400 mb-1.5">
                Date et heure <span class="text-rose-400">*</span>
            </label>
            <input
                type="datetime-local"
                id="date_seance"
                name="date_seance"
                required
                value="<?= htmlspecialchars($old['date_seance']) ?>"
                class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400 [color-scheme:dark]"
            >
        </div>

        <div>
            <label for="capacite" class="block text-xs font-medium text-slate-400 mb-1.5">
                Capacité <span class="text-rose-400">*</span>
            </label>
            <input
                type="number"
                id="capacite"
                name="capacite"
                min="1"
                required
                placeholder="15"
                value="<?= htmlspecialchars($old['capacite']) ?>"
                class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400"
            >
        </div>

        <div>
            <label for="prix" class="block text-xs font-medium text-slate-400 mb-1.5">
                Prix (DH) <span class="text-rose-400">*</span>
            </label>
            <input
                type="number"
                id="prix"
                name="prix"
                min="0"
                step="0.01"
                required
                placeholder="120.00"
                value="<?= htmlspecialchars($old['prix']) ?>"
                class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400"
            >
        </div>
    </div>

    <!-- Grid: Niveau / Âge minimum -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="niveau" class="block text-xs font-medium text-slate-400 mb-1.5">
                Niveau
            </label>
            <?php
            $niveaux = [
                'debutant'      => 'Débutant',
                'intermediaire' => 'Intermédiaire',
                'avance'        => 'Avancé',
            ];
            ?>
            <select
                id="niveau"
                name="niveau"
                class="w-full bg-slate-950 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-amber-400"
            >
                <?php foreach ($niveaux as $value => $label): ?>
                    <option value="<?= $value ?>" <?= $old['niveau'] === $value ? 'selected' : '' ?>>
                        <?= htmlspecialchars($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="age_minimum" class="block text-xs font-medium text-slate-400 mb-1.5">
                Âge minimum
            </label>
            <input
                type="number"
                id="age_minimum"
                name="age_minimum"
                min="0"
                placeholder="0"
                value="<?= htmlspecialchars($old['age_minimum']) ?>"
                class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-amber-400"
            >
        </div>
    </div>

    <!-- Actions -->
    <div class="pt-4 border-t border-slate-800 flex flex-wrap items-center gap-3">
        <button
            type="submit"
            class="bg-amber-400 hover:bg-amber-300 text-slate-950 font-semibold text-sm px-6 py-2.5 rounded-xl transition"
        >
            <?= htmlspecialchars($libelleBouton) ?>
        </button>
        <a
            href="index.php"
            class="border border-slate-700 hover:border-slate-500 text-slate-300 hover:text-white text-sm font-medium px-5 py-2.5 rounded-xl transition"
        >
            Annuler
        </a>
    </div>
</form>