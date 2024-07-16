<?php

foreach ($cta as $key => $row) {
	if ($row['type'] == 'cta') {
		print '<a href="' .  esc_url($row['link']['url']) . '" target="' . esc_attr($row['link']['target']) . '" class="cta-btn split has-arr" data-text="' . esc_attr($row['link']['title']) . '">
			<span class="cta-txt">' . esc_attr($row['link']['title']) . '</span>
			<span class="cta-arr">
				<span class="arr">
					<div class="arr-img">
						<img src="'.get_template_directory_uri().'/img/global/chevron-blue.svg">
					</div>
				</span>
			</span>
		</a>';
	} else {
		print '<a href="' . esc_url($row['link']['url']) . '" target="' . esc_attr($row['link']['target']) . '" class="ul-btn">' . esc_attr($row['link']['title']) . '</a>';
	}
}