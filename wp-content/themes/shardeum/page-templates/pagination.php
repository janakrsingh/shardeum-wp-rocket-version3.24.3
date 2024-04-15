<?php
	
$pag = '';
$pagC = 1;
$pagTot = 4;
$pagMin = 4;
$totPages = ceil($tot/$perpage);
			
// grab all pages

for($i=1;$i<$totPages+1;$i++){

	// grab 1 page back if not at end
	if($i == ($paged-1) && $paged <= $totPages-$pagTot){
		$pag .=  '<li><a href="' . get_site_url() . $baseURL . 'page/' . $i . '">' . $i . '</a></li>' . "\n";
		$pagC++;
	}
	
	// add in active page
	if($i == $paged){
		$pag .= '<li class="active">';
		$pag .= '<a href="#">' . $paged . '</a></li>' . "\n";
	}
	
	// next 3 pages
	if($paged < $totPages-$pagTot){
		if($i > $paged && $pagC < $pagTot){
			$pag .=  '<li><a href="' . get_site_url() . $baseURL . 'page/' . $i . '">' . $i . '</a></li>' . "\n";
			$pagC++;
		}
	}

	// if near end, previous 3 pages
	if($paged >= $totPages-$pagTot){
		if($i>($totPages-$pagTot) && $pagC < $pagTot && $i != $paged){
			$pag .=  '<li><a href="' . get_site_url() . $baseURL . 'page/' . $i . '">' . $i . '</a></li>' . "\n";
			$pagC++;
		}
	} 
}

$pagin = $pag;
$totPages = esc_html($totPages);
// attach start or end + gap page if more than 3
$gap = '<li class="sep">...</li>' . "\n";
if($totPages > $pagTot){
	
	// add last page 
	if($paged <= $totPages-$pagTot || $paged<$pagTot){
		if($totPages == $pagTot+1){$gap = '';}
		$pagin = $pag . $gap . '<li><a href="' . get_site_url() . $baseURL . 'page/' . $totPages . '">' . $totPages . '</a></li>';
	}
	
	// add first page if at end
	if($paged > $totPages-$pagTot){
		$pagin = '<li><a href="' . get_site_url() . $baseURL . '">1</a></li>' . $gap . $pag;
	}
	
// less than minimum pages, just show all
} else {
	$pag = '';
	for($i=1;$i<$totPages+1;$i++){
		if($i == $paged){
			$pag .= '<li class="active">';
			$pag .= '<a href="#">' . $paged . '</a></li>' . "\n";
		} else {
			$pag .=  '<li><a href="' . get_site_url() . $baseURL . 'page/' . $i . '">' . $i . '</a></li>' . "\n";

		}
	}
	$pagin = $pag;
}

// oranize pagination

print '<div class="news-pagination">';

if($totPages > 1){	
	print '<ul>';
	print '<li class="marker"></li>';
	print $pagin;
	print '</ul>';	
} 

print '</div>';