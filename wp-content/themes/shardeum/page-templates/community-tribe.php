<?php
/*
Template Name: Tribe
*/

get_header(); 

$GLOBALS['path'] = esc_url( $GLOBALS['path'] );

?>

<!-- SECTION: HERO -->

<section id="tier-hero" class="gradbg5 tribe nopad has-open has-shape has-ticker-sm">
	<?php $hasImg = true; $ticker = 'flags'; include('tier-hero.php'); ?>

	<!-- OCC Details -->
	<div class="occ max-wrap max-14 pad-wrap pt-120 pb-120 has-open ctablock">
		<header>	
	        <?php $text = get_field('occ_headline'); if($text != ''): ?><h2><?=$text?></h2><?php endif; ?>
			<?php $text = get_field('occ_intro'); if($text != ''): ?><p><?=$text?></p><?php endif; ?>
        </header>

		<div class="row spaced mt-80">
            <div class="col left">
				<?php echo wp_kses_post(get_field('occ_body')); ?>
				<?php $text = get_field('occ_overlay')['btn']; if($text != ''): ?>
					<a href="<?php echo esc_url('https://shardeum.org/occ/'); ?>" target="_blank" class="cta-btn split has-arr" data-text="The Guiding Principles of Shardeum"></a>
				<?php endif; ?>		
			</div>

            <div class="col right occ-buckets cn">
                <div class="connect-line" style="background-image: url(<?=$GLOBALS['path']?>img/developers/sphinx/testnet-line.svg);"></div>
                <?php
				
				$occ_cols = array('aqua','green','pink');
				$occ_buckets = get_field('occ_buckets');  

				foreach($occ_buckets as $key=>$row): ?>

				<div class="bucket <?=$occ_cols[$key]?>bg bdr anim">
					<div class="top bgtexture">
						<div class="bucket-img svg-sized"><img src="<?=esc_url($row['image']);?>"></div>
					</div>
					<div class="bot bdr">
						<h3><?= esc_html($row['title']);?></h3>
					</div>
				</div>
				
				<?php endforeach; ?>
				
            </div>
        </div>
	</div>

</section>

<!-- END HERO -->

<!-- SECTION: FIND YOUR TRIBE -->

<section id="comm-tribe" class="tanbg pt-80 has-open big-hl">
    <div class="max-wrap max-16">
	
		<header>
			<div class="projects-header big-hl-wrap">
            	<img src="<?=$GLOBALS['path']?>img/community/header-findyourtribe-mob.svg" alt="Find Your Tribe" class="mob">
				<svg class="dsk" style="overflow: visible;" version="1.1" id="a" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 1629 351" style="enable-background:new 0 0 1144 334;" xml:space="preserve">
						<g id="Group 1742">
							<path id="Vector_59" d="M99.151 173.821C99.5062 165.822 99.8613 157.824 100.228 149.827L65.7773 108.375C65.4222 116.373 65.067 124.371 64.7001 132.369L99.151 173.821Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_60" d="M92.5584 321.182C94.6947 273.276 96.8419 225.382 98.99 177.477L64.5391 136.025C62.391 183.93 60.2556 231.825 58.1075 279.73L92.5584 321.182Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_61" d="M43.5876 304.206C59.6149 310.694 75.954 316.354 92.5582 321.183L58.1073 279.731C41.5032 274.903 25.1649 269.231 9.13672 262.754L43.5876 304.206Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_62" d="M150.109 161.594L157.257 162.866L122.807 121.414C103.57 118.076 84.551 113.749 65.7773 108.387L100.228 149.839C116.677 154.537 133.305 158.443 150.12 161.595L150.109 161.594Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_63" d="M157.257 162.867C158.107 143.827 158.957 124.787 159.806 105.748L125.355 64.2959C124.506 83.3355 123.656 102.375 122.806 121.415L157.257 162.867Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_64" d="M122.806 121.403C123.656 102.363 124.505 83.3237 125.355 64.284C89.0333 58.0692 53.5487 48.0363 19.3555 34.2793C15.9445 110.437 12.5461 186.584 9.13509 262.742C25.1623 269.23 41.5015 274.89 58.1057 279.718C60.242 231.812 62.3892 183.919 64.5372 136.014C66.338 154.559 68.1261 173.115 69.9268 191.66C83.1746 195.248 96.557 198.313 110.05 200.866L112.599 143.747C96.4614 140.695 80.4746 136.909 64.6886 132.356C65.0437 124.358 65.3989 116.36 65.7658 108.363C84.5395 113.725 103.558 118.052 122.795 121.39L122.806 121.403Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_65" d="M104.381 233.124C117.628 236.711 131.011 239.777 144.504 242.33L110.053 200.878C96.5599 198.325 83.1774 195.26 69.9297 191.672L104.381 233.124Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_66" d="M144.503 242.33L147.064 185.212L112.613 143.76L110.064 200.879L144.503 242.33Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</g>
						<g id="Group 1741">
							<path id="Vector_67" d="M201.055 340.703L207.133 341.147L172.682 299.695C156.43 298.587 140.227 296.843 124.125 294.397L158.576 335.849C172.668 337.987 186.837 339.586 201.055 340.703Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_68" d="M207.133 341.146L217.353 112.684L182.902 71.2324L172.694 299.696L207.133 341.146Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_69" d="M172.696 299.695L182.916 71.233C166.664 70.125 150.461 68.3815 134.359 65.9355L124.139 294.398C140.241 296.844 156.444 298.587 172.696 299.695Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</g>
						<g id="Group 1740">
							<path id="Vector_70" d="M268.398 342.296C270.115 303.839 271.832 265.382 273.56 226.926L239.109 185.475C237.393 223.931 235.676 262.388 233.947 300.844L268.398 342.296Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_71" d="M293.622 227.369C288.672 189.524 283.733 151.68 278.806 113.837L244.355 72.3848C249.282 110.228 254.221 148.072 259.171 185.917L293.622 227.369Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_72" d="M332.16 338.441L338.402 337.82L303.952 296.368C287.355 298.051 270.718 299.34 254.046 300.152L288.497 341.604C303.068 340.902 317.631 339.833 332.149 338.44L332.16 338.441Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_73" d="M338.414 337.821L348.623 109.358L314.184 67.9072L303.963 296.369L338.414 337.821Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_74" d="M303.966 296.369L314.186 67.9071C297.59 69.5897 280.951 70.8904 264.281 71.6914L259.17 185.928C254.22 148.083 249.281 110.239 244.355 72.3959C227.708 72.7253 211.095 72.4772 194.458 71.7657L184.237 300.228C200.804 300.934 217.358 301.189 233.944 300.867C235.661 262.41 237.378 223.954 239.107 185.498C244.087 223.724 249.067 261.95 254.059 300.165C270.73 299.364 287.357 298.063 303.965 296.381L303.966 296.369Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_75" d="M218.7 341.669C235.266 342.375 251.82 342.631 268.407 342.308L233.956 300.856C217.368 301.19 200.815 300.923 184.249 300.217L218.7 341.669Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</g>
						<g id="Group 1743">
							<path id="Vector_76" d="M477.819 203.571C478.759 182.431 480.84 161.071 480.517 139.906C480.244 121.478 470.547 103.852 455.977 87.0238C447.52 77.247 434.649 58.7736 419.086 57.1622C402.139 55.4088 380.404 106.069 363.477 108.045L329.026 66.5936C325.603 142.762 321.836 218.928 318.436 295.098L352.887 336.55C371.794 334.335 390.656 331.797 409.466 328.84C434.631 324.881 455.924 320.08 467.64 295.022C480.316 267.932 476.532 232.437 477.82 203.559L477.819 203.571Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_77" d="M440.769 220.146C441.732 198.713 442.683 177.278 443.647 155.832C444.617 134.15 448.134 111.019 445.523 89.3338C442.098 60.8626 423.589 52.6681 397.453 56.9551C374.718 60.675 351.915 63.9044 329.034 66.5952C325.611 142.764 321.844 218.93 318.444 295.1C334.656 293.198 350.838 291.069 366.984 288.63C381.014 286.501 396.917 285.854 409.703 279.144C431.199 267.871 439.691 243.075 440.78 220.147L440.769 220.146Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_78" d="M397.361 125.52C395.944 153.926 394.882 182.336 393.524 210.747C392.605 230.078 388.444 235.605 368.653 238.238L374.363 110.529C389.602 108.209 398.365 107.699 397.36 125.531L397.361 125.52Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</g>
						<g id="Group 1738">
							<path id="Vector" d="M606.731 25.8083C601.438 66.226 580.653 157.048 574.216 197.306C571.135 158.798 568.042 120.289 564.96 81.7812C548.701 85.0706 532.43 88.3591 516.17 91.6602C520.12 145.735 524.071 199.798 528.032 253.874C539.375 251.578 521.451 249.667 532.793 247.383C524.178 264.703 537.865 265.992 520.518 266.703L486.119 225.301L484.037 271.854L518.436 313.256C535.243 317.421 554.448 314.5 569.361 305.693C597.319 289.186 607.126 254.389 613.275 224.619C624.038 172.48 632.358 119.715 641.13 67.2101C624.851 70.1432 622.967 22.6591 606.731 25.8083Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_2" d="M516.172 91.6595C520.122 145.734 524.073 199.797 528.034 253.873L493.635 212.471C489.674 158.396 485.723 104.333 481.773 50.2578L516.172 91.6595Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_3" d="M574.218 197.306C571.136 158.798 568.043 120.289 564.961 81.7806L530.562 40.3789C533.656 78.8879 536.737 117.396 539.819 155.904L574.218 197.306Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_4" d="M605.808 31.3412L606.73 25.808C590.451 28.7412 574.211 31.7837 557.974 34.933C552.682 75.3506 546.265 115.646 539.817 155.892C536.736 117.384 533.642 78.8755 530.561 40.3674C514.302 43.6568 498.031 46.9453 481.771 50.2464C485.721 104.321 489.672 158.384 493.633 212.46C504.976 210.164 516.319 207.868 527.673 205.584C519.093 222.907 503.443 224.576 486.131 225.29L484.049 271.843C568.187 292.703 579.632 180.437 589.515 125.464C595.148 94.1171 600.549 62.7287 605.821 31.3304L605.808 31.3412Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</g>
						<g id="Group 1737">
							<path id="Vector_5" d="M763.889 103.586C763.085 130.918 761.48 158.235 760.264 185.548C759.225 208.724 761.169 235.014 750.755 256.534C743.316 271.911 730.195 279.214 713.819 285.095C698.681 290.54 674.209 294.723 658.73 286.947C645.364 280.243 610.651 242.778 609.457 228.842C607.145 201.968 641.006 195.729 642.209 168.888C643.819 132.763 652.138 27.3741 695.324 12.0866C711.911 6.22138 731.08 35.3735 745.106 56.6697C755.125 71.8881 764.16 86.8652 763.901 103.587L763.889 103.586Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_6" d="M729.49 62.1837C728.686 89.5157 727.08 116.833 725.865 144.146C724.826 167.321 726.769 193.612 716.356 215.132C708.917 230.509 696.213 240.67 679.42 243.693C663.584 246.542 639.81 253.321 624.331 245.545C610.965 238.841 606.122 223.395 604.915 209.457C602.603 182.583 606.606 154.326 607.809 127.486C609.42 91.3608 604.126 32.9619 647.312 17.6744C663.899 11.8091 694.476 5.4476 710.707 15.256C726.939 25.0643 729.762 45.4515 729.502 62.1729L729.49 62.1837Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_7" d="M680.999 83.6728C681.718 72.4844 674.119 56.8019 661.913 69.8497C657.643 74.4159 657.574 81.6108 657.173 87.4324C656.201 101.451 655.941 115.571 655.31 129.615C654.643 144.567 653.645 159.541 653.285 174.505C653.178 179.12 652.166 186.136 655.31 190.066C666.22 203.686 676.093 183.211 676.952 174.044C679.725 144.132 679.435 113.677 681.011 83.6737L680.999 83.6728Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</g>
						<g id="Group 1736">
							<path id="Vector_8" d="M837.393 271.001C841.669 252.094 845.955 233.199 850.242 214.293L815.843 172.891C811.556 191.797 807.282 210.693 802.994 229.599L837.393 271.001Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_9" d="M781.91 49.3315C795.015 75.9954 746.62 168.677 734.84 194.29C731.466 201.633 748.159 247.49 788.851 273.06C803.061 281.991 823.292 278.771 837.405 271.001L803.006 229.6C790.729 236.376 773.701 239.677 760.331 234.569C741.216 227.259 735.328 205.442 734.098 186.915C730.719 136.159 756.214 88.298 754.669 37.6359C754.343 27.1474 752.155 17.3789 747.523 7.93068L781.921 49.3324L781.91 49.3315Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_10" d="M857.654 48.396C855.71 91.9324 853.754 135.468 851.81 179.004C851.187 192.931 851.788 211.055 841.849 222.255C836.653 228.11 828.908 230.139 822.717 224.378C815.358 217.534 817.298 204.595 818.335 195.866C822.377 161.891 834.321 129.374 837.223 95.1805C838.379 81.5311 838.907 66.0718 833.225 53.2442C825.519 35.8747 808.183 20.9447 796.126 6.43272C808.625 27.6233 796.885 56.2541 792.728 79.0009C787.57 107.228 773.864 142.541 774.998 171.535C775.595 186.797 797.473 194.546 808.777 179.099C816.902 168.008 816.757 152.544 817.337 139.477C819.318 95.3166 821.286 51.1555 823.267 6.99524L857.666 48.3969L857.654 48.396Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_11" d="M890.757 279.894L896.933 280.629L862.534 239.228C846.105 237.207 829.599 235.89 813.056 235.197L847.455 276.599C861.927 277.204 876.362 278.29 890.757 279.894Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_12" d="M896.923 280.617L907.133 52.4262L872.746 11.0254L862.536 239.216L896.923 280.617Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_13" d="M862.534 239.215L872.744 11.025C856.315 9.00466 839.808 7.68767 823.266 6.99452L817.923 126.48C817.217 142.257 818.656 161.143 810.839 175.604C803.489 189.214 787.338 190.029 783.593 173.189C778.048 148.289 791.837 115.571 796.903 91.4519C802.306 65.715 810.516 30.7948 796.137 6.42116C779.919 6.41508 763.723 7.04911 747.532 7.92001C760.637 34.5839 753.612 66.6751 747.737 94.2555C740.215 129.595 713.781 206.078 754.462 231.636C768.672 240.567 788.903 237.347 803.017 229.577C807.292 210.67 811.578 191.776 815.865 172.869L813.08 235.163C829.623 235.856 846.13 237.173 862.559 239.194L862.534 239.215Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</g>
						<g id="Group 1735">
							<path id="Vector_14" d="M1034.32 141.754C1033.15 168.041 1035.53 201.294 1002.74 206.657C1012.14 213.328 1012.4 227.665 1014.22 237.925C1018.74 263.362 1023.24 288.808 1027.73 314.265C1010.69 307.41 993.353 301.418 975.678 296.405C970.646 265.455 965.602 234.505 960.534 203.564L960.349 203.515L956.424 291.365C940.476 287.549 924.352 284.476 908.114 282.128L918.324 53.9372C945.465 57.8811 952.101 24.5424 976.44 37.9064C1000.78 51.2705 1035.39 116.453 1034.32 141.766L1034.32 141.754Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_15" d="M1027.72 314.254C1022.31 283.559 1018.95 251.485 1011.13 221.326C1009.39 214.618 1007.02 211.575 1002.66 206.557C990.936 193.041 979.774 179.011 968.344 165.257C977.746 171.927 978.001 186.264 979.82 196.525C984.344 221.961 988.843 247.407 993.33 272.864L1027.73 314.266L1027.72 314.254Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_16" d="M956.415 291.364L960.352 203.503L925.953 162.102L922.028 249.964L956.415 291.364Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_17" d="M908.102 282.116C924.34 284.464 940.452 287.536 956.413 291.353L922.014 249.951C906.065 246.135 889.942 243.062 873.703 240.714L908.102 282.116Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_18" d="M998.697 127.736C1000.08 96.724 1003.99 59.5929 976.429 37.8943C953.413 19.761 912.035 16.6136 883.914 12.5234L873.704 240.714C889.942 243.062 906.054 246.134 922.014 249.951L925.939 162.101L926.124 162.151C931.192 193.091 936.248 224.042 941.268 254.991C958.931 260.003 976.282 265.996 993.319 272.851C988.831 247.406 984.332 221.96 979.809 196.511C977.989 186.251 977.735 171.914 968.333 165.244C987.985 162.038 997.851 147.025 998.685 127.735L998.697 127.736Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_19" d="M951.183 100.778C950.768 117.676 943.779 121.383 927.951 117.376L929.98 71.9658C948.939 76.5454 952.276 81.2002 951.183 100.778Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_20" d="M975.68 296.394C993.343 301.406 1010.69 307.399 1027.73 314.254L993.332 272.852C976.295 265.997 958.956 260.005 941.281 254.992L975.68 296.394Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</g>
						<g id="Group 1736_2">
							<path id="Vector_21" d="M1136.12 337.286L1143.78 166.158L1108.45 123.629L1100.79 294.757L1136.12 337.286Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_22" d="M1085.55 327.669C1102.2 332.198 1118.97 335.342 1136.12 337.292L1100.8 294.756C1083.65 292.806 1066.88 289.663 1050.22 285.133L1085.55 327.669Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_23" d="M1064.77 146.741C1074.07 150.512 1083.56 153.78 1093.2 156.535L1057.88 113.999C1048.23 111.244 1038.74 107.976 1029.44 104.205L1064.77 146.741Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_24" d="M1165.36 167.692L1172.57 167.908L1137.24 125.372C1127.61 125.083 1118.04 124.513 1108.45 123.622L1143.78 166.158C1150.97 166.824 1158.15 167.33 1165.36 167.693L1165.36 167.692Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_25" d="M1172.57 167.907L1175.41 104.61L1140.08 62.0811L1137.25 125.371L1172.57 167.907Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_26" d="M1137.24 125.371L1140.08 62.0747C1103.17 61.3017 1066.57 54.8061 1032.27 40.9082L1029.44 104.198C1038.74 107.969 1048.23 111.237 1057.88 113.992L1050.22 285.12C1066.88 289.65 1083.65 292.793 1100.8 294.744L1108.45 123.615C1118.05 124.499 1127.62 125.076 1137.24 125.365L1137.24 125.371Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</g>
						<g id="Group 1735_2">
							<path id="Vector_27" d="M1296.9 324.024C1292.97 305.234 1289.05 286.451 1285.13 267.662C1283.25 258.655 1282.65 232.515 1270.49 230.258L1235.16 187.722C1247.33 189.986 1247.92 216.112 1249.8 225.126C1253.72 243.915 1257.65 262.705 1261.57 281.488L1296.9 324.024Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_28" d="M1226.11 245.624L1226.3 245.606L1190.98 203.07L1190.79 203.089L1226.11 245.624Z" stroke="black" stroke-width="2" stroke-miterlimit="10"/>
							<path id="Vector_29" d="M1222.07 335.878C1223.42 305.796 1224.77 275.713 1226.11 245.624L1190.79 203.088C1189.44 233.171 1188.09 263.253 1186.75 293.342L1222.07 335.878Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_30" d="M1171.9 338.908C1188.69 338.705 1205.38 337.617 1222.08 335.879L1186.75 293.343C1170.05 295.081 1153.36 296.168 1136.57 296.372L1171.9 338.908Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M1241.43 57.5146C1257.59 62.6573 1253.32 74.4652 1254.39 89.9797C1255.51 106.249 1251.83 126.446 1248.42 142.4C1244.6 160.327 1250.41 177.84 1235.18 187.716L1270.5 230.252C1282.65 222.371 1292.62 211.247 1297.89 197.642C1303.98 181.908 1302.91 164.089 1303.66 147.499C1304.44 128.799 1291.9 116.515 1279.99 98.4657C1270.26 83.72 1262.32 59.0412 1238.75 54.751" fill="#3042FB"/>
							<path d="M1241.43 57.5146C1257.59 62.6573 1253.32 74.4652 1254.39 89.9797C1255.51 106.249 1251.83 126.445 1248.42 142.4C1244.6 160.327 1250.41 177.84 1235.18 187.716L1270.5 230.252C1282.65 222.371 1292.62 211.247 1297.89 197.642C1303.98 181.908 1302.91 164.089 1303.66 147.499C1304.44 128.799 1291.9 116.515 1279.99 98.4657C1270.26 83.72 1262.32 59.0412 1238.75 54.751" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_32" d="M1228.17 199.679C1228.87 184.129 1229.56 168.577 1230.26 153.033L1194.93 110.497C1194.23 126.048 1193.54 141.599 1192.84 157.144L1228.17 199.679Z" stroke="black" stroke-width="2" stroke-miterlimit="10"/>
							<path id="Vector_33" d="M1268.32 104.962C1269.1 86.2618 1265.33 62.1895 1244.66 55.9289C1234.91 52.9804 1224.86 55.376 1215.06 56.7149C1205 58.093 1194.9 59.2629 1184.78 60.1452C1172.23 61.2391 1159.66 61.8206 1147.07 61.9544L1136.58 296.373C1153.38 296.17 1170.06 295.082 1186.76 293.344C1188.11 263.261 1189.45 233.178 1190.8 203.089L1190.99 203.071C1196.28 232.322 1201.58 261.573 1206.89 290.82C1225.21 288.163 1243.42 284.967 1261.59 281.488C1257.66 262.699 1253.74 243.916 1249.82 225.127C1247.94 216.12 1247.34 189.98 1235.17 187.722C1247.32 179.841 1257.29 168.717 1262.56 155.112C1268.65 139.378 1267.58 121.559 1268.33 104.969L1268.32 104.962Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_34" d="M1217.32 126.283C1216.98 133.903 1217.95 143.942 1212.39 150.117C1207.65 155.386 1199.46 156.397 1192.84 157.143C1193.54 141.592 1194.23 126.041 1194.93 110.497C1199.97 109.921 1209.2 106.784 1213.86 110.132C1218.52 113.48 1217.55 121.57 1217.32 126.282L1217.32 126.283Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_35" d="M1242.21 333.348C1260.52 330.692 1278.73 327.495 1296.9 324.017L1261.58 281.481C1243.4 284.952 1225.2 288.156 1206.88 290.812L1242.21 333.348Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</g>
						<g id="Group 1737_2">
							<path id="Vector_36" d="M1344.48 314.476L1357.11 311.939L1321.78 269.403C1304.94 272.785 1288.12 276.221 1271.28 279.589L1306.6 322.125C1319.23 319.602 1331.85 317.039 1344.48 314.476L1344.48 314.476Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_37" d="M1357.11 311.94C1359.88 249.954 1362.65 187.975 1365.43 125.989C1366.15 109.829 1366.87 93.6754 1367.6 77.5155L1332.27 34.9795C1329.5 96.9654 1326.73 158.945 1323.95 220.931C1323.23 237.091 1322.51 253.244 1321.78 269.404L1357.11 311.94Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_38" d="M1321.78 269.405C1324.56 207.419 1327.33 145.439 1330.1 83.4533C1330.83 67.2934 1331.54 51.1396 1332.27 34.9796C1315.43 38.3612 1298.61 41.7972 1281.77 45.165C1279 107.151 1276.22 169.13 1273.45 231.116C1272.73 247.276 1272.01 263.43 1271.28 279.59C1288.12 276.222 1304.95 272.793 1321.78 269.405Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</g>
						<g id="Group 1738_2">
							<path d="M1457.51 84.2325C1455.28 100.981 1449.91 116.997 1438.88 130.052L1474.21 172.588C1492.5 150.917 1499.19 114.044 1492.99 86.6028C1490.26 74.5216 1476.86 58.0391 1459.97 37.967C1446.72 22.2129 1435.61 17.6985 1422.42 19.68" fill="#3042FB"/>
							<path d="M1457.51 84.2325C1455.28 100.981 1449.91 116.997 1438.88 130.052L1474.21 172.588C1492.5 150.917 1499.19 114.044 1492.99 86.6028C1490.26 74.5216 1476.86 58.0391 1459.97 37.967C1446.72 22.2129 1435.61 17.6985 1422.42 19.68" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_40" d="M1494.75 234.01C1495.51 216.796 1497.74 176.471 1474.21 172.582L1438.89 130.047C1466.74 134.613 1460.61 190.356 1457.79 209.257C1455.65 223.575 1449.04 228.647 1436.2 237.046C1423.25 245.51 1402.79 243.77 1387.86 245.857C1368.91 248.511 1352.23 263.497 1333.43 267.113L1368.76 309.649C1391.25 305.32 1413.8 301.308 1436.53 298.5C1447.38 297.156 1460.24 297.912 1470.25 293.096C1479.74 288.531 1485.46 279.339 1488.88 269.696C1492.91 258.315 1494.2 246.011 1494.75 234.016L1494.75 234.01Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_41" d="M1421.5 249.287C1422.52 226.626 1423.53 203.965 1424.55 181.304L1389.22 138.768C1388.21 161.429 1387.19 184.09 1386.18 206.751L1421.5 249.287Z" stroke="black" stroke-width="2" stroke-miterlimit="10"/>
							<path id="Vector_42" d="M1444.92 233.611C1444.33 247.41 1432.37 247.719 1421.51 249.288L1386.18 206.752C1392.85 205.79 1401.75 206.235 1406.44 200.471C1410.8 195.114 1409.92 186.915 1408.91 180.592C1406.52 165.694 1399.25 150.089 1389.22 138.774C1410.87 164.84 1446.46 196.029 1444.92 233.611Z" stroke="black" stroke-width="2" stroke-miterlimit="10"/>
							<path id="Vector_43" d="M1424.8 175.676C1425.66 156.451 1426.52 137.232 1427.38 118.007L1392.05 75.4707C1391.19 94.6959 1390.33 113.915 1389.47 133.14L1424.8 175.676Z" stroke="black" stroke-width="2" stroke-miterlimit="10"/>
							<path id="Vector_44" d="M1445.55 129.388C1444.83 147.117 1437.88 163.449 1424.8 175.676L1389.47 133.14C1399.38 123.891 1407.01 110.952 1409.35 97.5139C1410.28 92.1254 1411.65 83.7403 1409.53 78.4554C1406.63 71.2306 1398.07 74.5978 1392.06 75.4709L1427.38 118.007C1439.19 116.297 1446.12 115.423 1445.55 129.389L1445.55 129.388Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-miterlimit="10"/>
							<path id="Vector_45" d="M1459.42 191.48C1460.18 174.266 1462.41 133.941 1438.88 130.053C1457.17 108.381 1463.86 71.5086 1457.66 44.0671C1454.93 31.9858 1447.64 21.5069 1434.62 19.8746C1421.6 18.2422 1405.86 22.1799 1392.68 24.162C1376.36 26.6133 1360.12 29.5762 1343.92 32.7012L1333.44 267.12C1355.92 262.791 1378.47 258.779 1401.21 255.971C1412.06 254.626 1424.92 255.383 1434.93 250.566C1444.42 246.002 1450.14 236.809 1453.55 227.167C1457.59 215.785 1458.88 203.482 1459.43 191.487L1459.42 191.48Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_46" d="M1409.59 191.074C1409.01 204.874 1397.05 205.183 1386.18 206.751C1387.19 184.09 1388.21 161.429 1389.22 138.768C1401.23 152.306 1410.34 172.791 1409.59 191.074Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_47" d="M1410.22 86.853C1409.5 104.581 1402.55 120.914 1389.47 133.14C1390.33 113.915 1391.19 94.6962 1392.05 75.471C1403.85 73.7614 1410.79 72.8867 1410.22 86.853Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</g>
						<g id="Group 1739">
							<path id="Vector_48" d="M1561.15 147.913L1562.26 123.299L1526.93 80.7695L1525.83 105.384L1561.15 147.913Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_49" d="M1557.01 240.511L1560.98 151.666L1525.66 109.131L1521.68 197.975L1557.01 240.511Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_50" d="M1615.36 257.096C1596.54 249.51 1577 243.968 1557.01 240.511L1521.68 197.975C1541.67 201.432 1561.2 206.974 1580.03 214.56L1615.36 257.096Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_51" d="M1612.74 315.699L1615.36 257.096L1580.04 214.561L1577.41 273.17L1612.74 315.699Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_52" d="M1623.22 81.2816C1588.5 67.2181 1551.44 60.7465 1514.08 60.0914L1478.75 17.5555C1516.11 18.2105 1553.18 24.6822 1587.9 38.7456L1623.22 81.2816Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_53" d="M1616.98 138.437L1620.61 139.885L1585.28 97.349C1566.46 89.7633 1546.92 84.2213 1526.93 80.7637L1562.26 123.3C1580.96 126.532 1599.27 131.594 1616.98 138.437Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_54" d="M1620.61 139.885L1623.23 81.2821L1587.9 38.7461L1585.28 97.3559L1620.61 139.885Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_55" d="M1585.28 97.3554L1587.9 38.7527C1553.18 24.6826 1516.11 18.2105 1478.75 17.5554C1475.98 79.5414 1473.21 141.521 1470.43 203.507C1469.71 219.667 1468.99 235.82 1468.26 251.98C1505.63 252.629 1542.69 259.107 1577.41 273.17L1580.04 214.568C1561.22 206.982 1541.68 201.44 1521.69 197.982L1525.66 109.138C1527.52 127.922 1529.37 146.704 1531.23 165.488C1544.4 168.248 1557.29 171.79 1570.01 176.184C1570.88 156.647 1571.76 137.11 1572.64 117.581C1557.3 112.322 1541.78 108.305 1525.83 105.398L1526.93 80.7837C1546.93 84.2413 1566.46 89.7833 1585.28 97.3691L1585.28 97.3554Z" fill="#FCFAEF" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_56" d="M1566.55 208.016C1579.73 210.777 1592.61 214.319 1605.33 218.712L1570.01 176.176C1557.28 171.782 1544.4 168.241 1531.22 165.48L1566.55 208.016Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_57" d="M1605.34 218.707C1606.21 199.17 1607.08 179.634 1607.96 160.104L1572.64 117.568C1571.76 137.105 1570.89 156.642 1570.01 176.171L1605.34 218.707Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path id="Vector_58" d="M1503.59 294.51C1540.95 295.158 1578.02 301.637 1612.74 315.7L1577.41 273.164C1542.7 259.101 1505.62 252.622 1468.26 251.974L1503.59 294.51Z" fill="#3042FB" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</g>
				</svg>
			</div>
			<div class="txt">
				<?php $text = get_field('tribe_headline'); if($text != ''): ?><h3><?=$text?></h3><?php endif; ?>
				<?php $text = get_field('tribe_intro'); if($text != ''): ?><p class="sm"><?=$text?></p><?php endif; ?>
				
				<?php if(get_field('tribe_cta') != ''): $btn_data = get_field('tribe_cta'); 
				?>
					<a href="<?= esc_url($btn_data['url']); ?>" target="<?= esc_attr($btn_data['target']); ?>" class="cta-btn split has-arr" data-text="<?= esc_attr($btn_data['title']); ?>"></a>
				<?php endif; ?>
			</div>
		</header>

		<!-- begin grid -->

        <div class="tribe-grid mod-grid-sm p-sm">
			<?php $platforms = get_field('platforms'); foreach($platforms as $key=>$row): ?>
			<div class="module tribe-mod has-arr-xmov">
				<div class="inner">	
					<div class="txt">
						<div class="mod-flag"><img src="<?= esc_url($row['icon']) ?>" alt="<?= esc_attr($row['name']);?>"></div>
						<p><strong><?= esc_html($row['name']); ?></strong></p>
					</div>
					<a href="<?= esc_attr($row['link']); ?>" target="_blank" class="full"></a>
				</div>
				<div class="arrow"><a href="<?=$row['link']?>" target="_blank" class=""><img src="<?=$GLOBALS['path']?>img/global/arrow.svg" alt="arrow"></a></div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- END FIND YOUR TRIBE -->

<!-- SECTION: CALLOUT -->

<section id="dev-callout" class="pt-100 pb-120">
	<div class="max-wrap">

		<?php 
		$callout_data = get_field('page_callout_block'); 
		if(!empty($callout_data))
		{
			$size = 'full'; 
			$nl_which_place = 'community';
			include('callout-module.php'); 
		}
		?>
		
	</div>
</section>

<!-- END CALLOUT -->

<!-- SECTION: CHANNELS -->

<section id="comm-channels" class="sidepad-sm orangebglt rounded-top pt-100 pb-100 has-open">
	<header>
		<?php 
		$header_data = get_field('channels_header'); 
		if(!empty($header_data)){
			include('section-header.php'); 
		}
		?>
	</header>

    <div class="stats-grid four-col mob-2col bdr mt-40">
	<?php 
		$stats_data = get_field('channels_grid'); 
		if(!empty($stats_data))
		{
			$cols = 4; 
			$hasBtn = true; 
			include('section-stats.php'); 
		}
	?>
    </div>
	
</section>

<!-- END CHANNELS -->

<!-- GLOBAL: OVERLAY -->

<div id="occ-overlay" class="overlay global">		
	<div class="blanket"></div>
	<div class="overlay-wrap">
		<div class="max-wrap">
			<div class="overlay-modal tanbg">
				<div class="close-btn"><span class="icon-close-x"></span></div>		
                <div class="overlay-contents occ">
					<?php $text = get_field('occ_overlay')['headline']; if($text != ''): ?>
						<h3><?= esc_html($text); ?></h3>
					<?php endif; ?>
					<?php $text = get_field('occ_overlay')['intro']; if($text != ''): ?>
						<p><?= esc_html($text); ?></p>
						<?php endif; ?>

					<?php foreach($occ_buckets as $key=>$row): ?>
					
					<div class="content-row<?php if($key==0){echo esc_attr(' first');} ?>">
						<div class="col left">
							<div class="bucket <?= esc_attr($occ_cols[$key]); ?>bg bdr">
								<div class="top bgtexture">
									<div class="bucket-img svg-sized"><img src="<?= esc_url($row['image'])?>"></div>
								</div>
								<div class="bot bdr">
									<h3>
										<?= esc_html($row['title']); ?>
								   </h3>
								</div>
							</div>
						</div>
						<div class="col right">
							<?= wp_kses_post($row['desc']); ?>
						</div>
					</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>	
	</div>
</div>

<!-- END OVERLAY -->

<?php get_footer(); ?>