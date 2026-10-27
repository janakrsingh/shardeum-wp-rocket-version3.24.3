<?php

$obj = ['projects' => [], 'categories' => ['All' => 0]];

$shahdev_search_value = '';
$shahdev_search_result_empty = false;
if(isset($_GET['search'])) 
{
    $shahdev_search_value = isset($_GET['search']) ? esc_attr($_GET['search'])  : '' ;
    $search_results = array();

    foreach ($obj['projects'] as $project) {
        if (stripos($project['name'], $shahdev_search_value) !== false || stripos($project['description'], $shahdev_search_value) !== false) {
            $search_results['projects'][] = $project;
        }
    }
    if(!empty($search_results['projects'])){
        $obj = $search_results;
    }
    else{
        $shahdev_search_result_empty = true;
    }
}

$projects_data = $obj['projects'];

// sort by newest
function sortByDate($a, $b) {
    if ($a['dateCreated'] < $b['dateCreated']) {
        return 1;
    } elseif ($a['dateCreated'] > $b['dateCreated']) {
        return -1;
    }
    return 0;
}
usort($projects_data, "sortByDate");

// setup
$proj_id = array();
$proj_name = array();
$proj_desc = array();
$proj_excerpt = array();
$proj_logo = array();
$proj_tags = array();
$proj_cats = array();
$proj_date = array();
$proj_screens = array();
$proj_website = array();
$proj_twitter = array();

// output all
foreach($projects_data as $key=>$row){

    // only include if accepted
    if($row['status'] == 'accepted'){

        $proj_id[] = $row['id'];
        $proj_name[] = $row['name'];
        $proj_desc[] = $row['description'];

        // format excerpt
        if(strlen($row['description'])>150){
            $excerpt = preg_replace('/\s+?(\S+)?$/', '', substr($row['description'], 0, 150)) . '...';
        } else {
            $excerpt = $row['description'];
        }
        $proj_excerpt[] = $excerpt;

        // get all tags
        $proj_logo[] = $row['logo'];
        $proj_tags[] = $row['category'] . ',' . $row['shardeumNetwork'] . ',' . $row['projectStatus'];

        // compile tags for filter use
        if($home != true){
            if(!in_array($row['category'], $proj_cats)){
                array_push($proj_cats, $row['category']);
            }
            if(!in_array($row['shardeumNetwork'], $proj_cats) && $row['shardeumNetwork'] != ''){
                array_push($proj_cats, $row['shardeumNetwork']);
            }
            if(!in_array($row['projectStatus'], $proj_cats) && $row['projectStatus'] != '' && $row['projectStatus'] != 'No'){
                array_push($proj_cats, $row['projectStatus']);
            }
            sort($proj_cats);
        }

        // format date
        $originalDate = $row['dateCreated'];
        $newDate = date('F j, Y', strtotime($originalDate));
        $proj_date[] = $newDate;

        // screen shots
        $proj_screens[] = $row['screenShots'];

        // for overlay footer
        $proj_website[] = $row['website'];
        $proj_twitter[] = isset($row['twiterUrl']) ? $row['twiterUrl'] : '';
        
    }
    $totProjects = count($proj_id);
}

// setup for pagination
if($home != true){
    $url_path = $_SERVER['REQUEST_URI'];
    $segments = explode('/', trim($url_path, '/'));
    $page_number = 1;
    $page_index = array_search('page', $segments);
    if ($page_index !== false && isset($segments[$page_index + 1])) {
        $paged  = (int) $segments[$page_index + 1];
    }
    $perpage = 16;
    $q_perpage = $perpage;
    $offset = ($perpage*($paged-1));
    if($paged == 0){
        $paged = 1;
        $offset = 0;
    }
    $limit = $offset + $perpage;
    if($limit > $totProjects){
        $limit = $totProjects;
    }
}
?>
