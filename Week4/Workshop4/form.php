<?php if ($errors): ?>
    <ul class="errors">
    <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="course-form">
    <label for="title">Title</label>
    <input type="text" id="title" name="title" maxlength="100"
           value="<?= htmlspecialchars($values['Title']) ?>">

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4"><?= htmlspecialchars($values['Description']) ?></textarea>

    <label for="level">Level</label>
    <select id="level" name="level">
        <option value="">-- Choose a level --</option>
        <?php foreach ($levels as $level): ?>
            <option value="<?= (int) $level['LevelID'] ?>"
                <?= (string) $values['LevelID'] === (string) $level['LevelID'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($level['LevelName']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="weeks">Duration (weeks)</label>
    <input type="text" id="weeks" name="weeks" inputmode="numeric"
           value="<?= htmlspecialchars((string) $values['DurationWeeks']) ?>">

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <?php if (!empty($currentImage)): ?>
        <img class="current-image" src="<?= htmlspecialchars($currentImage) ?>" alt="Current course image">
        <small>Choose a new file only if you want to replace this image.</small>
    <?php endif; ?>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">

    <label for="alt">Image description (alt text, optional)</label>
    <input type="text" id="alt" name="alt" maxlength="255"
           value="<?= htmlspecialchars($values['Alt']) ?>">

    <label for="link">Link (http://, https:// or #section)</label>
    <input type="text" id="link" name="link" maxlength="255"
           value="<?= htmlspecialchars($values['Link']) ?>">

    <label for="link_text">Link text</label>
    <input type="text" id="link_text" name="link_text" maxlength="100"
           value="<?= htmlspecialchars($values['LinkText']) ?>">

    <button type="submit" class="btn"><?= htmlspecialchars($buttonText) ?></button>
    <a href="index.php">Cancel</a>
</form>