<?php
defined('ABSPATH') || die('Restricted Access');
?>
<div class="cell">
	<spectrum :name="<?php echo esc_attr(json_encode((string)$name)); ?>" v-model="<?php echo esc_attr($vModel); ?>" :value="<?php echo esc_attr(json_encode((string)$value)); ?>">
</div>
