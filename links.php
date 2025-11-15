<?php
	include ('shared.inc.php');
?>
<!DOCTYPE HTML>
<HTML>
<HEAD>
	<TITLE> CTEC 4309 : PHP Exercise </TITLE>
	<link rel="stylesheet" type="text/css" href="style.css" media="screen" />
</HEAD>

<BODY>

	<?php echo makeHeader('links'); ?>

	<!-- add a php function call to generate the navigation menu below -->
	<?php echo makeNavigation('links'); ?>


	<main>
		<h2>Links</h2>
			<ul>
				<li><a href="http://www.library.pitt.edu/guides/business/index.html" target="_new_other1">Company and Industry Research</a>: Research guide provided by University of Pittsburgh. Check out their Internet Resources page.</li>
				<li><a href="http://www.industrylink.com/" target="_new_other2">Industry Link</a>: Organized links to industry-specific sites.</li>
				<li><a href="http://www.virtualhosting.com/blog/2007/scientific-web-design-23-actionable-lessons-from-eye-tracking-studies/" target="_new_other3">Lessons from Eyetracking Studies</a> by Christina Laun</li>

			</ul>

	</main>

	<?php echo $footer; ?>

</BODY>
</HTML>