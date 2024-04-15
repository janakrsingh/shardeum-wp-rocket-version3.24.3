<?php

foreach ($cta as $key => $row) {
	if ($row['type'] == 'cta') {
		print '<a href="' .  esc_url($row['link']['url']) . '" target="' . esc_attr($row['link']['target']) . '" class="cta-btn split has-arr" data-text="' . esc_attr($row['link']['title']) . '"></a>';
	} else {
		print '<a href="' . esc_url($row['link']['url']) . '" target="' . esc_attr($row['link']['target']) . '" class="ul-btn">' . esc_attr($row['link']['title']) . '</a>';
	}
}