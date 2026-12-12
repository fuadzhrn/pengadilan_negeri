<?php if (!isset($p, $id)) { http_response_code(404); exit; } ?>
<input type="hidden" name="token" value="<?= tokenSurat() ?>">
<input type="hidden" name="id" value="<?= $id ?>">
<input type="hidden" name="versi" value="<?= (int) $p['versi'] ?>">
