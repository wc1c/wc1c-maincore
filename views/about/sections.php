<?php defined('ABSPATH') || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

$admins = Wc1c\Main\Admin\About::instance();

$views = [];

foreach($admins->getSections() as $tab_key => $tab_name)
{
	$tab_key = esc_attr($tab_key);

	if(empty($tab_name['visible']))
	{
		continue;
	}

	$class = $admins->getCurrentSection() === $tab_key ? ' class="current"' : '';

	$sold_url = esc_url
	(
		add_query_arg
		(
			[
				'page' => 'wc1c',
				'section' => 'about',
				$admins->getSectionKey() => $tab_key,
			],
			admin_url('admin.php')
		)
	);

	$views[$tab_key] = sprintf
	(
		'<a href="%1$s" %2$s>%3$s</a>',
		$sold_url,
		$class,
		esc_html($tab_name['title'])
	);
}

if(count($views) < 2)
{
	return;
}

echo "<ul class='subsubsub w-100 d-block float-none'>";
foreach($views as $class => $view)
{
	$views[$class] = "<li class='fs-6 $class'>$view";
}
echo wp_kses_post(implode(" |</li>", $views) . "</li>");
echo '</ul>';

// phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound