<?php

function makeHeader ($page) {

	// decide the value of $class, which depends on the value of $page
	if ($page == 'home') {
		$class = 'homeHeader';
	} else {
		$class = 'otherHeader';
	}

	// $class is inserted below to complete $header
	$header = "<header>\n
		<h1 class='$class'>A Fake Site</h1>\n
		<h3>For CTEC 4309 PHP Exercise Only</h3>\n
	</header>\n";

	return $header;
}

// add a function below to generate the navigation menu
// you can obtain the HTML code for the navigation menu from the demo pages or the previous exercise

function makeNavigation($currentPage) {
    $pages = [
        'home' => 'Home',
        'assignment' => 'Assignment',
		'links' => 'Links'
	];

    $nav = "<nav>\n";
    foreach ($pages as $page => $title) {
        $class = ($page === $currentPage) ? 'menu_highlighted' : 'menu';
        $nav .= "<a href='$page.php' class='$class'>$title</a>\n";
    }
    $nav .= "</nav>\n";

    return $nav;
}


$footer = "<footer>\n
		Contact the Webmaster if you have any questions.\n
	</footer>\n\n";
?>