<?php
/*
Template Name: Sphinx
*/

get_header();
?>

<!-- SECTION: HERO -->

<section id="tier-hero" class="aquabglt dev nopad has-open has-shape has-ticker-sm">
	<?php $hasImg = true;
	include('tier-hero.php'); ?>
</section>

<!-- END HERO -->

<!-- SECTION: FINAL TESTNET -->

<section id="dev-testnet" class="aquabglt pt-120 pb-120 has-open ctablock testnet">
	<div class="max-wrap max-14">
		<header class="has-br">
			<?php
			$header_data = get_field('buckets_header');
			if(!empty($header_data)){
				include('section-header.php'); 
			}
			?>
		</header>

		<div class="buckets spaced mt-30">

			<?php 
			$buckets = get_field('intro_buckets');

			foreach ($buckets as $key => $row) : ?>
				<div class="bucket anim" data-num="<?php echo ($key + 1); ?>">
					<div class="bucket-img"><img src="<?= esc_url($row['image']); ?>"></div>
					<h3><?= esc_html($row['title']); ?></h3>
					<p><?= esc_html($row['desc']); ?></p>

					<?php if ($key < 2) : ?>
						<div class="connect-line" style="background-image: url(<?php echo esc_url($GLOBALS['path']); ?>img/developers/sphinx/testnet-line.svg);"></div>
					<?php endif; ?>
				</div>

			<?php endforeach; ?>

		</div>

	</div>
</section>

<!-- END FINAL TESTNET -->

<!-- SECTION: TESTNETS -->

<section id="dev-future" class="sidepad-sm pt-100 has-open">
	<header>
		<?php $header_data = get_field('stats_header');
			if(!empty($header_data)):
				include('section-header.php'); 
			endif;
		?>
	</header>

	<?php

	$stats_groups = get_field('stats_grid');

	foreach ($stats_groups as $key => $row) : ?>
		<div class="grid-group cn mt-50">
			<div class="tags">
				<a href="#" class="tag"><?= $row['title'] ?></a>
			</div>
			<div class="stats-grid four-col bdr mt-20">
				<?php $stats_data = $row['stats'];
				$cols = 4;
				include('section-stats.php'); ?>
			</div>
		</div>
	<?php endforeach; ?>

</section>

<!-- END TESTNETS -->

<!-- SECTION: TESTNET HIGHLIGHTS -->

<section id="dev-highlights" class="pt-100 has-open dropmod">
	<div class="max-wrap max-14">
		<header>
		<?php $header_data = get_field('highlights_header');

		if(!empty($header_data)):
			include('section-header.php'); 
		endif;	

		?>
		</header>

		<div class="buckets mod-grid">
			<?php
			$buckets = get_field('highlights_buckets');
			foreach ($buckets as $key => $row) : ?>

				<div class="bucket rounded-sm-bdr bdr anim" data-num="<?php echo ($key + 1); ?>">
					<h4><?= $row['desc'] ?></h4>
				</div>

			<?php endforeach; ?>

		</div>

	</div>
</section>

<!-- END TESTNET HIGHLIGHTS -->

<!-- WRAPPER: ROUNDED GRADIENT  -->

<div class="wrapper rounded gradbg3 mt-120">

	<!-- SECTION: LIBERTY APPS -->

	<?php $projects = get_field('liberty_projects'); ?>

	<section id="dev-liberty" class="pt-80 has-open big-hl">
		<div class="max-wrap max-16">
			<header>
				<div class="projects-header lt spaced">
					<div class="header-img big-hl-wrap">
						<svg style="overflow: visible;" version="1.1" id="a" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 785 539" xml:space="preserve">
							<g id="Group 959" class="illus sun">
								<circle id="Ellipse 5" opacity="0.3" cx="676.482" cy="110.76" r="53.767" fill="#FBFF1E" />
								<circle id="Ellipse 6" cx="680.549" cy="103.999" r="102.667" fill="#FDFFA5" stroke="black" stroke-width="2" />
								<circle id="Ellipse 7" cx="680.549" cy="103.999" r="67.0143" fill="#FBFF1E" stroke="black" stroke-width="2" />
								<circle id="Ellipse 8" cx="680.548" cy="103.999" r="30.2828" fill="#FF4C0F" stroke="black" stroke-width="2" />
							</g>
							<g id="Group 1753">
								<path id="Vector" d="M56.9652 250.884C44.5584 257.976 34.7347 253.496 27.001 239.398L4.31641 216.066C14.1245 220.414 24.0812 224.245 34.2807 227.553L56.9652 250.884Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_2" d="M100.986 272.864C100.164 250.392 86.9905 235.254 71.0612 220.977C65.5584 216.043 59.0066 210.953 55.4764 204.299C53.269 200.139 51.8678 192.492 58.8814 193.274C68.0946 194.299 68.3294 206.223 67.7658 213.049L45.0812 189.717C45.6214 183.274 45.6996 174.102 38.8817 170.795C32.8544 167.87 29.7469 172.304 31.4924 178.012C33.465 184.462 39.5001 189.552 44.2828 193.947C50.9676 200.085 54.2944 209.108 60.173 216.059C73.3313 231.603 66.0437 240.548 60.173 260.338C54.0674 280.925 46.7251 283.427 31.8995 278.056C5.65333 268.548 3.2111 240.204 4.3148 216.067L26.9994 239.399C26.3888 253.613 9.8333 254.997 16.479 267.883C19.5005 273.74 40.5725 294.014 46.7955 297.775C55.0224 302.756 66.122 305.704 75.5543 307.228C82.881 308.409 90.8965 307.979 95.7184 301.622C101.597 293.881 101.26 282.036 100.986 272.864Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_3" d="M67.7666 213.056C77.4181 215.535 87.1322 217.568 96.9872 219.054L74.3027 195.722C64.4477 194.236 54.7257 192.203 45.082 189.725L67.7666 213.056Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_4" d="M89.0589 177.933C80.6285 167.722 64.5426 148.878 52.6055 145.164C56.5584 146.751 60.2609 148.769 63.4155 151.56V151.544C63.5564 151.662 63.6816 151.787 63.8147 151.912C63.8538 151.943 63.893 151.982 63.9321 152.021C64.1904 152.264 64.4409 152.498 64.6835 152.748C64.8088 152.874 64.9262 152.999 65.0514 153.132C65.2237 153.311 65.3959 153.491 65.5681 153.671C65.842 153.976 66.116 154.289 66.3743 154.609C66.3821 154.617 66.39 154.633 66.3978 154.641C66.5857 154.875 66.7735 155.11 66.9536 155.344C67.0475 155.462 67.1414 155.579 67.2275 155.704C67.4154 155.954 67.5954 156.212 67.7833 156.47C67.8616 156.588 67.9477 156.697 68.026 156.814C68.1982 157.065 68.3625 157.323 68.5269 157.573C68.613 157.706 68.6991 157.846 68.7852 157.979C68.934 158.214 69.0749 158.456 69.2158 158.691C69.3175 158.863 69.4114 159.035 69.5132 159.207C69.6306 159.418 69.748 159.629 69.8576 159.84C69.975 160.067 70.0925 160.294 70.2099 160.521C70.2881 160.685 70.3743 160.849 70.4525 161.013C70.6013 161.326 70.75 161.647 70.8909 161.959C70.93 162.045 70.9692 162.131 71.0083 162.217C75.0865 171.538 75.4387 182.852 74.5934 192.829C74.5934 192.868 74.5934 192.907 74.5855 192.946C74.5542 193.345 74.5151 193.743 74.4759 194.142C74.4759 194.213 74.4603 194.291 74.4525 194.361C74.4055 194.815 74.3585 195.268 74.3116 195.714L96.9961 219.046C98.4755 205.574 98.0998 188.857 89.0667 177.926L89.0589 177.933Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_5" d="M78.3024 249.532C77.4805 227.06 64.3065 211.922 48.3772 197.645C42.8744 192.711 36.3227 187.621 32.7924 180.967C30.585 176.807 29.1838 169.16 36.1974 169.942C45.4106 170.967 45.6454 182.891 45.0818 189.717C54.7333 192.195 64.4474 194.228 74.3024 195.714C75.7819 182.242 75.4061 165.525 66.373 154.594C57.9426 144.382 43.5398 142.56 31.6104 138.838C24.9021 136.751 16.7535 134.1 10.0061 137.611C1.64613 141.958 0.933815 153.343 1.00426 161.592C1.25475 191.304 20.7221 208.717 39.7903 228.389C43.665 232.385 53.9036 245.028 46.8274 250.705C43.391 253.465 38.3109 249.649 36.487 246.717C33.1055 241.291 33.6612 233.581 34.2875 227.537C24.088 224.23 14.1312 220.398 4.32319 216.051C3.43084 236.732 4.19795 262.378 24.1193 274.428C32.3462 279.408 43.4458 282.356 52.8781 283.881C60.2048 285.061 68.2204 284.631 73.0422 278.274C78.9208 270.534 78.5842 258.688 78.3102 249.516L78.3024 249.532Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
							<g id="Group 1752">
								<path id="Vector_6" d="M148.399 259.305L150.153 313.757L127.468 290.425L125.715 235.981L148.399 259.305Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_7" d="M136.274 259.399C140.321 259.438 144.36 259.415 148.407 259.313L125.723 235.981C121.684 236.083 117.637 236.114 113.59 236.067L136.274 259.399Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_8" d="M138.02 313.843L136.274 259.399L113.59 236.067L115.335 290.511L138.02 313.843Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_9" d="M107.915 311.92C117.934 313.03 127.946 313.663 138.028 313.851L115.343 290.519C105.269 290.332 95.2499 289.698 85.2305 288.588L107.915 311.92Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_10" d="M133.591 176.001C123.516 175.814 113.497 175.18 103.478 174.07L80.793 150.738C90.8124 151.849 100.824 152.482 110.906 152.67L133.591 176.001Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_11" d="M135.164 224.941L133.591 176.002L110.906 152.67L112.48 201.609L135.164 224.941Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_12" d="M147.298 224.848C143.259 224.949 139.212 224.98 135.165 224.934L112.48 201.602C116.527 201.641 120.566 201.617 124.613 201.516L147.298 224.848Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_13" d="M145.724 175.916L147.297 224.847L124.612 201.515L123.039 152.584L145.724 175.916Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_14" d="M175.704 173.781C165.723 174.837 155.759 175.587 145.724 175.924L123.039 152.592C133.074 152.255 143.039 151.505 153.019 150.449L175.704 173.781Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_15" d="M174.082 312.255L180.133 311.614L157.449 288.282C147.468 289.338 137.504 290.088 127.469 290.425L150.153 313.757C158.153 313.491 166.114 312.967 174.082 312.255Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_16" d="M157.449 288.283L153.011 150.441C143.031 151.497 133.066 152.248 123.031 152.584L124.604 201.515C120.565 201.617 116.518 201.648 112.472 201.601L110.898 152.67C100.824 152.482 90.8046 151.849 80.7852 150.739C81.9593 187.214 83.1335 223.698 84.3076 260.173C84.6129 269.642 84.9182 279.111 85.2234 288.58C95.2428 289.69 105.254 290.323 115.336 290.511L113.583 236.067C117.63 236.106 121.669 236.083 125.716 235.981L127.469 290.425C137.504 290.089 147.469 289.338 157.449 288.283Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_17" d="M180.135 311.614L175.704 173.781L153.02 150.449L157.45 288.282L180.135 311.614Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
							<g id="Group 1755">
								<path id="Vector_18" d="M224.263 269.246C224.74 258.354 225.225 247.462 225.703 236.57L203.018 213.238C202.541 224.13 202.056 235.022 201.578 245.914L224.263 269.246Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_19" d="M215.817 271.052C218.635 270.466 221.453 269.864 224.263 269.246L201.579 245.914C198.769 246.524 195.951 247.126 193.133 247.72L215.817 271.052Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_20" d="M214.22 306.057C214.752 294.391 215.284 282.718 215.817 271.052L193.132 247.72C192.6 259.386 192.067 271.059 191.535 282.725L214.22 306.057Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_21" d="M247.705 159.232C228.888 164.315 209.874 168.599 190.61 171.61L167.926 148.278C187.19 145.268 206.203 140.983 225.021 135.9L247.705 159.232Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_22" d="M255.541 296.143L263.04 294.024L240.355 270.692C230.39 273.507 220.394 276.158 210.336 278.613L233.02 301.945C240.551 300.1 248.057 298.168 255.541 296.143Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_23" d="M263.05 294.024C259.011 258.549 254.972 223.074 250.941 187.6C249.868 178.146 248.788 168.685 247.716 159.232L225.031 135.9C229.07 171.383 233.102 206.858 237.141 242.34C238.213 251.794 239.293 261.239 240.366 270.692L263.05 294.024Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_24" d="M217.415 236.03C218.174 218.468 218.934 200.915 219.685 183.353L197 160.021C196.241 177.583 195.482 195.137 194.73 212.698L217.415 236.03Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_25" d="M225.407 234.279C222.746 234.873 220.076 235.452 217.415 236.031L194.73 212.699C197.4 212.128 200.061 211.542 202.723 210.947L225.407 234.279Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_26" d="M222.542 208.82L225.399 234.278L202.714 210.947C200.804 193.972 198.902 176.997 196.992 160.021L219.677 183.353L222.534 208.82H222.542Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_27" d="M225.406 234.279C223.496 217.304 221.594 200.329 219.684 183.354C218.925 200.915 218.166 218.469 217.414 236.03C220.083 235.459 222.745 234.873 225.406 234.279Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_28" d="M184.106 310.983C194.204 309.662 204.231 308.004 214.227 306.057L191.543 282.726C181.547 284.673 171.52 286.33 161.422 287.652L184.106 310.983Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_29" d="M240.364 270.692C236.325 235.217 232.286 199.742 228.254 164.268C227.182 154.815 226.102 145.354 225.029 135.9C206.212 140.983 187.198 145.268 167.935 148.278C166.212 185.168 164.49 222.058 162.76 258.948C162.314 268.518 161.868 278.089 161.414 287.651C171.512 286.33 181.539 284.672 191.535 282.725C192.067 271.06 192.599 259.386 193.132 247.72C195.95 247.133 198.768 246.531 201.578 245.914C202.055 235.022 202.541 224.13 203.018 213.238C205.46 235.03 207.895 256.821 210.337 278.613C220.395 276.15 230.391 273.507 240.356 270.692H240.364Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_30" d="M199.865 185.488L202.723 210.947C200.061 211.541 197.392 212.119 194.73 212.698C195.49 195.137 196.249 177.583 197 160.021L199.858 185.488H199.865Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
							<g id="Group 1752_2">
								<path id="Vector_31" d="M295.024 230.518L295.134 230.479L272.449 207.147L272.34 207.187L295.024 230.518Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_32" d="M296.731 283.586L295.024 230.518L272.34 207.187L274.046 260.254L296.731 283.586Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_33" d="M297.634 163.838C295.238 172.767 304.585 187.185 297.634 193.175L320.318 216.507C330.611 207.616 336.952 195.286 336.545 181.524C336.161 169.561 338.33 150.577 327.833 142.023C319.903 135.557 307.81 111.021 289.172 115.814L297.641 163.83L297.634 163.838Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_34" d="M267.544 292.711C277.313 289.786 287.035 286.737 296.733 283.586L274.049 260.254C264.35 263.405 254.628 266.454 244.859 269.379L267.544 292.711Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_35" d="M308.395 279.692C318.955 276.087 329.499 272.404 340.019 268.682L317.335 245.351C306.814 249.072 296.278 252.755 285.711 256.36L308.395 279.692Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_36" d="M305.899 206.826C309.711 219.665 313.523 232.512 317.343 245.35L340.028 268.682C336.215 255.843 332.403 242.997 328.583 230.158C327.331 225.944 326.799 223.324 320.317 216.506L303.645 197.146L301.617 195.059L305.899 206.818V206.826Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_37" d="M313.849 158.2C313.466 146.237 315.712 127.48 305.137 118.699C295.298 110.528 280.636 118.777 270.601 122.084C260.582 125.384 250.523 128.527 240.418 131.545L244.848 269.387C254.617 266.462 264.339 263.413 274.038 260.262L272.331 207.194L272.441 207.155C276.864 223.559 281.278 239.964 285.701 256.368C296.26 252.763 306.804 249.081 317.325 245.359C313.513 232.52 309.701 219.673 305.881 206.835C304.628 202.62 303.618 193.128 297.615 193.183C307.908 184.292 314.248 171.962 313.841 158.2H313.849Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_38" d="M284.402 159.256C284.777 170.93 283.126 176.356 271.47 180.164L270.586 152.735C279.525 149.78 284.12 148.247 284.402 159.256Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
							<g id="Group 1757">
								<path d="M392.635 175.043C393.136 190.626 393.206 207.077 381.418 218.994C374.483 226.007 365.027 228.392 355.994 231.582C344.965 235.484 333.959 239.432 322.945 243.365L345.63 266.697C354.139 263.663 362.639 260.614 371.148 257.596C379.563 254.609 388.917 252.412 396.705 247.994C410.928 239.917 416.055 223.435 415.633 207.93C415.194 194.239 414.748 180.548 414.31 166.857C413.934 155.261 414.49 143.188 412.862 131.671C411.868 124.603 407.108 119.059 402.521 112.968C397.222 105.923 383.015 88.4085 374.694 88.0254" fill="#FF4C0F" />
								<path d="M392.635 175.043C393.136 190.626 393.206 207.077 381.418 218.994C374.483 226.007 365.027 228.392 355.994 231.582C344.965 235.484 333.959 239.432 322.945 243.365L345.63 266.697C354.139 263.663 362.639 260.614 371.148 257.596C379.563 254.609 388.917 252.412 396.705 247.994C410.928 239.917 416.055 223.435 415.633 207.93C415.194 194.239 414.748 180.548 414.31 166.857C413.934 155.261 414.49 143.188 412.862 131.671C411.867 124.603 407.108 119.059 402.521 112.968C397.222 105.923 383.015 88.4085 374.694 88.0254" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_40" d="M392.941 184.59C392.502 170.898 392.056 157.207 391.618 143.516C391.242 131.921 391.798 119.848 390.17 108.331C389.175 101.262 386.569 93.2089 379.829 89.6278C373.09 86.0467 366.467 88.4941 360.111 90.7303C346.296 95.5859 332.511 100.52 318.727 105.438C319.822 139.669 320.699 173.909 321.803 208.14C322.179 219.877 322.562 231.621 322.938 243.357C331.447 240.323 339.947 237.274 348.456 234.256C356.871 231.269 366.225 229.072 374.013 224.654C388.236 216.577 393.363 200.095 392.941 184.59Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_41" d="M362.469 132.061C362.939 148.739 363.495 165.409 364.066 182.087C364.223 186.794 365.045 192.604 362.235 196.756C359.628 200.618 354.571 201.353 350.446 202.737L347.965 125.681C356.614 122.616 362.172 120.99 362.469 132.054V132.061Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
							<g id="Group 1758">
								<path id="Vector_42" d="M450.35 141.616L449.888 127.143L427.203 103.812L427.665 118.284L450.35 141.616Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_43" d="M480.095 119.247L484.416 118.254L461.731 94.9219C450.146 97.5882 438.647 100.575 427.203 103.812L449.888 127.144C459.907 124.306 469.966 121.663 480.095 119.247Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_44" d="M478.012 134.321C468.744 136.596 459.538 139.036 450.349 141.616L427.664 118.284C436.846 115.704 446.059 113.265 455.327 110.989L478.012 134.321Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_45" d="M479.116 168.779L478.013 134.321L455.328 110.989L456.44 145.448L479.116 168.779Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_46" d="M450.419 143.821C452.337 154.127 454.254 164.432 456.172 174.745L433.488 151.413C431.57 141.108 429.652 130.803 427.734 120.489L450.419 143.821Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_47" d="M452.102 196.06L450.419 143.821L427.734 120.489L429.417 172.728L452.102 196.06Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_48" d="M456.181 174.745C463.805 172.65 471.445 170.664 479.124 168.787L456.439 145.455C448.76 147.332 441.12 149.325 433.496 151.413L456.181 174.745Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_49" d="M486.63 187.17C475.045 189.836 463.547 192.823 452.103 196.06L429.418 172.728C440.862 169.491 452.353 166.504 463.946 163.838L486.63 187.17Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_50" d="M483.305 83.787C461.591 88.7833 440.23 94.9681 419.024 101.786L396.34 78.4544C417.545 71.6362 438.914 65.4514 460.621 60.4551L483.305 83.787Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_51" d="M423.454 239.627C444.659 232.809 466.029 226.624 487.735 221.628L465.05 198.296C443.336 203.292 421.975 209.477 400.77 216.295L423.454 239.627Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_52" d="M461.724 94.9212L460.613 60.4629C438.899 65.4592 417.537 71.6441 396.332 78.4622L400.762 216.303C421.968 209.485 443.337 203.3 465.043 198.304L463.932 163.846C452.347 166.512 440.848 169.499 429.404 172.736L427.721 120.497C429.639 130.803 431.556 141.108 433.474 151.421C441.098 149.326 448.738 147.34 456.417 145.463L455.306 111.005C446.038 113.28 436.832 115.72 427.643 118.3L427.181 103.827C438.625 100.59 450.116 97.6031 461.709 94.9368L461.724 94.9212Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_53" d="M484.409 118.253L483.306 83.787L460.621 60.4551L461.725 94.9212L484.409 118.253Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_54" d="M487.734 221.628L486.63 187.17L463.945 163.838L465.049 198.296L487.734 221.628Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
							<g id="Group 1759">
								<path id="Vector_55" d="M540.329 175.121L541.542 212.754L518.858 189.422L517.645 151.789L540.329 175.121Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_56" d="M535.224 210.236C536.922 198.531 538.629 186.826 540.327 175.121L517.643 151.789C515.936 163.494 514.238 175.199 512.539 186.904L535.224 210.236Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_57" d="M491.522 82.0047C501.025 97.5567 497.784 117.949 495.483 135.002C493.675 148.427 466.583 176.278 475.835 186.216C493.518 205.216 492.015 204.341 502.293 213.317C511.162 221.066 526.238 216.781 535.224 210.244L512.539 186.912C504.782 192.558 492.767 196.514 483.561 192.401C470.841 186.717 468.556 169.46 468.282 157.286C467.703 131.131 476.36 105.563 474.794 79.3776C474.348 71.9261 472.759 65.1001 468.838 58.6729L491.522 82.0047Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_58" d="M520.729 76.868C510.937 78.2676 501.215 80.0191 491.524 82.0051L468.84 58.6732C478.53 56.6872 488.252 54.9357 498.045 53.5361L520.729 76.868Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_59" d="M537.105 74.9129C537.943 101.044 538.788 127.175 539.625 153.306C539.915 162.243 541.708 177.795 532.831 183.613C520.401 191.768 520.009 170.242 520.401 164.19C521.567 146.293 525.857 128.747 526.772 110.81C527.273 100.95 527.477 89.8863 523.062 80.7772C520.863 76.25 517.019 73.0442 513.552 69.4787C508.385 64.1618 503.211 58.8449 498.045 53.528C507.485 66.4371 504.605 86.6883 502.828 101.505C500.926 117.386 496.331 134.095 497.528 150.171C498.061 157.333 504.151 166.122 511.43 159.194C518.467 152.501 517.27 140.045 516.988 131.311C516.135 104.735 515.281 78.1578 514.42 51.5811L537.105 74.9129Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_60" d="M567.106 73.326C557.079 73.4042 547.098 74.0297 537.11 74.9133L514.426 51.5814C524.414 50.6979 534.394 50.0723 544.421 49.9941L567.106 73.326Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_61" d="M568.522 211.198L571.536 211.167L548.851 187.835C538.824 187.921 528.844 188.539 518.855 189.422L541.54 212.754C550.526 211.957 559.504 211.362 568.522 211.198Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_62" d="M571.537 211.167L567.106 73.326L544.422 49.9941L548.852 187.835L571.537 211.167Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_63" d="M548.853 187.835L544.423 49.9941C534.395 50.0723 524.415 50.6979 514.427 51.5814C515.202 75.6014 515.969 99.6135 516.744 123.633C517.081 134.025 519.296 147.552 513.237 156.864C507.977 164.941 499.249 161.235 497.778 152.603C495.343 138.364 500.071 121.89 502.012 107.792C504.275 91.4114 508.596 67.9544 498.044 53.5283C488.251 54.9279 478.529 56.6794 468.839 58.6654C478.342 74.2174 475.101 94.6093 472.8 111.663C470.991 125.088 468.62 138.505 468.291 152.079C467.993 164.535 468.901 181.51 479.61 189.978C489.128 197.507 503.555 193.441 512.541 186.905C514.239 175.2 515.946 163.495 517.644 151.79L518.858 189.422C528.846 188.539 538.826 187.913 548.853 187.835Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
							<g id="Group 1760">
								<path id="Vector_64" d="M631.003 149.022C627.974 125.4 624.952 101.779 621.923 78.1581L599.238 54.8262C602.268 78.4474 605.297 102.069 608.318 125.69L631.003 149.022Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_65" d="M608.462 213.216L597.738 109.137L581.871 68.4551L585.777 189.892L608.462 213.216Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_66" d="M578.349 211.19C588.431 211.409 598.442 212.074 608.462 213.215L585.777 189.884C575.758 188.742 565.746 188.077 555.664 187.858L578.349 211.19Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_67" d="M645.313 220.323C648.241 181.087 651.169 141.86 654.112 102.624L631.427 79.292C628.484 118.528 625.549 157.756 622.629 196.991L645.313 220.323Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_68" d="M688.451 235.914L684.021 98.0731L661.336 74.7412L665.766 212.582L688.451 235.914Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_69" d="M621.103 215.053C629.251 216.444 637.329 218.196 645.313 220.323L622.629 196.991C614.645 194.864 606.567 193.12 598.418 191.721L621.103 215.053Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_70" d="M684.638 234.194L688.451 235.914L665.766 212.582C655.817 208.102 645.704 204.145 635.332 200.729L658.017 224.06C667.058 227.039 675.903 230.417 684.638 234.202V234.194Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_71" d="M665.765 212.582L661.334 74.7412C645.749 67.6338 629.577 61.8946 612.936 57.8053C611.394 80.4335 609.852 103.062 608.318 125.69C605.288 102.069 602.267 78.4474 599.237 54.8263C583.402 51.8394 567.34 50.2912 551.23 50.0254L555.661 187.866C565.743 188.085 575.755 188.75 585.774 189.892L581.868 68.4548C587.394 109.544 592.913 150.632 598.423 191.729C606.572 193.121 614.65 194.872 622.634 196.999C625.562 157.763 628.489 118.535 631.433 79.2997L635.339 200.737C645.702 204.153 655.816 208.11 665.773 212.59L665.765 212.582Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
							<g id="Group 1750">
								<path id="Vector_72" d="M145.643 536.867L143.592 485.738L112.164 453.923L114.215 505.051L145.643 536.867Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_73" d="M97.6808 526.578L90.221 340.431L58.8008 308.615L66.2605 494.762L97.6808 526.578Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_74" d="M140.067 536.468L145.633 536.867L114.213 505.051C83.2074 502.815 53.384 495.989 24.5391 484.425L55.9593 516.24C83.043 527.101 110.996 533.817 140.067 536.468Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_75" d="M114.216 505.051L112.165 453.923C98.5134 453.016 84.9794 451.21 71.5784 448.465C69.8094 463.892 68.0403 479.327 66.2634 494.754L58.8037 308.607C44.5026 305.057 30.6241 300.546 16.957 295.049L24.5499 484.409C53.3948 495.974 83.2182 502.807 114.224 505.036L114.216 505.051Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
							<g id="Group 1746">
								<path id="Vector_76" d="M188.883 536.601L193.932 536.21L162.512 504.395C149.033 505.497 135.546 505.888 122.027 505.442L153.448 537.258C165.275 537.641 177.079 537.399 188.883 536.601Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_77" d="M193.931 536.202L186.338 346.842L154.918 315.026L162.511 504.387L193.931 536.202Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_78" d="M162.511 504.387L154.918 315.026C141.439 316.129 127.952 316.52 114.434 316.074L122.026 505.435C135.545 505.872 149.032 505.481 162.511 504.387Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
							<g id="Group 1747">
								<path id="Vector_79" d="M299.604 462.547C300.472 479.733 296.868 500.522 282.778 513.048C270.606 523.862 249.889 524.357 234.413 527.242C223.799 529.22 213.969 534.107 203.245 535.303L195.652 345.942C212.443 344.082 217.131 304.189 233.765 301.233C248.246 298.661 253.193 307.09 277.6 334.261C289.983 348.046 291.909 371.104 290.461 385.976C289.271 398.173 285.717 409.847 279.064 420.199C297.568 419.136 298.977 450.623 299.604 462.555V462.547Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_80" d="M299.728 465.229C299.211 453 298.382 419.081 279.063 420.192L247.643 388.376C270.907 387.055 269.059 435.282 268.167 448.567C267.345 460.725 264.746 474.682 255.322 483.33C246.054 491.829 230.594 493.127 218.782 495.692C203.276 499.054 187.613 501.744 171.84 503.487L203.26 535.303C227.087 532.66 251.768 528.68 274.727 521.651C298.468 514.372 300.534 486.254 299.744 465.245L299.728 465.229Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_81" d="M268.311 433.421C267.794 421.192 266.965 387.274 247.646 388.384C259.38 370.134 261.743 346.333 258.839 325.167C257.775 317.426 255.325 308.474 248.499 303.798C239.928 297.926 229.462 302.14 220.398 304.259C201.878 308.591 183.146 312.024 164.242 314.127L171.835 503.487C195.662 500.844 220.343 496.865 243.302 489.835C267.043 482.556 269.109 454.439 268.319 433.429L268.311 433.421Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_82" d="M228.246 441.178C228.802 452.344 219.189 453.634 210.422 455.44L208.223 400.527C218.657 410.88 227.58 426.275 228.246 441.178Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_83" d="M221.616 357.366C222.32 371.565 217.859 385.452 208.035 395.984L206.164 349.399C215.675 347.452 221.271 346.083 221.608 357.366H221.616Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
							<g id="Group 1749">
								<path id="Vector_84" d="M381.403 343.753L393.199 339.672L361.779 307.856C346.053 313.298 330.327 318.748 314.578 324.136L345.998 355.951C357.81 351.909 369.607 347.835 381.395 343.746L381.403 343.753Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_85" d="M346.805 375.843L346.006 355.959L314.586 324.144L315.377 344.027L346.805 375.843Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_86" d="M386.522 410.137L384.627 362.801L353.199 330.985L355.101 378.329L386.522 410.137Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_87" d="M349.805 450.64L346.924 378.869L315.504 347.054L318.377 418.824L349.805 450.64Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_88" d="M355.158 420.982C365.616 417.377 376.074 413.765 386.524 410.145L355.104 378.329C344.654 381.949 334.196 385.562 323.738 389.166L355.158 420.982Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_89" d="M398.897 481.697L397.002 434.36L365.574 402.545L367.476 449.881L398.897 481.697Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_90" d="M310.932 511.283C340.458 502.01 369.663 491.806 398.907 481.696L367.487 449.881C338.243 459.991 309.038 470.187 279.512 479.468L310.932 511.283Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_91" d="M393.209 339.672L391.307 292.336L359.887 260.521L361.781 307.857L393.209 339.672Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_92" d="M361.779 307.857L359.885 260.513C330.641 270.623 301.436 280.819 271.91 290.1L279.503 479.46C309.029 470.187 338.234 459.983 367.478 449.873L365.584 402.529C349.858 407.971 334.132 413.421 318.383 418.808L315.502 347.038C318.25 361.073 320.99 375.108 323.737 389.143C334.195 385.538 344.653 381.926 355.102 378.306L353.208 330.962C340.606 335.333 328.003 339.688 315.385 344.004L314.587 324.12C330.336 318.733 346.054 313.275 361.787 307.841L361.779 307.857Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
							<g id="Group 1748">
								<path id="Vector_93" d="M499.437 306.699C500.525 333.808 501.386 356.944 478.333 375.186C486.662 375.796 488.055 388.729 489.879 394.843C495.288 412.975 500.689 431.115 506.082 449.255C491.468 452.719 476.995 456.644 462.592 460.89C456.338 438.215 450.075 415.532 443.813 392.857L443.657 392.904L446.577 465.808C433.199 470.093 419.876 474.519 406.577 479.046L398.984 289.685C412.057 285.236 419.908 239.175 433.512 236.805C454.146 233.217 464.408 250.52 473.418 261.49C487.86 279.083 498.748 290.061 499.421 306.692L499.437 306.699Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_94" d="M468.923 297.606C468.234 280.389 470.754 255.923 456.9 242.631C443.146 229.432 422.012 240.074 406.896 244.851C393.73 249.011 380.643 253.421 367.57 257.878L375.163 447.238C388.462 442.711 401.785 438.285 415.162 434.001L412.243 361.096L412.399 361.049C418.661 383.725 424.924 406.4 431.178 429.083C445.581 424.837 460.054 420.912 474.668 417.448C469.275 399.308 463.874 381.168 458.465 363.035C456.641 356.921 455.248 343.981 446.919 343.379C461.213 332.064 469.627 316.035 468.931 297.614L468.923 297.606Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_95" d="M428.322 295.8C428.964 311.829 426.804 318.999 410.749 323.987L409.238 286.307C421.747 282.382 427.829 280.881 428.322 295.8Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_96" d="M462.6 460.897C477.003 456.652 491.476 452.727 506.09 449.263L474.67 417.447C460.056 420.911 445.583 424.836 431.18 429.082L462.6 460.897Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_97" d="M406.584 479.053C419.883 474.526 433.206 470.1 446.584 465.815L415.163 434C401.786 438.285 388.463 442.71 375.164 447.238L406.584 479.053Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
							<g id="Group 1744">
								<path id="Vector_98" d="M504.674 258.495L506.725 309.624L475.305 277.808L473.254 226.68L504.674 258.495Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_99" d="M593.26 248.447L595.31 299.576C587.514 299.638 579.749 299.904 571.961 300.373C573.808 346.451 575.655 392.528 577.503 438.605C563.718 439.559 550.012 441.295 536.399 443.625L530.858 305.393C523.092 306.777 515.367 308.309 507.656 309.967L505.605 258.839C534.474 252.67 563.687 248.455 593.26 248.455V248.447Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-miterlimit="10" />
								<path id="Vector_100" d="M562.951 267.424L560.9 216.296C531.327 216.296 502.114 220.51 473.246 226.68L475.297 277.808C483.007 276.15 490.733 274.626 498.498 273.234L504.04 411.466C517.652 409.136 531.366 407.4 545.143 406.446C543.296 360.369 541.448 314.291 539.601 268.214C547.382 267.753 555.155 267.479 562.951 267.416V267.424Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_101" d="M535.467 443.289C549.079 440.959 562.793 439.223 576.57 438.27L545.15 406.454C531.365 407.408 517.659 409.144 504.047 411.474L535.467 443.289Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_102" d="M588.532 299.286L594.38 299.239L562.959 267.424C555.163 267.486 547.398 267.752 539.609 268.221L571.03 300.037C576.861 299.685 582.693 299.435 588.532 299.286Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_103" d="M594.377 299.24L592.327 248.111L560.898 216.296L562.949 267.424L594.377 299.24Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
							<g id="Group 1751">
								<path id="Vector_104" d="M597.002 248.15C604.165 294.322 611.319 340.501 618.458 386.672L587.038 354.856C579.899 308.677 572.744 262.506 565.582 216.335L597.002 248.15Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_105" d="M653.385 351.956C648.046 318.482 642.708 285.002 637.354 251.528L605.934 219.713C611.28 253.186 616.626 286.659 621.965 320.14L653.385 351.956Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_106" d="M700.489 273.586L700.88 269.332L669.46 237.517C665.765 277.511 662.392 317.693 657.124 357.515C654.587 376.718 649.758 402.943 628.287 409.495C613.891 413.89 596.248 408.995 583.184 402.615L614.604 434.43C635.3 444.54 664.466 448.974 678.063 426.189C691.988 402.865 690.853 369.4 693.601 343.425C696.058 320.163 698.336 296.878 700.497 273.586H700.489Z" fill="#FF4C0F" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
								<path id="Vector_107" d="M669.071 241.778L669.463 237.524C656.164 232.176 642.637 227.672 628.712 224.232C627.123 256.235 624.548 288.207 621.957 320.148C616.618 286.675 611.28 253.194 605.926 219.721C592.548 217.711 579.1 216.609 565.574 216.343C572.737 262.514 579.891 308.693 587.03 354.864C596.478 355.521 605.887 356.616 615.217 358.187C608.391 371.683 593.308 366.452 581.629 363.997C582.145 376.875 582.662 389.752 583.179 402.63C603.875 412.74 633.041 417.174 646.637 394.389C660.563 371.065 659.428 337.6 662.175 311.625C664.633 288.364 666.911 265.079 669.071 241.786V241.778Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
							</g>
						</svg>
					</div>
					<div class="header-txt bot">
						<h4><?php echo esc_html(get_field('liberty_subhead')); ?></h4>
					</div>
				</div>
			</header>

			<div id="mod-swiper" class="modules mod-grid-sm project-mods p-sm mt-50 has-swipe" data-cur="0" data-total="<?php echo count($projects); ?>" data-gaps="40,15,7" data-gap="0" data-modw="0" data-max="2000" data-swipe-max="2000">
				<?php foreach ($projects as $key => $row) : ?>
					<div class="module project-mod short has-ul">
						<div class="inner">
							<div class="txt">
								<div class="header">
									<div class="mod-logo">
										<div class="retina"><img src="<?= esc_url($row['logo']); ?>" alt="<?= esc_attr($row['title']); ?>"></div>
									</div>
									<p><strong><?= esc_attr($row['title']); ?></strong></p>
								</div>
								<span class="has-check p-sm"><?= $row['bullets']; ?></span>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="slide-arrows cn mob">
				<div>
					<a href="#" class="back slide-arrow off"><img src="<?php echo esc_url($GLOBALS['path']); ?>img/global/arrow.svg" alt="arrow back"></a>
					<a href="#" class="next slide-arrow"><img src="<?php echo esc_url($GLOBALS['path']); ?>img/global/arrow.svg" alt="arrow next"></a>
				</div>
			</div>

		</div>
	</section>

	<!-- END LIBERTY APPS -->

	<!-- COMPONENT: NEWS TICKER -->

	<div id="dev-ticker" class="has-ticker">
		<?php $ticker_data = get_field('ticker_news');
		if(!empty($ticker_data)):
			$darkticker = true;	
			include('ticker.php'); 
		endif;	
		?>
	</div>

	<!-- END NEWS TICKER -->

	<!-- SECTION: OPPORTUNITY -->

	<section id="dev-opp" class="pt-80 pb-120 has-open">
		<div class="max-wrap max-14">

			<header>
				<?php $header_data = get_field('opportunity_header');
				if(!empty($header_data)){
					include('section-header.php');
				}
				?>
			</header>

			<?php

			$cols = array('yellow', 'orange', 'pink');
			$buckets = get_field('opportunity_buckets');

			foreach ($buckets as $key => $row) : ?>
				<div class="callout-module-grid mt-<?php if ($key == 0) {
														echo esc_html('70');
													} else {
														echo esc_html('30');
													} ?> has-open ctablock">
					<div class="col lt <?= esc_attr($cols[$key]); ?>bg bgtexture bdr anim">
						<div class="mod-img bucket-img svg-sized"><img src="<?= esc_url($row['image']); ?>"></div>
						<h2 class="bot"><?= esc_html($row['title']); ?></h2>
						<?php if ($row['cta'] != '') : $btn_data = $row['cta']; ?>
							<a href="<?= esc_attr($btn_data['url']); ?>" target="<?= esc_attr($btn_data['target']); ?>" class="cta-btn split has-arr" data-text="<?= esc_attr($btn_data['title']); ?>"></a>
						<?php endif; ?>
					</div>
					<div class="col rt text-grid bdr">
						<?php foreach ($row['features'] as $key2 => $row2) : ?>
							<div class="text-box">
								<div class="inner">
									<p><?= esc_html($row2['text']); ?></p>
								</div>
							</div>
						<?php endforeach; ?>

						<?php
						// add empty slot to fill row if odd amount
						if (count($row['features']) % 2 != 0) {
							echo '<div class="text-box empty"><div class="inner"></div></div>';
						}
						?>
					</div>
				</div>
			<?php endforeach; ?>

		</div>
	</section>

	<!-- END OPPORTUNITY -->

</div>

<!-- END ROUNDED GRADIENT -->

<!-- SECTION: CALLOUT -->

<section id="dev-callout" class="pt-100 pb-100">
	<div class="max-wrap">

		<?php $callout_data = get_field('page_callout_block');

		if(!empty($callout_data))
		{
			$size = 'full';
			$nl_which_place = 'betanet';
			include('callout-module.php'); 
		}
		?>

	</div>
</section>

<!-- END CALLOUT -->

<!-- SECTION: ROADMAP -->

<?php

$rm_data = get_field('roadmap_data');
$tot = esc_attr(count($rm_data));

?>

<section id="dev-roadmap" class="aquabglt rounded nopad pb-120 has-roadmap" data-cur="0" data-total="<?= $tot ?>">

	<header class="pad-wrap">
		<h2><?php echo get_field('rm_headline'); ?></h2>
	</header>

	<div class="max-wrap pad-wrap max-14 mt-70">

		<div class="rm-module or module bdr bgtexture">

			<div class="background dsk-only">
				<div class="base" data-num="1"><img data-src="<?php echo esc_url($GLOBALS['path']); ?>img/developers/sphinx/roadmap-shapes-or@2x.png" class="lazy-load" alt=""></div>
				<div class="base" data-num="2"><img data-src="<?php echo esc_url($GLOBALS['path']); ?>img/developers/sphinx/roadmap-shapes-or@2x.png" class="lazy-load" alt=""></div>
			</div>

			<div class="mod-slide">
				<div class="header-year">
					<div class="slide-wrap">

						<?php foreach ($rm_data as $key => $row) : ?>
							<div class="rm-year<?php if ($key == 0) {
													print esc_html(' on');
												} ?>" data-num="<?= $key ?>">
								<h2><?= esc_html($row['year']); ?></h2>
							</div>
						<?php endforeach; ?>

					</div>

					<div class="background mob">
						<div class="base" data-num="1"><img data-src="<?php echo esc_url($GLOBALS['path']); ?>img/developers/sphinx/roadmap-shapes-or@2x.png" class="lazy-load" alt=""></div>
						<div class="base" data-num="2"><img data-src="<?php echo esc_url($GLOBALS['path']); ?>img/developers/sphinx/roadmap-shapes-or@2x.png" class="lazy-load" alt=""></div>
					</div>
				</div>
				<div class="module-contents">
					<div class="slide-wrap rm has-swipe" data-cur="0" data-total="<?= esc_attr($tot); ?>" data-modw="0" data-gap="12" data-swipe-max="1024">

						<?php foreach ($rm_data as $key => $row) : ?>
							<div class="rm-slide inner module<?php if ($key == 0) {
																	print esc_html(' on');
																} ?>" data-num="<?= esc_attr($key); ?>">
								<div class="rm-contents has-check p-sm">
									<?= $row['bullets'] ?>
								</div>
							</div>
						<?php endforeach; ?>

					</div>

					<div class="slide-arrows">
						<div>
							<a href="#" class="back slide-arrow"><img src="<?php echo esc_url($GLOBALS['path']); ?>img/global/arrow.svg" alt="arrow back"></a>
							<a href="#" class="next slide-arrow"><img src="<?php echo esc_url($GLOBALS['path']); ?>img/global/arrow.svg" alt="arrow next" class="arrow-bump"></a>
						</div>
					</div>
				</div>
			</div>

		</div>

	</div>
</section>

<!-- END ROADMAP -->

<!-- SECTION: FAQ -->

<section id="dev-faq" class="sidepad-sm pt-80 pb-100">
	<header>
		<h2><?php echo esc_html(get_field('faq_headline')); ?></h2>
	</header>

	<div class="faq-wrap mt-80 faqcontainer">

		<?php

		$faqs = get_field('faq_items');
		foreach ($faqs as $key => $row) : ?>

			<div class="faq-question">
				<div class="inner-wrap">
					<div class="question">
						<div class="arr"><span class="icon-arrow"></span></div>
						<p><?= esc_html($row['question']); ?></p>
					</div>
					<div class="answer">
						<div>
							<div>
								<?= wp_kses_post($row['answer']); ?>
								<div class="answer-a"><img src="<?php echo esc_url($GLOBALS['path']); ?>img/developers/sphinx/faq-a.svg" alt="A"></div>
							</div>
						</div>
					</div>
				</div>
			</div>

		<?php endforeach; ?>

	</div>
	<div class="load-more-btn text-center">
		<button class="cta-btn split has-arr" data-text="Load More" id="load-more-btn">
			 <?php echo esc_html('Load More'); ?>
		</button>
	</div>
</section>

<!-- END FAQ -->

<?php get_footer(); ?>