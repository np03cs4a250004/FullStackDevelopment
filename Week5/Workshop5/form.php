<?php if ($errors): ?>
    <ul class="errors">
    <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form class="record-form" method="post" enctype="multipart/form-data">
    <label for="Title">Title</label>
    <input type="text" id="Title" name="Title" value="<?= e($data['Title']) ?>">

    <label for="Description">Description</label>
    <textarea id="Description" name="Description" rows="4"><?= e($data['Description']) ?></textarea>

    <label for="LevelID">Level</label>
    <select id="LevelID" name="LevelID">
        <option value="">Choose a level</option>
        <?php foreach ($levels as $level): ?>
        <option value="<?= (int) $level['LevelID'] ?>"<?= (string) $data['LevelID'] === (string) $level['LevelID'] ? ' selected' : '' ?>><?= e($level['LevelName']) ?></option>
        <?php endforeach; ?>
    </select>

    <label for="DurationWeeks">Duration in weeks</label>
    <input type="text" id="DurationWeeks" name="DurationWeeks" inputmode="numeric" value="<?= e($data['DurationWeeks']) ?>">

    <label for="Alt">Image description (alt text)</label>
    <input type="text" id="Alt" name="Alt" value="<?= e($data['Alt']) ?>">

    <label for="Link">Link (https://... or #materials)</label>
    <input type="text" id="Link" name="Link" value="<?= e($data['Link']) ?>">

    <label for="LinkText">Link text</label>
    <input type="text" id="LinkText" name="LinkText" value="<?= e($data['LinkText']) ?>">

    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file"
           accept="image/jpeg,image/png,image/webp">

    <button type="submit"><?= e($buttonText) ?></button>
    <a href="index.php">Cancel</a>
</form>
