<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Toast;

use Nette\HtmlStringable;
use function is_object, is_string;


/**
 * A flash message as the toast of compostrap (toast-status): the message, a color and an icon by its type. Success
 * and info hide after a while, a warning and an error stay until closed, so they are not missed.
 */
final readonly class Toast
{
	/** type of the flash message => [theme, icon]; an unknown type is info */
	private const array Types = [
		'success' => ['success', 'bi-check-circle'],
		'info' => ['info', 'bi-info-circle'],
		'warning' => ['warning', 'bi-exclamation-circle'],
		'danger' => ['danger', 'bi-exclamation-triangle'],
		'error' => ['danger', 'bi-exclamation-triangle'],
	];


	public function __construct(
		public string|HtmlStringable $message,
		public string $theme,
		public string $icon,
	) {
	}


	/** The toast of a flash message of Nette (its message and type), null for something else. */
	public static function fromFlash(mixed $flash): ?self
	{
		$message = is_object($flash) ? $flash->message ?? null : null;
		if (!is_string($message) && !$message instanceof HtmlStringable) {
			return null;
		}

		$type = is_string($flash->type ?? null) ? $flash->type : 'info';
		[$theme, $icon] = self::Types[$type] ?? self::Types['info'];
		return new self($message, $theme, $icon);
	}


	/** A warning and an error stay until closed. */
	public function stays(): bool
	{
		return $this->theme === 'warning' || $this->theme === 'danger';
	}
}
