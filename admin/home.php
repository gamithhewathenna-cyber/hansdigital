<?php
/** Admin > Pages > Home: edit the text of each homepage section. */
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';
$user = require_admin();

$pageKey = 'home';
$schema  = content_schema($pageKey);
$secKey  = isset($_GET['s'], $schema[$_GET['s']]) ? $_GET['s'] : array_key_first($schema);
$section = $schema[$secKey];
$errors  = [];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    try {
        if (($_POST['action'] ?? '') === 'reset') {
            reset_page_section($pageKey, $secKey);
            flash($section['label'] . ' was reset to the original text.');
        } else {
            // Photo first: if the upload fails, nothing is saved and the error is shown
            $oldPhoto = settings()['photo'];
            $photo = !empty($section['photo']) ? photo_from_request($oldPhoto, $errors) : $oldPhoto;
            if ($errors) throw new RuntimeException('photo');

            $data = ['_show' => !empty($_POST['_show'])];
            foreach ($section['fields'] as $name => $f) $data[$name] = content_clean_value($f, $_POST['f'][$name] ?? '');
            save_page_section($pageKey, $secKey, $data);
            save_photo($oldPhoto, $photo);
            flash($section['label'] . ' saved. The change is live on the homepage.');
        }
        redirect('home.php?s=' . rawurlencode($secKey));
    } catch (Throwable $t) {
        if (!$errors) $errors[] = 'Could not save. Check that the database is set up.' . (config('debug') ? ' ' . $t->getMessage() : '');
    }
}

$content = page_content($pageKey);
$values  = $content[$secKey];
$edited  = page_section_edited($pageKey, $secKey);

/** Renders one input for a field (or a repeater sub-field). */
function content_input(array $f, string $name, $value, string $sub = ''): string
{
    $attrs = 'name="' . e($name) . '"' . ($sub !== '' ? ' data-sub="' . e($sub) . '"' : '');
    switch ($f['type']) {
        case 'textarea':
            return '<textarea ' . $attrs . ' rows="' . (int) ($f['rows'] ?? 3) . '">' . e((string) $value) . '</textarea>';
        case 'list':
            $rows = max(3, min(12, count((array) $value) + 1));
            return '<textarea ' . $attrs . ' rows="' . $rows . '">' . e(implode("\n", (array) $value)) . '</textarea>';
        default:
            return '<input ' . $attrs . ' value="' . e((string) $value) . '">';
    }
}

function content_hint(array $f): string
{
    $hint = $f['help'] ?? ($f['type'] === 'list' ? 'One per line.' : '');
    return $hint !== '' ? '<small>' . e($hint) . '</small>' : '';
}

/** One repeater item (also used as the template for "Add"). */
function repeater_item(string $field, array $f, $index, array $item): string
{
    $html = '<fieldset class="a-rep-item"><legend><span class="a-rep-n">' . e($f['item'] ?? 'Item') . ' <b>' . (is_int($index) ? $index + 1 : '') . '</b></span>'
        . '<span class="a-rep-tools">'
        . '<button type="button" class="a-icon-btn" data-move="-1" aria-label="Move up">↑</button>'
        . '<button type="button" class="a-icon-btn" data-move="1" aria-label="Move down">↓</button>'
        . '<button type="button" class="a-icon-btn danger" data-remove aria-label="Remove">✕</button>'
        . '</span></legend><div class="a-form">';
    foreach ($f['fields'] as $sub => $sf) {
        $html .= '<label>' . e($sf['label']) . content_input($sf, "f[$field][$index][$sub]", $item[$sub] ?? ($sf['type'] === 'list' ? [] : ''), $sub) . '</label>';
    }
    return $html . '</div></fieldset>';
}

admin_header('Home page', 'home', $user);
$anchor = $section['anchor'] ?? '';
?>
<div class="a-head">
  <div><p class="label">Pages</p><h1>Home page</h1></div>
  <a class="a-btn ghost" href="../index.php<?= $anchor !== '' ? '#' . e($anchor) : '' ?>" target="_blank" rel="noopener">View page ↗</a>
</div>

<nav class="a-tabs" aria-label="Homepage sections">
  <?php $n = 1; foreach ($schema as $key => $s): $show = $content[$key]['_show']; ?>
    <a href="home.php?s=<?= e($key) ?>"<?= $key === $secKey ? ' aria-current="page"' : '' ?><?= $show ? '' : ' class="is-hidden" title="Hidden on the website"' ?>><span class="a-tab-n"><?= $n++ ?></span><?= e($s['label']) ?><?= $show ? '' : ' <em>Hidden</em>' ?></a>
  <?php endforeach; ?>
</nav>

<?php foreach ($errors as $err): ?><p class="a-err" role="alert"><?= e($err) ?></p><?php endforeach; ?>

<form method="post" class="a-grid a-editor" id="content-form" enctype="multipart/form-data">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="save">
  <section class="a-card">
    <div class="a-card-head"><h2><?= e($section['label']) ?></h2><span class="a-muted a-small" style="margin:0"><?= $edited ? 'Last edited ' . e(local_time($edited)) : 'Original text' ?></span></div>
    <p class="a-muted" style="margin-bottom:18px"><?= e($section['help'] ?? '') ?></p>

    <label class="a-switch" style="margin-bottom:22px">
      <input type="checkbox" name="_show" value="1"<?= $values['_show'] ? ' checked' : '' ?>>
      <span class="a-switch-ui" aria-hidden="true"></span>
      <span><strong>Show this section on the homepage</strong><small>Turn off to hide it without losing the text.</small></span>
    </label>

    <div class="a-form">
      <?php foreach ($section['fields'] as $name => $f): ?>
        <?php if ($f['type'] === 'repeater'): ?>
          <div class="a-rep" data-field="<?= e($name) ?>" data-max="<?= (int) ($f['max'] ?? 12) ?>">
            <p class="a-rep-label"><?= e($f['label']) ?> <small>Use the arrows to reorder.</small></p>
            <div class="a-rep-list">
              <?php foreach ($values[$name] as $i => $item): ?><?= repeater_item($name, $f, $i, $item) ?><?php endforeach; ?>
            </div>
            <template><?= repeater_item($name, $f, '__i__', []) ?></template>
            <button type="button" class="a-btn ghost small" data-add>+ Add <?= e(strtolower($f['item'] ?? 'item')) ?></button>
          </div>
        <?php else: ?>
          <label><?= e($f['label']) ?><?= content_input($f, "f[$name]", $values[$name]) ?><?= content_hint($f) ?></label>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </section>

  <aside class="a-col<?= empty($section['photo']) ? ' a-sticky' : '' ?>">
    <section class="a-card dark">
      <h2>Save changes</h2>
      <p class="a-muted" style="margin-bottom:16px">Changes go live on the homepage as soon as you save.</p>
      <button class="a-btn" type="submit" style="width:100%">Save <?= e(strtolower($section['label'])) ?></button>
      <a class="a-link" style="display:inline-block;margin-top:14px" href="../index.php<?= $anchor !== '' ? '#' . e($anchor) : '' ?>" target="_blank" rel="noopener">View on the website ↗</a>
    </section>
    <?php if (!empty($section['photo'])): $photo = settings()['photo']; ?>
    <section class="a-card">
      <h2>Your photo</h2>
      <p class="a-muted a-small" style="margin:0 0 4px">Used in the hero arch and the About section. A tall photo (about 4:5) works best.</p>
      <div class="a-photo" id="photo-preview">
        <?php if ($photo !== ''): ?><img src="../<?= e($photo) ?>" alt="Current photo"><?php else: ?><div class="a-photo-empty">HW.</div><?php endif; ?>
      </div>
      <div class="a-form">
        <label><?= $photo !== '' ? 'Replace photo' : 'Upload photo' ?><input type="file" name="photo" id="photo-input" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG or WebP, up to 5 MB. Click Save to upload it.</small></label>
        <?php if ($photo !== ''): ?><label class="a-check"><input type="checkbox" name="remove_photo" value="1"> Remove photo</label><?php endif; ?>
      </div>
    </section>
    <?php endif; ?>
    <?php if ($edited): ?>
    <section class="a-card">
      <h2>Undo all edits</h2>
      <p class="a-muted" style="margin-bottom:14px">Put this section back to the original website text.</p>
      <button class="a-btn ghost small" type="submit" form="reset-form">Reset to original</button>
    </section>
    <?php endif; ?>
  </aside>
</form>
<form method="post" id="reset-form" data-confirm="Reset this section to the original text? Your edits to it will be lost."><?= csrf_field() ?><input type="hidden" name="action" value="reset"></form>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var $ = window.jQuery;

  // Show the chosen photo before it is saved
  $('#photo-input').on('change', function () {
    var file = this.files && this.files[0];
    if (!file || !/^image\/(jpeg|png|webp)$/.test(file.type)) return;
    $('#photo-preview').empty().append($('<img>', { src: URL.createObjectURL(file), alt: 'New photo (not saved yet)' }));
  });
  // Number the items and give their inputs the right names (f[field][0][title] ...)
  function renumber($rep) {
    var field = $rep.data('field');
    $rep.find('.a-rep-list > .a-rep-item').each(function (i) {
      $(this).find('.a-rep-n b').text(i + 1);
      $(this).find('[data-sub]').each(function () { this.name = 'f[' + field + '][' + i + '][' + $(this).data('sub') + ']'; });
    });
    var count = $rep.find('.a-rep-list > .a-rep-item').length;
    $rep.find('[data-add]').prop('disabled', count >= +$rep.data('max'));
  }
  $('.a-rep').each(function () {
    var $rep = $(this);
    renumber($rep);
    $rep.on('click', '[data-add]', function () {
      var $item = $($rep.find('template').html());
      $rep.find('.a-rep-list').append($item);
      renumber($rep);
      $item.find('input, textarea').first().trigger('focus');
    });
    $rep.on('click', '[data-remove]', function () {
      $(this).closest('.a-rep-item').remove();
      renumber($rep);
    });
    $rep.on('click', '[data-move]', function () {
      var $item = $(this).closest('.a-rep-item');
      if (+$(this).data('move') < 0) $item.prev('.a-rep-item').before($item);
      else $item.next('.a-rep-item').after($item);
      renumber($rep);
    });
  });
});
</script>
<?php admin_footer();
