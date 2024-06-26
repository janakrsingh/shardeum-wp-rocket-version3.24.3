<?php foreach($stats_data as $key=>$row): ?>
		
    <div class="stat-item bdr">
        <p class="commonh2 colorblue"><?= esc_html($row['amount'])?></p>
        <p><?= esc_html($row['desc'])?></p>

        <?php

        if(isset($hasBtn)){
            echo '<a href="' . esc_url( $row['link'] ) . '" target="_blank" class="cta-btn split has-arr" data-text="' . esc_attr( $row['name'] ) . '" data-arrow="' . esc_attr(strtolower($row['name'])) . '"></a>';
        }
        
        ?>
    </div>

<?php endforeach; ?>

<?php 

// extras to fill out the row
$tot = count($stats_data);
if($tot%$cols != 0){
    $dif = $cols - ($tot%$cols);
    for($i=0;$i<$dif;$i++){
        echo '<div class="stat-item bdr"></div>';
    }
}

?>