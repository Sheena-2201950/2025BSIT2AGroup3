<?php
// /views/sidebar.php (relative version; works when included from /beds/*)
function active($key, $active) { return ($key === $active) ? 'active' : ''; }
?>
<aside class="sidebar">

  <a href="index.php" class="<?= active('home', $active ?? '') ?>">
    <i class="fas fa-house"></i> Home
  </a>

  <a href="PatientsRecords.php" class="<?= active('history', $active ?? '') ?>">
    <i class="fas fa-file"></i> Patient History
  </a>

  <a href="beds.php" class="<?= active('beds', $active ?? '') ?>">
    <i class="fas fa-bed"></i> Bed & Room
  </a>

  <a href="Message.php" class="<?= active('messages', $active ?? '') ?>">
    <i class="fas fa-comment"></i> Staff Messages
  </a>
</aside>