<?php
// Practice 4 – PHP Multiplication Table (Han Zheng)
//
// Usage: load this page, enter a positive integer N (1..200 for safety),
// and submit. The script will render a multiplication table from 1..N
// with row/column headers (indexes).

function sanitize_int($val, $min=1, $max=200) {
  if (!isset($val)) return null;
  $n = intval($val);
  if ($n < $min) $n = $min;
  if ($n > $max) $n = $max;
  return $n;
}

$n = null;
if (isset($_GET['n'])) $n = sanitize_int($_GET['n']);
if (isset($_POST['n'])) $n = sanitize_int($_POST['n']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Practice 4 – PHP Multiplication Table</title>
  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 2rem; line-height: 1.5; }
    form { margin-bottom: 1rem; display: flex; gap: .5rem; align-items: center; }
    input[type="number"] { width: 120px; padding: .4rem; }
    button { padding: .5rem .9rem; border-radius: 8px; border: 1px solid #ccc; background: #f6f6f6; cursor: pointer; }
    table { border-collapse: collapse; }
    th, td { border: 1px solid #bbb; padding: .4rem .6rem; text-align: right; }
    th { background: #f1f1f1; }
    caption { text-align: left; margin: .25rem 0 .5rem; font-weight: bold; }
  </style>
</head>
<body>
  <h1>Multiplication Table (PHP)</h1>
  <form method="get" action="">
    <label for="n">Enter a number (1–200):</label>
    <input type="number" id="n" name="n" min="1" max="200" value="<?php echo $n ? htmlspecialchars((string)$n) : '10'; ?>" required />
    <button type="submit">Generate</button>
  </form>

  <?php if ($n !== null): ?>
    <table>
      <caption>1 to <?php echo $n; ?></caption>
      <thead>
        <tr>
          <th>&times;</th>
          <?php for ($j = 1; $j <= $n; $j++): ?>
            <th><?php echo $j; ?></th>
          <?php endfor; ?>
        </tr>
      </thead>
      <tbody>
        <?php for ($i = 1; $i <= $n; $i++): ?>
          <tr>
            <th><?php echo $i; ?></th>
            <?php for ($j = 1; $j <= $n; $j++): ?>
              <td><?php echo $i * $j; ?></td>
            <?php endfor; ?>
          </tr>
        <?php endfor; ?>
      </tbody>
    </table>
  <?php endif; ?>
  <p><a href="index.html">Back to Lab 3 Index</a></p>
</body>
</html>
