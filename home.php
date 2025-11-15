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

	<?php echo makeHeader('home'); ?>

	<!-- add a php function call to generate the navigation menu below -->
	<?php echo makeNavigation('home'); ?>

	<main>
		<h2>Home</h2>
		<h3>Course Description</h3>
		<p>Study of the use of information technology to optimize advertising, promotion, public relations, and sales functions. Examines the infrastructure of the Internet and how it affects information retrieval, Web design, Web site management, and Web site security. Discusses research strategies, usage trends, and social implications. </p>

	</main>

	<?php echo $footer; ?>

</BODY>
</HTML>