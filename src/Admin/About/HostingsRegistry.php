<?php namespace Wc1c\Main\Admin\About;

defined('ABSPATH') || exit;

/**
 * HostingsRegistry
 *
 * Single source of truth for recommended hostings.
 *
 * @package Wc1c\Main\Admin\About
 */
final class HostingsRegistry
{
	/**
	 * Get all hostings
	 *
	 * @return array
	 */
	public static function getAll(): array
	{
		$default =
		[
			'netangels' =>
			[
				'title' => esc_html__('NetAngels', 'wc1c-maincore'),
				'description' => esc_html__('Виртуальный хостинг российского провайдера NetAngels: дата-центры уровня Tier III в Екатеринбурге, почасовая оплата, бесплатный перенос сайтов.', 'wc1c-maincore'),
				'facts' =>
				[
					[ 'value' => '2003', 'label' => esc_html__('год основания', 'wc1c-maincore') ],
					[ 'value' => 'Tier III', 'label' => esc_html__('дата-центры, Екатеринбург', 'wc1c-maincore') ],
					[ 'value' => '24/7', 'label' => esc_html__('техподдержка', 'wc1c-maincore') ],
					[ 'value' => 'РФ', 'label' => esc_html__('размещение данных', 'wc1c-maincore') ],
				],
				'intro' =>
				[
					esc_html__('По цене выгоднее рынка, тарифы можно увеличивать на лету без переезда, есть встроенная защита от DDoS-атак, удобная панель управления и весь необходимый софт, который обновляется вовремя. Вместе это даёт спокойную и предсказуемую работу сайта.', 'wc1c-maincore'),
					esc_html__('Для юридических лиц есть закрывающие документы, а при переезде сайт переносят бесплатно.', 'wc1c-maincore'),
				],
				'sections' =>
				[
					[
						'title' => esc_html__('О провайдере', 'wc1c-maincore'),
						'items' =>
						[
							esc_html__('ООО «Интернет-Про», работает с 2003 года.', 'wc1c-maincore'),
							esc_html__('Собственные дата-центры уровня Tier III в Екатеринбурге.', 'wc1c-maincore'),
							esc_html__('Данные клиентов размещаются в России.', 'wc1c-maincore'),
							esc_html__('Более 35 000 клиентов доверяют размещение сайтов.', 'wc1c-maincore'),
							esc_html__('Сайт можно передать на другой аккаунт в два клика.', 'wc1c-maincore'),
						],
					],
					[
						'title' => esc_html__('Технологии', 'wc1c-maincore'),
						'items' =>
						[
							esc_html__('PHP, MySQL, Nginx и Apache в стандартной поставке.', 'wc1c-maincore'),
							esc_html__('Python, Node.js и Ruby для своих задач.', 'wc1c-maincore'),
							esc_html__('Автоустановка WordPress, Bitrix, Joomla и Drupal.', 'wc1c-maincore'),
							esc_html__('Неограниченное количество баз данных MySQL.', 'wc1c-maincore'),
							esc_html__('SSL Let’s Encrypt с автоматическим продлением.', 'wc1c-maincore'),
						],
					],
					[
						'title' => esc_html__('Копии и поддержка', 'wc1c-maincore'),
						'items' =>
						[
							esc_html__('Ежедневное автоматическое копирование сайтов.', 'wc1c-maincore'),
							esc_html__('Копии хранятся в отдельном дата-центре.', 'wc1c-maincore'),
							esc_html__('Сайты изолированы друг от друга, антивирус включён.', 'wc1c-maincore'),
							esc_html__('Специалисты помогают с настройкой и оптимизацией.', 'wc1c-maincore'),
							esc_html__('Поддержка работает круглосуточно.', 'wc1c-maincore'),
						],
					],
				],
				'note' => esc_html__('Сведения проверены по netangels.ru в декабре 2026. Актуальные тарифы и условия — на сайте провайдера.', 'wc1c-maincore'),
				'promo' => 'u131507',
				'cta' => esc_html__('Перейти к тарифам', 'wc1c-maincore'),
				'url' => Config::getHostingUrl('netangels', ['ref' => 1]),
				'class' => 'wc1c-hosting--netangels',
				'recommended' => true,
			],
		];

		/**
		 * Filter hostings list
		 *
		 * @param array $default
		 */
		$hostings = apply_filters('wc1c_about_hostings', $default);

		return is_array($hostings) ? $hostings : $default;
	}
}